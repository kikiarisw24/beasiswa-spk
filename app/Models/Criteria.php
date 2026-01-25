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
        'target_value',
    ];

    protected $casts = [
        'weight' => 'float',
        'target_value' => 'float',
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

    /**
     * Check if criteria is Core Factor
     */
    public function isCoreFactory(): bool
    {
        return $this->factorType?->name === 'CF';
    }

    /**
     * Check if criteria is Secondary Factor
     */
    public function isSecondaryFactor(): bool
    {
        return $this->factorType?->name === 'SF';
    }

    /**
     * Check if criteria type is benefit (higher is better)
     */
    public function isBenefit(): bool
    {
        return $this->type === 'benefit';
    }

    /**
     * Check if criteria type is cost (lower is better)
     */
    public function isCost(): bool
    {
        return $this->type === 'cost';
    }
}
