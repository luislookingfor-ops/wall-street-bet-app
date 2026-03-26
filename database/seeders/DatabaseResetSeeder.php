<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseResetSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        DB::table('match_statistics')->truncate();
        DB::table('predictions')->truncate();
        DB::table('match_contexts')->truncate();
        DB::table('matches')->truncate();
        DB::table('teams')->truncate();
        DB::table('leagues')->truncate();

        Schema::enableForeignKeyConstraints();

        $this->command->info('Database has been fully reset to zero.');
    }
}
