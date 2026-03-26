<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('predictions', function (Blueprint $table) {
            $table->decimal('predicted_possession_home', 5, 2)->nullable();
            $table->decimal('predicted_possession_away', 5, 2)->nullable();
            $table->integer('predicted_corners_home')->nullable();
            $table->integer('predicted_corners_away')->nullable();
            $table->integer('predicted_yellow_cards_home')->nullable();
            $table->integer('predicted_yellow_cards_away')->nullable();
            $table->integer('predicted_red_cards_home')->nullable();
            $table->integer('predicted_red_cards_away')->nullable();
            $table->integer('predicted_shots_on_target_home')->nullable();
            $table->integer('predicted_shots_on_target_away')->nullable();
            $table->integer('predicted_saves_home')->nullable();
            $table->integer('predicted_saves_away')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('predictions', function (Blueprint $table) {
            $table->dropColumn([
                'predicted_possession_home', 'predicted_possession_away',
                'predicted_corners_home', 'predicted_corners_away',
                'predicted_yellow_cards_home', 'predicted_yellow_cards_away',
                'predicted_red_cards_home', 'predicted_red_cards_away',
                'predicted_shots_on_target_home', 'predicted_shots_on_target_away',
                'predicted_saves_home', 'predicted_saves_away'
            ]);
        });
    }
};
