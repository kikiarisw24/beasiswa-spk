<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Participant extends Model
{
    protected $fillable = [
        'user_id',
        'nim',
        'nama_lengkap',
        'prodi',
        'angkatan',
        'ipk',
        'penghasilan_orangtua',
        'jumlah_tanggungan',
        'prestasi',
    ];

    // App\Models\Participant.php

    public function isComplete(): bool
    {
        return filled($this->nim)
            && filled($this->nama_lengkap)
            && filled($this->prodi)
            && filled($this->angkatan)
            && filled($this->ipk)
            && filled($this->penghasilan_orangtua)
            && filled($this->jumlah_tanggungan)
            && filled($this->prestasi);
    }


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function participantScores()
    {
        return $this->hasMany(ParticipantScore::class);
    }
    public function rankings()
    {
        return $this->hasMany(\App\Models\Ranking::class);
    }

    public function scholarships()
    {
        return $this->belongsToMany(
            Scholarship::class,
            'participant_scholarships'
        );
    }
    public function participantScholarships()
    {
        return $this->hasMany(ParticipantScholarship::class);
    }
}
