<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FactorType extends Model
{
    protected $fillable = [
        'name',
        'weight',
    ];

    public function criteria()
    {
        return $this->hasMany(Criteria::class);
    }
}
