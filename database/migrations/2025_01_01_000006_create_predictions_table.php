<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('predictions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('match_id')->constrained()->cascadeOnDelete();
            $table->string('model_version')->default('xgb_rf_v1');
            $table->decimal('home_win_prob', 5, 2)->comment('Home win probability %');
            $table->decimal('draw_prob', 5, 2)->comment('Draw probability %');
            $table->decimal('away_win_prob', 5, 2)->comment('Away win probability %');
            $table->decimal('predicted_home_goals', 4, 2)->default(0);
            $table->decimal('predicted_away_goals', 4, 2)->default(0);
            $table->text('ai_insight')->nullable()->comment('OpenAI generated narrative');
            $table->dateTime('predicted_at');
            $table->boolean('was_correct')->nullable()->comment('Filled after match ends');
            $table->timestamps();

            $table->index('match_id');
            $table->index('was_correct');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('predictions');
    }
};
