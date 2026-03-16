<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $fillable = ['action', 'module', 'description', 'metadata', 'status'];

    protected $casts = [
        'metadata' => 'array',
    ];

    public static function record(string $action, string $module, string $description, string $status = 'success', array $metadata = []): void
    {
        static::create([
            'action' => $action,
            'module' => $module,
            'description' => $description,
            'status' => $status,
            'metadata' => $metadata,
        ]);
    }
}
