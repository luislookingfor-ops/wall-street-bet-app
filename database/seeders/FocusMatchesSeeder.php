<?php

namespace Database\Seeders;

use App\Models\League;
use App\Models\Team;
use App\Models\FootballMatch;
use Illuminate\Database\Seeder;

class FocusMatchesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $uefa = League::firstOrCreate(['name' => 'UEFA Champions League'], ['country' => 'Europe', 'season' => '2026']);
        
        $teams = [
            'Sporting CP' => 'Portugal',
            'Bodo/Glimt' => 'Norway',
            'Chelsea' => 'England',
            'PSG' => 'France',
            'Real Madrid' => 'Spain',
            'Barcelona' => 'Spain'
        ];

        $teamModels = [];
        foreach ($teams as $name => $country) {
            $teamModels[$name] = Team::firstOrCreate(['name' => $name], ['country' => $country]);
        }

        $matches = [
            [
                'home' => 'Sporting CP',
                'away' => 'Bodo/Glimt',
                'date' => '2026-03-20 20:00:00',
                'status' => 'scheduled'
            ],
            [
                'home' => 'Chelsea',
                'away' => 'PSG',
                'date' => '2026-03-21 21:00:00',
                'status' => 'scheduled'
            ],
            [
                'home' => 'Real Madrid',
                'away' => 'Barcelona',
                'date' => '2026-03-22 19:00:00',
                'status' => 'scheduled'
            ]
        ];

        $predictionService = app(\App\Services\PredictionService::class);

        foreach ($matches as $m) {
            $match = FootballMatch::updateOrCreate(
                [
                    'home_team_id' => $teamModels[$m['home']]->id,
                    'away_team_id' => $teamModels[$m['away']]->id,
                    'match_date' => $m['date']
                ],
                [
                    'league_id' => $uefa->id,
                    'status' => $m['status'],
                    'venue_name' => 'Estadio Principal'
                ]
            );

            $prediction = $predictionService->predictMatch($match);
            if ($prediction) {
                $prediction->update(['is_selected' => true]);
            }
        }
    }
}
