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
        Schema::table('predictions', function (Blueprint $table) {
            $table->integer('predicted_shots_total_home')->nullable();
            $table->integer('predicted_shots_total_away')->nullable();
            $table->integer('predicted_fouls_home')->nullable();
            $table->integer('predicted_fouls_away')->nullable();
            $table->float('goals_effectiveness_home')->nullable();
            $table->float('goals_effectiveness_away')->nullable();
            $table->float('cards_effectiveness_home')->nullable();
            $table->float('cards_effectiveness_away')->nullable();
            $table->float('corners_effectiveness_home')->nullable();
            $table->float('corners_effectiveness_away')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('predictions', function (Blueprint $table) {
            $table->dropColumn([
                'predicted_shots_total_home', 'predicted_shots_total_away',
                'predicted_fouls_home', 'predicted_fouls_away',
                'goals_effectiveness_home', 'goals_effectiveness_away',
                'cards_effectiveness_home', 'cards_effectiveness_away',
                'corners_effectiveness_home', 'corners_effectiveness_away'
            ]);
        });
    }
};
