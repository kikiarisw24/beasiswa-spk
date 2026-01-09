<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParticipantScholarship extends Model
{
    use HasFactory;

    protected $fillable = [
        'participant_id',
        'scholarship_id',
    ];


    /* =========================
     | RELATION
     ========================= */

    public function participant()
    {
        return $this->belongsTo(Participant::class);
    }

    public function scholarship()
    {
        return $this->belongsTo(Scholarship::class);
    }
}
