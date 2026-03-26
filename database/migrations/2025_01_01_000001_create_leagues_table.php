<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leagues', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('api_football_id')->unique()->nullable();
            $table->string('name');
            $table->string('country');
            $table->enum('type', ['league', 'cup', 'international'])->default('league');
            $table->string('logo_url')->nullable();
            $table->unsignedSmallInteger('season')->default(2025);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leagues');
    }
};
