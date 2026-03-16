<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add columns only if they don't exist yet
        if (!Schema::hasColumn('assignments', 'assigned_day')) {
            Schema::table('assignments', function (Blueprint $table) {
                $table->string('assigned_day')->nullable()->after('match_type');
            });
        }
        if (!Schema::hasColumn('assignments', 'assigned_time')) {
            Schema::table('assignments', function (Blueprint $table) {
                $table->string('assigned_time')->nullable()->after('assigned_day');
            });
        }
    }

    public function down(): void
    {
        Schema::table('assignments', function (Blueprint $table) {
            $table->dropColumn(['assigned_day', 'assigned_time']);
        });
    }
};