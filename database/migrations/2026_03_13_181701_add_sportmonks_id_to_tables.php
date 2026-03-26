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
        Schema::table('leagues', function (Blueprint $table) {
            $table->unsignedBigInteger('sportmonks_id')->nullable()->unique()->after('api_football_id');
        });

        Schema::table('teams', function (Blueprint $table) {
            $table->unsignedBigInteger('sportmonks_id')->nullable()->unique()->after('api_football_id');
        });

        Schema::table('matches', function (Blueprint $table) {
            $table->unsignedBigInteger('sportmonks_id')->nullable()->unique()->after('api_football_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leagues', function (Blueprint $table) {
            $table->dropColumn('sportmonks_id');
        });

        Schema::table('teams', function (Blueprint $table) {
            $table->dropColumn('sportmonks_id');
        });

        Schema::table('matches', function (Blueprint $table) {
            $table->dropColumn('sportmonks_id');
        });
    }
};
