<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParticipantScore extends Model
{
    protected $fillable = [
        'participant_id',
        'criteria_id',
        'value',
    ];

    public function participant()
    {
        return $this->belongsTo(Participant::class);
    }

    public function criteria()
    {
        return $this->belongsTo(Criteria::class);
    }
}
