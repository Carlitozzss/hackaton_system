<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('action');
            $table->string('module'); // upload, assignment, report, etc.
            $table->text('description');
            $table->json('metadata')->nullable();
            $table->enum('status', ['success', 'warning', 'error'])->default('success');
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // Default settings
        \DB::table('settings')->insert([
            ['key' => 'academic_year', 'value' => '2025-2026', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'semester', 'value' => 'First Semester', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'max_teaching_units', 'value' => '21', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'overload_threshold', 'value' => '25', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'notify_overload', 'value' => '1', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'notify_conflicts', 'value' => '1', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'ai_model', 'value' => 'claude-sonnet-4-20250514', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('settings');
    }
};
