<?php

namespace Database\Seeders;

use App\Models\FootballMatch;
use App\Models\League;
use App\Models\Team;
use App\Models\Prediction;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class UpcomingMatchesSeeder extends Seeder
{
    public function run(): void
    {
        $premierLeague = League::where('name', 'Premier League')->first();
        
        $arsenal = Team::where('name', 'Arsenal')->first();
        $everton = Team::where('name', 'Everton')->first();

        // Match: Arsenal vs Everton
        // Date: Today, March 14, 2026, 12:45 PM
        $matchDate = Carbon::create(2026, 3, 14, 12, 45, 0);

        $match = FootballMatch::updateOrCreate(
            [
                'league_id' => $premierLeague->id,
                'home_team_id' => $arsenal->id,
                'away_team_id' => $everton->id,
                'match_date' => $matchDate,
            ],
            [
                'status' => 'scheduled',
                'round' => 'Matchday 31',
                'venue_name' => 'Emirates Stadium',
                'referee_name' => 'Michael Oliver',
            ]
        );

        Prediction::updateOrCreate(
            ['match_id' => $match->id],
            [
                'model_version' => 'xgb_rf_v1',
                'home_win_prob' => 60,
                'draw_prob' => 25,
                'away_win_prob' => 15,
                'predicted_home_goals' => 2.5,
                'predicted_away_goals' => 1.2,
                'predicted_possession_home' => 65.0,
                'predicted_possession_away' => 35.0,
                'predicted_corners_home' => 8,
                'predicted_corners_away' => 3,
                'predicted_yellow_cards_home' => 1,
                'predicted_yellow_cards_away' => 3,
                'predicted_red_cards_home' => 0,
                'predicted_red_cards_away' => 0,
                'predicted_shots_on_target_home' => 6,
                'predicted_shots_on_target_away' => 2,
                'predicted_saves_home' => 2,
                'predicted_saves_away' => 4,
                'ai_insight' => 'Arsenal domina en casa; Everton físico busca el contragolpe. Alta probabilidad de Over 2.5.',
                'predicted_at' => now(),
                'was_correct' => null,
            ]
        );
    }
}
