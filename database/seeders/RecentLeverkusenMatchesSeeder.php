<?php

namespace Database\Seeders;

use App\Models\FootballMatch;
use App\Models\League;
use App\Models\Team;
use App\Models\MatchStatistic;
use App\Models\MatchContext;
use App\Models\Prediction;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class RecentLeverkusenMatchesSeeder extends Seeder
{
    public function run(): void
    {
        $bundesliga = League::firstOrCreate(
            ['name' => 'Bundesliga'],
            ['country' => 'Germany', 'type' => 'league', 'season' => 2025]
        );
        $championsLeague = League::firstOrCreate(
            ['name' => 'Champions League'],
            ['country' => 'Europe', 'type' => 'international', 'season' => 2025]
        );

        $leverkusen = Team::firstOrCreate(
            ['name' => 'Bayer Leverkusen'],
            ['short_name' => 'LEV', 'country' => 'Germany', 'venue_name' => 'BayArena', 'logo_url' => 'https://logodownload.org/wp-content/uploads/2017/02/bayer-leverkusen-logo-1.png']
        );
        
        $arsenal = Team::where('name', 'Arsenal')->first() ?? Team::firstOrCreate(
            ['name' => 'Arsenal'],
            ['short_name' => 'ARS', 'country' => 'England', 'venue_name' => 'Emirates Stadium']
        );

        $freiburg = Team::firstOrCreate(
            ['name' => 'SC Freiburg'],
            ['short_name' => 'SCF', 'country' => 'Germany', 'venue_name' => 'Europa-Park Stadion']
        );

        $hamburg = Team::firstOrCreate(
            ['name' => 'Hamburg SV'],
            ['short_name' => 'HSV', 'country' => 'Germany', 'venue_name' => 'Volksparkstadion']
        );

        $mainz = Team::firstOrCreate(
            ['name' => 'Mainz'],
            ['short_name' => 'M05', 'country' => 'Germany', 'venue_name' => 'MEWA Arena']
        );

        $olympiacos = Team::firstOrCreate(
            ['name' => 'Olympiacos'],
            ['short_name' => 'OLY', 'country' => 'Greece', 'venue_name' => 'Georgios Karaiskakis Stadium']
        );

        $unionBerlin = Team::firstOrCreate(
            ['name' => '1. FC Union Berlin'],
            ['short_name' => 'FCU', 'country' => 'Germany', 'venue_name' => 'Stadion An der Alten Försterei']
        );

        $villarreal = Team::firstOrCreate(
            ['name' => 'Villarreal'],
            ['short_name' => 'VLR', 'country' => 'Spain', 'venue_name' => 'Estadio de la Cerámica']
        );

        $hoffenheim = Team::firstOrCreate(
            ['name' => 'TSG Hoffenheim'],
            ['short_name' => 'TSG', 'country' => 'Germany', 'venue_name' => 'PreZero Arena']
        );

        $matchesData = [
            // 1. Leverkusen 1 - 1 Arsenal (CL)
            [
                'league_id' => $championsLeague->id,
                'home_team_id' => $leverkusen->id,
                'away_team_id' => $arsenal->id,
                'match_date' => Carbon::parse('2026-03-11 12:45:00'),
                'status' => 'finished',
                'home_goals' => 1,
                'away_goals' => 1,
                'round' => 'Ronda de 16',
                'scorers' => [
                    ['name' => 'Robert Andrich', 'minute' => 46, 'team' => 'home'],
                    ['name' => 'Kai Havertz', 'minute' => 89, 'team' => 'away', 'is_red_card' => false],
                ],
                'attendance' => 30210,
                'venue_name' => 'BayArena',
                'referee_name' => 'Halil Meler',
                'home_stats' => [ 'xg' => 1.5, 'shots_on_target' => 3, 'shots_total' => 10, 'possession' => 45.3, 'fouls' => 9, 'yellow_cards' => 4, 'red_cards' => 0, 'corners' => 2, 'saves' => 1, 'passes_total' => 400, 'passes_accuracy' => 82.0 ],
                'away_stats' => [ 'xg' => 1.8, 'shots_on_target' => 2, 'shots_total' => 6, 'possession' => 54.7, 'fouls' => 10, 'yellow_cards' => 3, 'red_cards' => 0, 'corners' => 3, 'saves' => 2, 'passes_total' => 500, 'passes_accuracy' => 85.0 ],
                'insight' => '¡A mano en la ida de octavos! Bayer Leverkusen y Arsenal igualaron en Alemania'
            ],
            // 2. SC Freiburg 3 - 3 Bayer Leverkusen (Bundesliga)
            [
                'league_id' => $bundesliga->id,
                'home_team_id' => $freiburg->id,
                'away_team_id' => $leverkusen->id,
                'match_date' => Carbon::parse('2026-03-07 09:30:00'),
                'status' => 'finished',
                'home_goals' => 3,
                'away_goals' => 3,
                'round' => 'Matchday',
                'scorers' => [
                    ['name' => 'Vincenzo Grifo', 'minute' => 34, 'team' => 'home'],
                    ['name' => 'Yuito Suzuki', 'minute' => 43, 'team' => 'home'],
                    ['name' => 'Matthias Ginter', 'minute' => 86, 'team' => 'home'],
                    ['name' => 'Christian Kofana', 'minute' => 37, 'team' => 'away'],
                    ['name' => 'Alejandro Grimaldo', 'minute' => '45+3', 'team' => 'away'],
                    ['name' => 'Martin Terrier', 'minute' => 52, 'team' => 'away'],
                ],
                'attendance' => 34100,
                'venue_name' => 'Europa-Park Stadion',
                'referee_name' => 'Not Specified',
                'home_stats' => [ 'xg' => 2.1, 'shots_on_target' => 9, 'shots_total' => 21, 'possession' => 47.4, 'fouls' => 7, 'yellow_cards' => 3, 'red_cards' => 0, 'corners' => 5, 'saves' => 2, 'passes_total' => 450, 'passes_accuracy' => 80.0 ],
                'away_stats' => [ 'xg' => 1.9, 'shots_on_target' => 5, 'shots_total' => 17, 'possession' => 52.6, 'fouls' => 8, 'yellow_cards' => 3, 'red_cards' => 0, 'corners' => 2, 'saves' => 6, 'passes_total' => 500, 'passes_accuracy' => 83.0 ],
                'insight' => 'Friburgo y Bayer Leverkusen repartieron puntos en un partidazo por la Bundesliga'
            ],
            // 3. Hamburg SV 0 - 1 Bayer Leverkusen (Bundesliga)
            [
                'league_id' => $bundesliga->id,
                'home_team_id' => $hamburg->id,
                'away_team_id' => $leverkusen->id,
                'match_date' => Carbon::parse('2026-03-04 14:30:00'),
                'status' => 'finished',
                'home_goals' => 0,
                'away_goals' => 1,
                'round' => 'Matchday',
                'scorers' => [
                    ['name' => 'Christian Kofana', 'minute' => 73, 'team' => 'away'],
                ],
                'attendance' => 57000,
                'venue_name' => 'Volksparkstadion',
                'referee_name' => 'Robin Braun',
                'home_stats' => [ 'xg' => 0.8, 'shots_on_target' => 3, 'shots_total' => 10, 'possession' => 36.9, 'fouls' => 12, 'yellow_cards' => 0, 'red_cards' => 0, 'corners' => 2, 'saves' => 3, 'passes_total' => 350, 'passes_accuracy' => 78.0 ],
                'away_stats' => [ 'xg' => 1.3, 'shots_on_target' => 4, 'shots_total' => 14, 'possession' => 63.1, 'fouls' => 11, 'yellow_cards' => 2, 'red_cards' => 0, 'corners' => 7, 'saves' => 3, 'passes_total' => 600, 'passes_accuracy' => 88.0 ],
                'insight' => '¡Bayer Leverkusen trabajó el partido y se quedó con un buen triunfo ante Hamburgo!'
            ],
            // 4. Bayer Leverkusen 1 - 1 Mainz (Bundesliga)
            [
                'league_id' => $bundesliga->id,
                'home_team_id' => $leverkusen->id,
                'away_team_id' => $mainz->id,
                'match_date' => Carbon::parse('2026-02-28 09:30:00'),
                'status' => 'finished',
                'home_goals' => 1,
                'away_goals' => 1,
                'round' => 'Matchday',
                'scorers' => [
                    ['name' => 'Jarell Quansah', 'minute' => 88, 'team' => 'home'],
                    ['name' => 'Sheraldo Becker', 'minute' => 67, 'team' => 'away'],
                ],
                'attendance' => 30210,
                'venue_name' => 'BayArena',
                'referee_name' => 'Tobias Stieler',
                'home_stats' => [ 'xg' => 1.2, 'shots_on_target' => 5, 'shots_total' => 12, 'possession' => 66.2, 'fouls' => 9, 'yellow_cards' => 1, 'red_cards' => 0, 'corners' => 6, 'saves' => 3, 'passes_total' => 650, 'passes_accuracy' => 89.0 ],
                'away_stats' => [ 'xg' => 1.0, 'shots_on_target' => 4, 'shots_total' => 8, 'possession' => 33.8, 'fouls' => 13, 'yellow_cards' => 2, 'red_cards' => 0, 'corners' => 2, 'saves' => 4, 'passes_total' => 300, 'passes_accuracy' => 75.0 ],
                'insight' => 'Sobre el final, y gracias a Quansah, Bayer Leverkusen se salvó de la derrota e igualó 1-1 ante Mainz'
            ],
            // 5. Bayer Leverkusen 0 - 0 Olympiacos (CL)
            [
                'league_id' => $championsLeague->id,
                'home_team_id' => $leverkusen->id,
                'away_team_id' => $olympiacos->id,
                'match_date' => Carbon::parse('2026-02-24 15:00:00'),
                'status' => 'finished',
                'home_goals' => 0,
                'away_goals' => 0,
                'round' => 'Knockout Round Playoffs',
                'scorers' => [],
                'attendance' => 30210,
                'venue_name' => 'BayArena',
                'referee_name' => 'Not Specified',
                'home_stats' => [ 'xg' => 0.5, 'shots_on_target' => 1, 'shots_total' => 7, 'possession' => 46.7, 'fouls' => 6, 'yellow_cards' => 0, 'red_cards' => 0, 'corners' => 4, 'saves' => 1, 'passes_total' => 450, 'passes_accuracy' => 82.0 ],
                'away_stats' => [ 'xg' => 0.4, 'shots_on_target' => 1, 'shots_total' => 7, 'possession' => 53.3, 'fouls' => 8, 'yellow_cards' => 1, 'red_cards' => 0, 'corners' => 5, 'saves' => 1, 'passes_total' => 510, 'passes_accuracy' => 84.0 ],
                'insight' => 'Juego de Vuelta - Bayer Leverkusen avanza 2-0 en el global'
            ],
            // 6. 1. FC Union Berlin 1 - 0 Bayer Leverkusen (Bundesliga)
            [
                'league_id' => $bundesliga->id,
                'home_team_id' => $unionBerlin->id,
                'away_team_id' => $leverkusen->id,
                'match_date' => Carbon::parse('2026-02-21 09:30:00'),
                'status' => 'finished',
                'home_goals' => 1,
                'away_goals' => 0,
                'round' => 'Matchday',
                'scorers' => [
                    ['name' => 'Rani Khedira', 'minute' => 28, 'team' => 'home'],
                ],
                'attendance' => 22012,
                'venue_name' => 'Stadion An der Alten Försterei',
                'referee_name' => 'Not Specified',
                'home_stats' => [ 'xg' => 1.0, 'shots_on_target' => 4, 'shots_total' => 8, 'possession' => 35.3, 'fouls' => 15, 'yellow_cards' => 5, 'red_cards' => 0, 'corners' => 4, 'saves' => 3, 'passes_total' => 320, 'passes_accuracy' => 74.0 ],
                'away_stats' => [ 'xg' => 1.6, 'shots_on_target' => 1, 'shots_total' => 16, 'possession' => 64.7, 'fouls' => 7, 'yellow_cards' => 2, 'red_cards' => 0, 'corners' => 5, 'saves' => 3, 'passes_total' => 600, 'passes_accuracy' => 86.0 ],
                'insight' => '¡Union Berlin volvió al triunfo y es noticia en la Bundesliga!'
            ],
            // 7. Olympiacos 0 - 2 Bayer Leverkusen (CL)
            [
                'league_id' => $championsLeague->id,
                'home_team_id' => $olympiacos->id,
                'away_team_id' => $leverkusen->id,
                'match_date' => Carbon::parse('2026-02-18 15:00:00'),
                'status' => 'finished',
                'home_goals' => 0,
                'away_goals' => 2,
                'round' => 'Knockout Round Playoffs',
                'scorers' => [
                    ['name' => 'Patrik Schick', 'minute' => 60, 'team' => 'away'],
                    ['name' => 'Patrik Schick', 'minute' => 63, 'team' => 'away'],
                ],
                'attendance' => 32300,
                'venue_name' => 'Georgios Karaiskakis Stadium',
                'referee_name' => 'Not Specified',
                'home_stats' => [ 'xg' => 0.5, 'shots_on_target' => 1, 'shots_total' => 13, 'possession' => 42.1, 'fouls' => 7, 'yellow_cards' => 1, 'red_cards' => 0, 'corners' => 3, 'saves' => 3, 'passes_total' => 390, 'passes_accuracy' => 80.0 ],
                'away_stats' => [ 'xg' => 2.0, 'shots_on_target' => 5, 'shots_total' => 8, 'possession' => 57.9, 'fouls' => 9, 'yellow_cards' => 1, 'red_cards' => 0, 'corners' => 3, 'saves' => 1, 'passes_total' => 540, 'passes_accuracy' => 87.0 ],
                'insight' => 'El Leverkusen ganó por un doblete de Schick y quedó a un paso de los octavos'
            ],
            // 8. Bayer Leverkusen 3 - 0 Villarreal (CL)
            [
                'league_id' => $championsLeague->id,
                'home_team_id' => $leverkusen->id,
                'away_team_id' => $villarreal->id,
                'match_date' => Carbon::parse('2026-01-28 15:00:00'),
                'status' => 'finished',
                'home_goals' => 3,
                'away_goals' => 0,
                'round' => 'League Phase',
                'scorers' => [
                    ['name' => 'Malik Tillman', 'minute' => 12, 'team' => 'home'],
                    ['name' => 'Malik Tillman', 'minute' => 35, 'team' => 'home'],
                    ['name' => 'Alejandro Grimaldo', 'minute' => 57, 'team' => 'home'],
                ],
                'attendance' => 30210,
                'venue_name' => 'BayArena',
                'referee_name' => 'Not Specified',
                'home_stats' => [ 'xg' => 2.5, 'shots_on_target' => 7, 'shots_total' => 15, 'possession' => 65.1, 'fouls' => 7, 'yellow_cards' => 0, 'red_cards' => 0, 'corners' => 4, 'saves' => 2, 'passes_total' => 620, 'passes_accuracy' => 89.0 ],
                'away_stats' => [ 'xg' => 0.3, 'shots_on_target' => 2, 'shots_total' => 5, 'possession' => 34.9, 'fouls' => 15, 'yellow_cards' => 3, 'red_cards' => 0, 'corners' => 1, 'saves' => 4, 'passes_total' => 330, 'passes_accuracy' => 76.0 ],
                'insight' => 'Leverkusen goleó al Villarreal y jugará los playoffs de la Champions'
            ],
            // 9. TSG Hoffenheim 1 - 0 Bayer Leverkusen (Bundesliga)
            [
                'league_id' => $bundesliga->id,
                'home_team_id' => $hoffenheim->id,
                'away_team_id' => $leverkusen->id,
                'match_date' => Carbon::parse('2026-01-17 09:30:00'),
                'status' => 'finished',
                'home_goals' => 1,
                'away_goals' => 0,
                'round' => 'Matchday',
                'scorers' => [
                    ['name' => 'Wouter Burger', 'minute' => 9, 'team' => 'home'],
                ],
                'attendance' => 26957,
                'venue_name' => 'PreZero Arena',
                'referee_name' => 'Daniel Schlager',
                'home_stats' => [ 'xg' => 1.4, 'shots_on_target' => 8, 'shots_total' => 19, 'possession' => 38.0, 'fouls' => 17, 'yellow_cards' => 2, 'red_cards' => 0, 'corners' => 3, 'saves' => 2, 'passes_total' => 360, 'passes_accuracy' => 77.0 ],
                'away_stats' => [ 'xg' => 0.6, 'shots_on_target' => 2, 'shots_total' => 8, 'possession' => 62.0, 'fouls' => 7, 'yellow_cards' => 1, 'red_cards' => 0, 'corners' => 5, 'saves' => 7, 'passes_total' => 580, 'passes_accuracy' => 86.0 ],
                'insight' => 'Triunfo importante de Hoffenheim ante Bayer Leverkusen'
            ],
        ];

        foreach ($matchesData as $data) {
            $match = FootballMatch::updateOrCreate(
                [
                    'league_id' => $data['league_id'],
                    'home_team_id' => $data['home_team_id'],
                    'away_team_id' => $data['away_team_id'],
                    'match_date' => $data['match_date'],
                ],
                [
                    'status' => $data['status'],
                    'home_goals' => $data['home_goals'],
                    'away_goals' => $data['away_goals'],
                    'round' => $data['round'],
                    'scorers' => json_encode($data['scorers']),
                    'attendance' => $data['attendance'],
                    'venue_name' => $data['venue_name'],
                    'referee_name' => $data['referee_name'],
                ]
            );

            // Home Stats
            MatchStatistic::updateOrCreate(
                ['match_id' => $match->id, 'team_id' => $data['home_team_id']],
                $data['home_stats']
            );

            // Away Stats
            MatchStatistic::updateOrCreate(
                ['match_id' => $match->id, 'team_id' => $data['away_team_id']],
                $data['away_stats']
            );

            // Prediction/Insight
            Prediction::updateOrCreate(
                ['match_id' => $match->id],
                [
                    'model_version' => 'xgb_rf_v1',
                    'home_win_prob' => 33,
                    'draw_prob' => 33,
                    'away_win_prob' => 34,
                    'predicted_home_goals' => $data['home_goals'],
                    'predicted_away_goals' => $data['away_goals'],
                    'ai_insight' => $data['insight'],
                    'predicted_at' => $data['match_date']->copy()->subHours(12),
                    'was_correct' => true,
                ]
            );

            // Context
            MatchContext::updateOrCreate(
                ['match_id' => $match->id],
                [
                    'importance' => 'regular',
                    'home_streak' => 0,
                    'away_streak' => 0,
                    'home_injuries' => 0,
                    'away_injuries' => 0,
                ]
            );
        }
    }
}
