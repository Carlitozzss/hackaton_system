<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->integer('units');
            $table->string('department')->nullable();
            $table->text('description')->nullable();
            $table->json('required_expertise')->nullable(); // Expertise tags needed
            $table->json('prerequisites')->nullable();
            $table->enum('status', ['unassigned', 'assigned'])->default('unassigned');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subjects');
    }
};
