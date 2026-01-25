<?php

namespace App\Services;

use App\Models\Participant;
use App\Models\Criteria;
use App\Models\ParticipantScore;
use App\Models\ProfileMatchingResult;
use App\Models\FactorType;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class ProfileMatchingService
{
    protected array $gapWeightTable = [
        0  => 5,
        1  => 4.5,
        -1 => 4,
        2  => 3.5,
        -2 => 3,
        3  => 2.5,
        -3 => 2,
        4  => 1.5,
        -4 => 1,
    ];

    public function calculateAll(): array
    {
        $this->validateBeforeCalculation();

        $participants = Participant::where('status', 'verified')->get();
        $results = [];
        $errors = [];

        try {
            DB::beginTransaction();

            // Hapus hasil perhitungan sebelumnya
            ProfileMatchingResult::query()->delete();

            foreach ($participants as $participant) {
                try {
                    $result = $this->calculateForParticipant($participant);
                    if ($result) {
                        $results[] = $result;
                    }
                } catch (\Exception $e) {
                    $errors[] = "Error untuk {$participant->nama_lengkap}: {$e->getMessage()}";
                    Log::error("Profile Matching Error for Participant", [
                        'participant_id' => $participant->id,
                        'participant_name' => $participant->nama_lengkap,
                        'error' => $e->getMessage(),
                    ]);
                }
            }

            if (empty($results)) {
                DB::rollBack();
                throw new \Exception('Tidak ada peserta yang berhasil dihitung. ' . implode(' | ', $errors));
            }

            $this->updateRanking();

            DB::commit();

            Log::info('Profile Matching Calculation Completed', [
                'total_calculated' => count($results),
                'total_errors' => count($errors),
            ]);

            return $results;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    protected function validateBeforeCalculation(): void
    {
        $verifiedCount = Participant::where('status', 'verified')->count();
        if ($verifiedCount === 0) {
            throw new \Exception('Tidak ada peserta yang sudah terverifikasi.');
        }

        $criteriaCount = Criteria::count();
        if ($criteriaCount === 0) {
            throw new \Exception('Kriteria penilaian belum tersedia.');
        }

        $cfExists = Criteria::whereHas('factorType', function ($q) {
            $q->where('name', 'CF');
        })->exists();

        $sfExists = Criteria::whereHas('factorType', function ($q) {
            $q->where('name', 'SF');
        })->exists();

        if (!$cfExists || !$sfExists) {
            throw new \Exception('Kriteria Core Factor (CF) dan Secondary Factor (SF) harus tersedia.');
        }
    }

    public function calculateForParticipant(Participant $participant): ProfileMatchingResult
    {
        if (!$this->isParticipantDataComplete($participant)) {
            throw new \Exception("Data kriteria untuk peserta {$participant->nama_lengkap} belum lengkap.");
        }

        $criteria = Criteria::with('factorType')->get();
        $participantData = $this->getParticipantData($participant);

        $gapResults = [];

        foreach ($criteria as $criterion) {
            $value = $participantData[$criterion->code] ?? null;

            if ($value === null) {
                throw new \Exception("Nilai untuk kriteria '{$criterion->name}' tidak tersedia.");
            }

            $gap = $this->calculateGap($value, $criterion->target_value, $criterion->type);
            $weight = $this->getGapWeight($gap);

            $gapResults[] = [
                'criterion' => $criterion,
                'code' => $criterion->code,
                'name' => $criterion->name,
                'factor_type' => $criterion->factorType->name,
                'value' => $value,
                'target' => $criterion->target_value,
                'gap' => $gap,
                'weight' => $weight,
            ];
        }

        $cfScore = $this->calculateFactorScore($gapResults, 'CF');
        $sfScore = $this->calculateFactorScore($gapResults, 'SF');

        $cfWeight = $this->getFactorWeight('CF');
        $sfWeight = $this->getFactorWeight('SF');

        $finalScore = ($cfScore * ($cfWeight / 100)) + ($sfScore * ($sfWeight / 100));

        $result = ProfileMatchingResult::updateOrCreate(
            ['participant_id' => $participant->id],
            [
                'cf_score' => round($cfScore, 4),
                'sf_score' => round($sfScore, 4),
                'final_score' => round($finalScore, 4),
                'calculated_at' => now(),
                'calculated_by' => Auth::id(),
            ]
        );

        return $result;
    }

    /**
     * Cek kelengkapan data peserta dari tabel participant_scores
     */
    protected function isParticipantDataComplete(Participant $participant): bool
    {
        // Cek jumlah kriteria yang harus diisi
        $totalCriteria = Criteria::count();

        // Cek jumlah nilai yang sudah diinput peserta
        $filledScores = ParticipantScore::where('participant_id', $participant->id)
            ->whereNotNull('value')
            ->count();

        // Data lengkap jika semua kriteria sudah diisi
        return $filledScores >= $totalCriteria;
    }

    /**
     * Ambil data participant dari tabel participant_scores
     */
    protected function getParticipantData(Participant $participant): array
    {
        $scores = ParticipantScore::where('participant_id', $participant->id)
            ->with('criteria')
            ->get();

        $data = [];
        foreach ($scores as $score) {
            if ($score->criteria) {
                $data[$score->criteria->code] = (float) $score->value;
            }
        }

        return $data;
    }

    protected function calculateGap(float $value, float $target, string $type): float
    {
        if ($type === 'cost') {
            return $target - $value;
        }

        return $value - $target;
    }

    protected function getGapWeight(float $gap): float
    {
        $roundedGap = (int) round($gap);
        $roundedGap = max(-4, min(4, $roundedGap));

        return $this->gapWeightTable[$roundedGap] ?? 1;
    }

    protected function calculateFactorScore(array $gapResults, string $factorType): float
    {
        $filteredResults = array_filter($gapResults, function ($result) use ($factorType) {
            return $result['factor_type'] === $factorType;
        });

        if (empty($filteredResults)) {
            return 0;
        }

        $totalWeight = array_sum(array_column($filteredResults, 'weight'));
        $count = count($filteredResults);

        return $totalWeight / $count;
    }

    protected function getFactorWeight(string $factorName): float
    {
        $factorType = FactorType::where('name', $factorName)->first();

        if (!$factorType) {
            // Default weight dalam bentuk persentase
            return $factorName === 'CF' ? 60 : 40;
        }

        // Pastikan weight dalam bentuk persentase (0-100)
        // Jika weight < 1, maka dalam bentuk desimal, konversi ke persen
        return $factorType->weight < 1 ? $factorType->weight * 100 : $factorType->weight;
    }

    protected function updateRanking(): void
    {
        $results = ProfileMatchingResult::orderBy('final_score', 'desc')
            ->orderBy('cf_score', 'desc')
            ->orderBy('sf_score', 'desc')
            ->get();

        $rank = 1;
        foreach ($results as $result) {
            $result->update(['rank' => $rank]);
            $rank++;
        }
    }

    public function getResults(): array
    {
        return ProfileMatchingResult::with([
            'participant',
            'calculator',
        ])
            ->orderBy('rank')
            ->get()
            ->map(function ($result) {
                return [
                    'rank' => $result->rank,
                    'participant' => [
                        'id' => $result->participant->id,
                        'nim' => $result->participant->nim,
                        'nama' => $result->participant->nama_lengkap,
                        'prodi' => $result->participant->prodi,
                    ],
                    'scores' => [
                        'cf_score' => round($result->cf_score, 2),
                        'sf_score' => round($result->sf_score, 2),
                        'final_score' => round($result->final_score, 4),
                    ],
                    'calculated_at' => $result->calculated_at?->format('d M Y H:i'),
                    'calculated_by' => $result->calculator?->name ?? 'System',
                ];
            })
            ->toArray();
    }

    public function clearResults(): bool
    {
        try {
            ProfileMatchingResult::truncate();
            Log::info('Profile Matching Results Cleared');
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to clear Profile Matching Results', [
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }
}
