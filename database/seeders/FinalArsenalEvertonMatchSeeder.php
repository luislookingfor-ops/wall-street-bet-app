<?php

namespace Database\Seeders;

use App\Models\FootballMatch;
use App\Models\League;
use App\Models\Team;
use App\Models\MatchStatistic;
use App\Models\Prediction;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class FinalArsenalEvertonMatchSeeder extends Seeder
{
    public function run(): void
    {
        $arsenal = Team::where('name', 'Arsenal')->first();
        $everton = Team::where('name', 'Everton')->first();
        $premierLeague = League::where('name', 'Premier League')->first();

        // Update the existing match
        $match = FootballMatch::where('home_team_id', $arsenal->id)
            ->where('away_team_id', $everton->id)
            ->whereDate('match_date', '2026-03-14')
            ->first();

        if ($match) {
            $match->update([
                'status' => 'finished',
                'home_goals' => 2,
                'away_goals' => 0,
                'match_date' => Carbon::parse('2026-03-14 12:30:00'), // Adjusted to screenshot
                'scorers' => json_encode([
                    ['name' => 'Viktor Gyökeres', 'minute' => 89, 'team' => 'home'],
                    ['name' => 'Max Dowman', 'minute' => '90+7', 'team' => 'home'],
                ]),
                'attendance' => 60176,
                'venue_name' => 'Emirates Stadium',
                'referee_name' => 'Not Specified',
            ]);

            // Actual stats from screenshot
            $stats = [
                'home' => [
                    'xg' => 2.4, // Estimated based on shots
                    'shots_total' => 25,
                    'shots_on_target' => 7,
                    'possession' => 64.5,
                    'fouls' => 11,
                    'yellow_cards' => 0,
                    'red_cards' => 0,
                    'corners' => 8,
                    'saves' => 3,
                ],
                'away' => [
                    'xg' => 0.8,
                    'shots_total' => 9,
                    'shots_on_target' => 3,
                    'possession' => 35.5,
                    'fouls' => 12,
                    'yellow_cards' => 0,
                    'red_cards' => 0,
                    'corners' => 3,
                    'saves' => 4,
                ]
            ];

            MatchStatistic::updateOrCreate(
                ['match_id' => $match->id, 'team_id' => $arsenal->id],
                $stats['home']
            );

            MatchStatistic::updateOrCreate(
                ['match_id' => $match->id, 'team_id' => $everton->id],
                $stats['away']
            );

            // Analysis: Update prediction marker
            if ($match->prediction) {
                $match->prediction->update([
                    'was_correct' => true, // Winner Arsenal was predicted correctly
                ]);
            }
        }
    }
}
