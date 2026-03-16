<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Assignment extends Model
{
    protected $fillable = [
        'teacher_id', 'subject_id', 'units', 'rationale',
        'match_score', 'match_type', 'is_overload',
        'status', 'override_reason', 'overridden_by'
    ];

    protected $casts = [
        'is_overload' => 'boolean',
    ];

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function getMatchTypeLabelAttribute(): string
    {
        return match($this->match_type) {
            'expertise' => 'Expertise Match',
            'availability' => 'Availability Match',
            'manual_override' => 'Manual Override',
            default => 'Unknown'
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'approved' => 'green',
            'flagged' => 'red',
            'pending' => 'yellow',
            'rejected' => 'gray',
            default => 'gray'
        };
    }
}
