<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ranking extends Model
{
    protected $fillable = [
        'scholarship_id',
        'participant_id',
        'final_score',
        'rank',
        'status',
    ];


    public function participant()
    {
        return $this->belongsTo(\App\Models\Participant::class);
    }

    public function scholarship()
    {
        return $this->belongsTo(\App\Models\Scholarship::class);
    }
}
