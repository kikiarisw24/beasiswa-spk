<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use App\Models\ParticipantScore;
use App\Models\ProfileMatchingResult;
use App\Models\Scholarship;
use App\Models\User;
use App\Models\ParticipantScholarship;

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
        'ipk', // ← TAMBAHKAN INI
        'penghasilan_orangtua', // ← TAMBAHKAN INI juga kalau belum ada
        'jumlah_tanggungan', // ← TAMBAHKAN INI juga kalau belum ada
        'prestasi', // ← TAMBAHKAN INI juga kalau belum ada
        'status',
        'verified_at',
        'verified_by',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'verified_at' => 'datetime',
        'ipk' => 'float', // ← TAMBAHKAN INI
    ];

    public function getIpkAttribute($value)
    {
        return $value ? (float) $value : 0.00;
    }

    // Accessor untuk ambil data dari participant_criteria_scores
    public function getPenghasilanOrangtuaAttribute()
    {
        $scholarship = $this->hasMany(\App\Models\ParticipantScholarship::class)->first();

        if (!$scholarship || !$scholarship->criteriaScores) {
            return null;
        }

        return $scholarship->criteriaScores->penghasilan_orangtua;
    }

    public function getJumlahTanggunganAttribute()
    {
        $scholarship = $this->hasMany(\App\Models\ParticipantScholarship::class)->first();

        if (!$scholarship || !$scholarship->criteriaScores) {
            return null;
        }

        return $scholarship->criteriaScores->jumlah_tanggungan;
    }

    public function getPrestasiAttribute()
    {
        $scholarship = $this->hasMany(\App\Models\ParticipantScholarship::class)->first();

        if (!$scholarship || !$scholarship->criteriaScores) {
            return null;
        }

        // Mapping prestasi_akademik ke text
        $prestasi = $scholarship->criteriaScores->prestasi_akademik;

        return match ($prestasi) {
            5 => 'Internasional',
            4 => 'Nasional',
            3 => 'Provinsi',
            2 => 'Kabupaten',
            1 => 'Tidak Ada',
            default => null,
        };
    }

    // Append virtual attributes
    // protected $appends = ['ipk'];

    // public function getIpkAttribute()
    // {
    //     $participantScholarship = DB::table('participant_scholarships') // Sekarang bisa pakai DB tanpa \
    //         ->where('participant_id', $this->id)
    //         ->first();

    //     if (!$participantScholarship) {
    //         return 0.00;
    //     }

    //     $criteriaScore = DB::table('participant_criteria_scores')
    //         ->where('participant_scholarship_id', $participantScholarship->id)
    //         ->first();

    //     return $criteriaScore ? (float) $criteriaScore->ipk : 0.00;
    // }

    /**
     * Relationships
     */
    public function scores()
    {
        return $this->hasMany(ParticipantScore::class);
    }

    public function profileMatchingResult()
    {
        return $this->hasOne(ProfileMatchingResult::class);
    }

    public function scholarships()
    {
        return $this->belongsToMany(Scholarship::class, 'participant_scholarships');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function participantScholarships()
    {
        return $this->hasMany(ParticipantScholarship::class);
    }

    /**
     * Cek kelengkapan data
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
}
