<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ParticipantScore extends Model
{
    protected $fillable = [
        'participant_id',
        'criteria_id',
        'value',
    ];

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    public function criteria(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Criteria::class);
    }
}
