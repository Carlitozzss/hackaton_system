<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assignments', function (Blueprint $table) {
            $table->string('assigned_day')->nullable()->after('match_type');   // e.g. "Mon"
            $table->string('assigned_time')->nullable()->after('assigned_day'); // e.g. "7:30AM-9:00AM"
        });
    }

    public function down(): void
    {
        Schema::table('assignments', function (Blueprint $table) {
            $table->dropColumn(['assigned_day', 'assigned_time']);
        });
    }
};
