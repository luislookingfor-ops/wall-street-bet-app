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

class RecentRealMadridMatchesSeeder extends Seeder
{
    public function run(): void
    {
        $championsLeague = League::firstOrCreate(
            ['name' => 'Champions League'],
            ['country' => 'Europe', 'type' => 'international', 'season' => 2025]
        );

        $laLiga = League::firstOrCreate(
            ['name' => 'La Liga'],
            ['country' => 'Spain', 'type' => 'league', 'season' => 2025]
        );

        $realMadrid = Team::where('name', 'Real Madrid')->first() ?? Team::create([
            'name' => 'Real Madrid',
            'short_name' => 'RMA',
            'country' => 'Spain',
            'venue_name' => 'Santiago Bernabéu'
        ]);

        $manCity = Team::where('name', 'Manchester City')->first() ?? Team::create([
            'name' => 'Manchester City',
            'short_name' => 'MCI',
            'country' => 'England',
            'venue_name' => 'Etihad Stadium'
        ]);

        $benfica = Team::firstOrCreate(
            ['name' => 'Benfica'],
            ['short_name' => 'BEN', 'country' => 'Portugal', 'venue_name' => 'Estádio da Luz']
        );

        $monaco = Team::where('name', 'AS Monaco')->first() ?? Team::create([
            'name' => 'AS Monaco',
            'short_name' => 'ASM',
            'country' => 'France',
            'venue_name' => 'Stade Louis II'
        ]);

        $getafe = Team::firstOrCreate(
            ['name' => 'Getafe'],
            ['short_name' => 'GET', 'country' => 'Spain', 'venue_name' => 'Coliseum Alfonso Pérez']
        );

        $celtaVigo = Team::firstOrCreate(
            ['name' => 'Celta Vigo'],
            ['short_name' => 'VIG', 'country' => 'Spain', 'venue_name' => 'Balaídos']
        );

        $osasuna = Team::firstOrCreate(
            ['name' => 'Osasuna'],
            ['short_name' => 'OSA', 'country' => 'Spain', 'venue_name' => 'El Sadar']
        );

        $realSociedad = Team::firstOrCreate(
            ['name' => 'Real Sociedad'],
            ['short_name' => 'SOC', 'country' => 'Spain', 'venue_name' => 'Reale Arena']
        );

        $valencia = Team::firstOrCreate(
            ['name' => 'Valencia'],
            ['short_name' => 'VAL', 'country' => 'Spain', 'venue_name' => 'Mestalla']
        );

        $matchesData = [
            // CHAMPIONS LEAGUE
            [
                'league_id' => $championsLeague->id,
                'home_team_id' => $realMadrid->id,
                'away_team_id' => $manCity->id,
                'match_date' => Carbon::parse('2026-03-11 15:00:00'),
                'home_goals' => 3,
                'away_goals' => 0,
                'round' => 'Round of 16',
                'scorers' => [
                    ['name' => 'Federico Valverde', 'minute' => 20, 'team' => 'home'],
                    ['name' => 'Federico Valverde', 'minute' => 27, 'team' => 'home'],
                    ['name' => 'Federico Valverde', 'minute' => 42, 'team' => 'home'],
                ],
                'attendance' => 76066,
                'venue_name' => 'Santiago Bernabéu',
                'home_stats' => [ 'xg' => 1.8, 'shots_on_target' => 7, 'shots_total' => 12, 'possession' => 40.2, 'fouls' => 11, 'yellow_cards' => 0, 'red_cards' => 0, 'corners' => 1, 'saves' => 4 ],
                'away_stats' => [ 'xg' => 0.9, 'shots_on_target' => 4, 'shots_total' => 8, 'possession' => 59.8, 'fouls' => 13, 'yellow_cards' => 2, 'red_cards' => 0, 'corners' => 10, 'saves' => 4 ],
                'insight' => 'Show total de Valverde y triunfazo de Real Madrid ante el City por la Champions'
            ],
            [
                'league_id' => $championsLeague->id,
                'home_team_id' => $benfica->id,
                'away_team_id' => $realMadrid->id,
                'match_date' => Carbon::parse('2026-01-28 15:00:00'),
                'home_goals' => 4,
                'away_goals' => 2,
                'round' => 'League Phase',
                'scorers' => [
                    ['name' => 'Andreas Schjelderup', 'minute' => 36, 'team' => 'home'],
                    ['name' => 'Andreas Schjelderup', 'minute' => 54, 'team' => 'home'],
                    ['name' => 'Vangelis Pavlidis', 'minute' => '45+5', 'team' => 'home', 'is_penalty' => true],
                    ['name' => 'Anatoliy Trubin', 'minute' => '90+8', 'team' => 'home'],
                    ['name' => 'Kylian Mbappé', 'minute' => 30, 'team' => 'away'],
                    ['name' => 'Kylian Mbappé', 'minute' => 58, 'team' => 'away'],
                    ['name' => 'Raúl Asencio', 'minute' => '90+2', 'team' => 'away', 'is_red_card' => true],
                    ['name' => 'Rodrygo', 'minute' => '90+6', 'team' => 'away', 'is_red_card' => true],
                ],
                'attendance' => 64305,
                'venue_name' => 'Estádio da Luz',
                'home_stats' => [ 'xg' => 2.4, 'shots_on_target' => 12, 'shots_total' => 22, 'possession' => 32.8, 'fouls' => 11, 'yellow_cards' => 2, 'red_cards' => 0, 'corners' => 6, 'saves' => 4 ],
                'away_stats' => [ 'xg' => 1.5, 'shots_on_target' => 6, 'shots_total' => 16, 'possession' => 67.2, 'fouls' => 15, 'yellow_cards' => 4, 'red_cards' => 2, 'corners' => 5, 'saves' => 7 ],
                'insight' => 'Real Madrid y Atlético quedaron fuera del Top 8 y jugarán el playoff'
            ],
            [
                'league_id' => $championsLeague->id,
                'home_team_id' => $realMadrid->id,
                'away_team_id' => $monaco->id,
                'match_date' => Carbon::parse('2026-01-20 15:00:00'),
                'home_goals' => 6,
                'away_goals' => 1,
                'round' => 'League Phase',
                'scorers' => [
                    ['name' => 'Kylian Mbappé', 'minute' => 5, 'team' => 'home'],
                    ['name' => 'Kylian Mbappé', 'minute' => 26, 'team' => 'home'],
                    ['name' => 'Franco Mastantuono', 'minute' => 51, 'team' => 'home'],
                    ['name' => 'Thilo Kehrer', 'minute' => 55, 'team' => 'home', 'is_own_goal' => true],
                    ['name' => 'Vinícius Júnior', 'minute' => 63, 'team' => 'home'],
                    ['name' => 'Jude Bellingham', 'minute' => 80, 'team' => 'home'],
                    ['name' => 'Jordan Teze', 'minute' => 72, 'team' => 'away'],
                ],
                'attendance' => 73599,
                'venue_name' => 'Santiago Bernabéu',
                'home_stats' => [ 'xg' => 3.2, 'shots_on_target' => 5, 'shots_total' => 25, 'possession' => 49.1, 'fouls' => 9, 'yellow_cards' => 1, 'red_cards' => 0, 'corners' => 10, 'saves' => 5 ],
                'away_stats' => [ 'xg' => 1.1, 'shots_on_target' => 6, 'shots_total' => 20, 'possession' => 50.9, 'fouls' => 11, 'yellow_cards' => 1, 'red_cards' => 0, 'corners' => 6, 'saves' => 1 ],
                'insight' => '¡La colgó del ángulo! Golazo de Vinicius para el 5-0 de Real Madrid'
            ],
            [
                'league_id' => $championsLeague->id,
                'home_team_id' => $benfica->id,
                'away_team_id' => $realMadrid->id,
                'match_date' => Carbon::parse('2026-02-17 15:00:00'),
                'home_goals' => 0,
                'away_goals' => 1,
                'round' => 'Knockout Round Playoffs',
                'scorers' => [
                    ['name' => 'Vinícius Júnior', 'minute' => 50, 'team' => 'away'],
                ],
                'attendance' => 66387,
                'venue_name' => 'Estádio da Luz',
                'home_stats' => [ 'xg' => 0.6, 'shots_on_target' => 3, 'shots_total' => 10, 'possession' => 41.7, 'fouls' => 6, 'yellow_cards' => 2, 'red_cards' => 0, 'corners' => 3, 'saves' => 6 ],
                'away_stats' => [ 'xg' => 1.4, 'shots_on_target' => 7, 'shots_total' => 16, 'possession' => 58.3, 'fouls' => 9, 'yellow_cards' => 2, 'red_cards' => 0, 'corners' => 6, 'saves' => 3 ],
                'insight' => 'En un partido muy caliente, Real Madrid venció a Benfica con un golazo de Vinícius'
            ],
            [
                'league_id' => $championsLeague->id,
                'home_team_id' => $realMadrid->id,
                'away_team_id' => $benfica->id,
                'match_date' => Carbon::parse('2026-02-25 15:00:00'),
                'home_goals' => 2,
                'away_goals' => 1,
                'round' => 'Knockout Round Playoffs',
                'scorers' => [
                    ['name' => 'Aurélien Tchouaméni', 'minute' => 16, 'team' => 'home'],
                    ['name' => 'Vinícius Júnior', 'minute' => 80, 'team' => 'home'],
                    ['name' => 'Rafa Silva', 'minute' => 14, 'team' => 'away'],
                ],
                'attendance' => 76745,
                'venue_name' => 'Santiago Bernabéu',
                'home_stats' => [ 'xg' => 1.7, 'shots_on_target' => 4, 'shots_total' => 14, 'possession' => 55.8, 'fouls' => 16, 'yellow_cards' => 2, 'red_cards' => 0, 'corners' => 4, 'saves' => 4 ],
                'away_stats' => [ 'xg' => 1.0, 'shots_on_target' => 4, 'shots_total' => 12, 'possession' => 44.2, 'fouls' => 10, 'yellow_cards' => 2, 'red_cards' => 0, 'corners' => 7, 'saves' => 2 ],
                'insight' => 'Vinícius hizo un gol y Real Madrid eliminó al Benfica de la UEFA Champions League'
            ],
            // LA LIGA
            [
                'league_id' => $laLiga->id,
                'home_team_id' => $realMadrid->id,
                'away_team_id' => $getafe->id,
                'match_date' => Carbon::parse('2026-03-02 15:00:00'),
                'home_goals' => 0,
                'away_goals' => 1,
                'round' => 'Matchday',
                'scorers' => [
                    ['name' => 'Martín Satriano', 'minute' => 39, 'team' => 'away'],
                    ['name' => 'Franco Mastantuono', 'minute' => '90+5', 'team' => 'home', 'is_red_card' => true],
                    ['name' => 'Adrián Liso', 'minute' => '90+7', 'team' => 'away', 'is_red_card' => true],
                ],
                'attendance' => 65104,
                'venue_name' => 'Santiago Bernabéu',
                'referee_name' => 'Alejandro Muñiz Ruiz',
                'home_stats' => [ 'xg' => 1.9, 'shots_on_target' => 7, 'shots_total' => 18, 'possession' => 77.2, 'fouls' => 11, 'yellow_cards' => 4, 'red_cards' => 1, 'corners' => 10, 'saves' => 2 ],
                'away_stats' => [ 'xg' => 0.8, 'shots_on_target' => 3, 'shots_total' => 9, 'possession' => 22.8, 'fouls' => 17, 'yellow_cards' => 4, 'red_cards' => 1, 'corners' => 2, 'saves' => 7 ],
                'insight' => 'Real Madrid perdió con Getafe en el Bernabéu y Mastantuono fue expulsado'
            ],
            [
                'league_id' => $laLiga->id,
                'home_team_id' => $celtaVigo->id,
                'away_team_id' => $realMadrid->id,
                'match_date' => Carbon::parse('2026-03-06 15:00:00'),
                'home_goals' => 1,
                'away_goals' => 2,
                'round' => 'Matchday',
                'scorers' => [
                    ['name' => 'Borja Iglesias', 'minute' => 25, 'team' => 'home'],
                    ['name' => 'Aurélien Tchouaméni', 'minute' => 11, 'team' => 'away'],
                    ['name' => 'Federico Valverde', 'minute' => '90+4', 'team' => 'away'],
                ],
                'attendance' => 22048,
                'venue_name' => 'Balaídos',
                'home_stats' => [ 'xg' => 1.0, 'shots_on_target' => 4, 'shots_total' => 8, 'possession' => 36.7, 'fouls' => 4, 'yellow_cards' => 1, 'red_cards' => 0, 'corners' => 1, 'saves' => 1 ],
                'away_stats' => [ 'xg' => 1.8, 'shots_on_target' => 3, 'shots_total' => 14, 'possession' => 63.3, 'fouls' => 12, 'yellow_cards' => 2, 'red_cards' => 0, 'corners' => 6, 'saves' => 3 ],
                'insight' => 'Con gol agónico de Valverde, Real Madrid venció a Celta de Vigo y sigue en la pelea'
            ],
            [
                'league_id' => $laLiga->id,
                'home_team_id' => $osasuna->id,
                'away_team_id' => $realMadrid->id,
                'match_date' => Carbon::parse('2026-02-21 12:30:00'),
                'home_goals' => 2,
                'away_goals' => 1,
                'round' => 'Matchday',
                'scorers' => [
                    ['name' => 'Ante Budimir', 'minute' => 38, 'team' => 'home', 'is_penalty' => true],
                    ['name' => 'Raúl García', 'minute' => 90, 'team' => 'home'],
                    ['name' => 'Vinícius Júnior', 'minute' => 73, 'team' => 'away'],
                ],
                'attendance' => 22480,
                'venue_name' => 'El Sadar',
                'home_stats' => [ 'xg' => 1.4, 'shots_on_target' => 2, 'shots_total' => 13, 'possession' => 38.8, 'fouls' => 19, 'yellow_cards' => 2, 'red_cards' => 0, 'corners' => 3, 'saves' => 4 ],
                'away_stats' => [ 'xg' => 1.1, 'shots_on_target' => 5, 'shots_total' => 15, 'possession' => 61.2, 'fouls' => 10, 'yellow_cards' => 4, 'red_cards' => 0, 'corners' => 7, 'saves' => 1 ],
                'insight' => '¡Victoria agónica del Osasuna ante Real Madrid por 2-1!'
            ],
            [
                'league_id' => $laLiga->id,
                'home_team_id' => $realMadrid->id,
                'away_team_id' => $realSociedad->id,
                'match_date' => Carbon::parse('2026-02-14 15:00:00'),
                'home_goals' => 4,
                'away_goals' => 1,
                'round' => 'Matchday',
                'scorers' => [
                    ['name' => 'Gonzalo García', 'minute' => 5, 'team' => 'home'],
                    ['name' => 'Vinícius Júnior', 'minute' => 25, 'team' => 'home', 'is_penalty' => true],
                    ['name' => 'Vinícius Júnior', 'minute' => 48, 'team' => 'home', 'is_penalty' => true],
                    ['name' => 'Federico Valverde', 'minute' => 31, 'team' => 'home'],
                    ['name' => 'Mikel Oyarzabal', 'minute' => 21, 'team' => 'away', 'is_penalty' => true],
                ],
                'attendance' => 74176,
                'venue_name' => 'Santiago Bernabéu',
                'home_stats' => [ 'xg' => 3.2, 'shots_on_target' => 5, 'shots_total' => 11, 'possession' => 51.8, 'fouls' => 10, 'yellow_cards' => 1, 'red_cards' => 0, 'corners' => 4, 'saves' => 2 ],
                'away_stats' => [ 'xg' => 1.1, 'shots_on_target' => 3, 'shots_total' => 13, 'possession' => 48.2, 'fouls' => 9, 'yellow_cards' => 1, 'red_cards' => 0, 'corners' => 6, 'saves' => 0 ],
                'insight' => 'Doblete de Vinicius, grito de Valverde, goleada del Real Madrid y liderazgo en LaLiga'
            ],
            [
                'league_id' => $laLiga->id,
                'home_team_id' => $valencia->id,
                'away_team_id' => $realMadrid->id,
                'match_date' => Carbon::parse('2026-02-08 15:00:00'),
                'home_goals' => 0,
                'away_goals' => 2,
                'round' => 'Matchday',
                'scorers' => [
                    ['name' => 'Álvaro Carreras', 'minute' => 65, 'team' => 'away'],
                    ['name' => 'Kylian Mbappé', 'minute' => '90+1', 'team' => 'away'],
                ],
                'attendance' => 47515,
                'venue_name' => 'Mestalla Stadium',
                'referee_name' => 'Javier Alberola Rojas',
                'home_stats' => [ 'xg' => 0.5, 'shots_on_target' => 0, 'shots_total' => 7, 'possession' => 39.9, 'fouls' => 10, 'yellow_cards' => 1, 'red_cards' => 0, 'corners' => 5, 'saves' => 4 ],
                'away_stats' => [ 'xg' => 1.4, 'shots_on_target' => 6, 'shots_total' => 11, 'possession' => 60.1, 'fouls' => 13, 'yellow_cards' => 1, 'red_cards' => 0, 'corners' => 8, 'saves' => 0 ],
                'insight' => '¡El goleador siempre está! Mbappé puso el 2-0 ante Valencia'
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
                    'status' => 'finished',
                    'home_goals' => $data['home_goals'],
                    'away_goals' => $data['away_goals'],
                    'round' => $data['round'],
                    'scorers' => json_encode($data['scorers']),
                    'attendance' => $data['attendance'],
                    'venue_name' => $data['venue_name'],
                    'referee_name' => 'Not Specified',
                ]
            );

            MatchStatistic::updateOrCreate(
                ['match_id' => $match->id, 'team_id' => $data['home_team_id']],
                $data['home_stats']
            );

            MatchStatistic::updateOrCreate(
                ['match_id' => $match->id, 'team_id' => $data['away_team_id']],
                $data['away_stats']
            );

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

            MatchContext::updateOrCreate(
                ['match_id' => $match->id],
                [
                    'importance' => 'knockout',
                    'home_streak' => 0,
                    'away_streak' => 0,
                    'home_injuries' => 0,
                    'away_injuries' => 0,
                ]
            );
        }
    }
}
