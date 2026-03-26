<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('match_contexts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('match_id')->constrained()->cascadeOnDelete();
            $table->enum('importance', [
                'regular', 'derby', 'final', 'semifinal', 'quarterfinal',
                'knockout', 'group_stage', 'relegation', 'title_decider'
            ])->default('regular');
            $table->tinyInteger('home_streak')->default(0)->comment('Positive = win streak, Negative = loss streak');
            $table->tinyInteger('away_streak')->default(0);
            $table->unsignedTinyInteger('home_injuries')->default(0)->comment('Key player injuries');
            $table->unsignedTinyInteger('away_injuries')->default(0);
            $table->string('competition_stage')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique('match_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('match_contexts');
    }
};
