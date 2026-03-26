<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('matches', function (Blueprint $table) {
            $table->json('scorers')->nullable()->after('away_goals');
            $table->integer('attendance')->nullable()->after('scorers');
            $table->string('venue_name')->nullable()->after('attendance');
            $table->string('referee_name')->nullable()->after('venue_name');
        });
    }

    public function down(): void
    {
        Schema::table('matches', function (Blueprint $table) {
            $table->dropColumn(['scorers', 'attendance', 'venue_name', 'referee_name']);
        });
    }
};
