<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');
            $table->integer('units');
            $table->text('rationale')->nullable(); // AI-generated rationale
            $table->integer('match_score')->default(0); // 0-100 AI confidence score
            $table->enum('match_type', ['expertise', 'availability', 'manual_override'])->default('expertise');
            $table->boolean('is_overload')->default(false);
            $table->enum('status', ['pending', 'approved', 'flagged', 'rejected'])->default('pending');
            $table->text('override_reason')->nullable(); // Reason for manual override
            $table->string('overridden_by')->nullable(); // Who did the override
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};
