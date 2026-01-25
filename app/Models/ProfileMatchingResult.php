<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfileMatchingResult extends Model
{
    protected $fillable = [
        'participant_id',
        'cf_score',
        'sf_score',
        'final_score',
        'rank',
        'calculated_at',
        'calculated_by',
    ];

    protected $casts = [
        'cf_score' => 'float',
        'sf_score' => 'float',
        'final_score' => 'float',
        'calculated_at' => 'datetime',
    ];

    /**
     * Relasi ke Participant
     */
    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    /**
     * Relasi ke User yang menghitung (staf)
     */
    public function calculator()
    {
        return $this->belongsTo(User::class, 'calculated_by');
    }
}
