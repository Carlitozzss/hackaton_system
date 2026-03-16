<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Subject extends Model
{
    protected $fillable = [
        'code', 'name', 'units', 'department',
        'description', 'required_expertise',
        'prerequisites', 'status'
    ];

    protected $casts = [
        'required_expertise' => 'array',
        'prerequisites' => 'array',
    ];

    public function assignment(): HasOne
    {
        return $this->hasOne(Assignment::class)->where('status', 'approved');
    }

    public function latestAssignment(): HasOne
    {
        return $this->hasOne(Assignment::class)->latest();
    }
}
