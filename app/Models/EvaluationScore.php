<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvaluationScore extends Model
{
    protected $fillable = [
        'participant_id', 'scholarship_id', 'criteria_id', 'value'
    ];

    public function participant()
    {
        return $this->belongsTo(Participant::class);
    }

    public function scholarship()
    {
        return $this->belongsTo(Scholarship::class);
    }

    public function criteria()
    {
        return $this->belongsTo(Criteria::class);
    }
}
