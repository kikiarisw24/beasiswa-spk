<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Scholarship extends Model
{
    protected $fillable = [
        'kode_beasiswa',
        'nama_beasiswa',
        'tahun',
        'kuota',
        'status'
    ];

    public function participants()
    {
        return $this->belongsToMany(
            Participant::class,
            'participant_scholarships'
        );
    }
    public function participantScholarships()
    {
        return $this->hasMany(ParticipantScholarship::class);
    }
}
