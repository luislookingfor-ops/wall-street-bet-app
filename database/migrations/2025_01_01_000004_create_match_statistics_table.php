<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('match_statistics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('match_id')->constrained()->cascadeOnDelete();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->decimal('xg', 5, 2)->nullable()->comment('Expected Goals');
            $table->unsignedSmallInteger('shots_total')->default(0);
            $table->unsignedSmallInteger('shots_on_target')->default(0);
            $table->decimal('possession', 4, 1)->default(0)->comment('Ball possession %');
            $table->unsignedSmallInteger('corners')->default(0);
            $table->unsignedSmallInteger('fouls')->default(0);
            $table->unsignedSmallInteger('yellow_cards')->default(0);
            $table->unsignedSmallInteger('red_cards')->default(0);
            $table->unsignedSmallInteger('passes_total')->nullable();
            $table->decimal('passes_accuracy', 4, 1)->nullable()->comment('Pass accuracy %');
            $table->timestamps();

            $table->unique(['match_id', 'team_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('match_statistics');
    }
};
