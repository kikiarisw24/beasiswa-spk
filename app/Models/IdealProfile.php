<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IdealProfile extends Model
{
    protected $table = 'ideal_profiles';

    protected $fillable = [
        'scholarship_id',
        'criteria_id',
        'ideal_value',
    ];

    public $timestamps = true;

    public function criteria()
    {
        return $this->belongsTo(Criteria::class);
    }

    public function scholarship()
    {
        return $this->belongsTo(Scholarship::class);
    }
}
