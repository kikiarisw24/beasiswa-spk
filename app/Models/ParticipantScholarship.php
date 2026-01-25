<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ParticipantScholarship extends Model
{
    protected $fillable = [
        'participant_id',
        'scholarship_id',
    ];

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    public function scholarship(): BelongsTo
    {
        return $this->belongsTo(Scholarship::class);
    }

    public function criteriaScore(): HasOne
    {
        return $this->hasOne(ParticipantCriteriaScore::class);
    }

    /**
     * Check if criteria has been filled
     */
    public function hasCriteriaScore(): bool
    {
        return $this->criteriaScore()->exists();
    }

    /**
     * Check if criteria is complete
     */
    public function isCriteriaComplete(): bool
    {
        return $this->criteriaScore && $this->criteriaScore->is_complete;
    }
}
