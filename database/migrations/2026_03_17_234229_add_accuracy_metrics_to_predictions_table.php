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
            $table->decimal('accuracy_res', 5, 2)->nullable()->after('was_correct');
            $table->decimal('accuracy_goals', 5, 2)->nullable()->after('accuracy_res');
            $table->decimal('accuracy_possession', 5, 2)->nullable()->after('accuracy_goals');
            $table->decimal('accuracy_shots', 5, 2)->nullable()->after('accuracy_possession');
            $table->decimal('accuracy_corners', 5, 2)->nullable()->after('accuracy_shots');
            $table->decimal('accuracy_cards', 5, 2)->nullable()->after('accuracy_corners');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('predictions', function (Blueprint $table) {
            $table->dropColumn(['accuracy_res', 'accuracy_goals', 'accuracy_possession', 'accuracy_shots', 'accuracy_corners', 'accuracy_cards']);
        });
    }
};
