<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Participant extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nim',
        'nama_lengkap',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
        'no_hp',
        'alamat_lengkap',
        'kota',
        'provinsi',
        'kode_pos',
        'foto_profil',
        'prodi',
        'angkatan',
        'status',
        'verified_at',
        'verified_by',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'verified_at' => 'datetime',
    ];

    /**
     * Get IPK dari tabel participant_criteria_scores
     */
    protected function ipk(): Attribute
    {
        return Attribute::make(
            get: function () {
                // Ambil IPK dari participant_criteria_scores
                $scholarship = $this->scholarships()->first();

                if (!$scholarship) {
                    return 0;
                }

                $criteriaScore = \DB::table('participant_criteria_scores')
                    ->where('participant_scholarship_id', $scholarship->pivot->id)
                    ->first();

                return $criteriaScore ? (float) $criteriaScore->ipk : 0;
            }
        );
    }

    /**
     * Cek apakah data peserta sudah lengkap
     */
    public function isComplete(): bool
    {
        $totalCriteria = \App\Models\Criteria::count();

        if ($totalCriteria === 0) {
            return false;
        }

        $filledScores = \App\Models\ParticipantScore::where('participant_id', $this->id)
            ->whereNotNull('value')
            ->count();

        return $filledScores >= $totalCriteria;
    }

    /**
     * Relationship ke ParticipantScore
     */
    public function scores()
    {
        return $this->hasMany(ParticipantScore::class);
    }

    /**
     * Relationship ke ProfileMatchingResult
     */
    public function profileMatchingResult()
    {
        return $this->hasOne(ProfileMatchingResult::class);
    }

    /**
     * Relationship ke Scholarship (many-to-many)
     */
    public function scholarships()
    {
        return $this->belongsToMany(Scholarship::class, 'participant_scholarships');
    }

    /**
     * Relationship ke User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship ke verifier (staf yang verify)
     */
    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
