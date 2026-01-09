<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Criteria extends Model
{
    protected $table = 'criteria';

    protected $fillable = [
        'code',
        'name',
        'type',           // benefit / cost
        'weight',
        'factor_type_id', // CF / SF
    ];

    /**
     * Relasi ke Factor Type (CF / SF)
     */
    public function factorType(): BelongsTo
    {
        return $this->belongsTo(FactorType::class);
    }

    /**
     * Relasi ke nilai peserta (participant_scores)
     */
    public function participantScores(): HasMany
    {
        return $this->hasMany(ParticipantScore::class);
    }
}
