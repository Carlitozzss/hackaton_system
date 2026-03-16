<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Teacher extends Model
{
    protected $fillable = [
        'employee_id', 'name', 'email', 'department',
        'expertise', 'max_units', 'current_units',
        'availability', 'status', 'notes'
    ];

    protected $casts = [
        'expertise'    => 'array',
        'availability' => 'array',
    ];

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    // Count ALL active assignments (approved + flagged — excludes only rejected)
    public function activeAssignments(): HasMany
    {
        return $this->hasMany(Assignment::class)
                    ->whereIn('status', ['approved', 'flagged']);
    }

    public function getTotalAssignedUnitsAttribute(): int
    {
        return $this->activeAssignments()->sum('units');
    }

    public function getLoadPercentageAttribute(): int
    {
        if ($this->max_units == 0) return 0;
        return (int) round(($this->total_assigned_units / $this->max_units) * 100);
    }

    public function getIsOverloadedAttribute(): bool
    {
        return $this->total_assigned_units > $this->max_units;
    }

    public function getExpertiseTagsAttribute(): array
    {
        return $this->expertise ?? [];
    }
}