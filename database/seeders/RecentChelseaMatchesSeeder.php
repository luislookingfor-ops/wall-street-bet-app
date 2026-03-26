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

class RecentChelseaMatchesSeeder extends Seeder
{
    public function run(): void
    {
        $championsLeague = League::firstOrCreate(
            ['name' => 'Champions League'],
            ['country' => 'Europe', 'type' => 'international', 'season' => 2025]
        );
        $premierLeague = League::firstOrCreate(
            ['name' => 'Premier League'],
            ['country' => 'England', 'type' => 'league', 'season' => 2025]
        );

        $chelsea = Team::firstOrCreate(
            ['name' => 'Chelsea'],
            ['short_name' => 'CHE', 'country' => 'England', 'venue_name' => 'Stamford Bridge', 'logo_url' => 'https://logodownload.org/wp-content/uploads/2016/03/chelsea-fc-logo-1.png']
        );

        $psg = Team::firstOrCreate(
            ['name' => 'Paris Saint-Germain'],
            ['short_name' => 'PSG', 'country' => 'France', 'venue_name' => 'Parc des Princes']
        );

        $napoli = Team::firstOrCreate(
            ['name' => 'Napoli'],
            ['short_name' => 'NAP', 'country' => 'Italy', 'venue_name' => 'Stadio Diego Armando Maradona']
        );

        $pafos = Team::firstOrCreate(
            ['name' => 'Pafos'],
            ['short_name' => 'PAF', 'country' => 'Cyprus', 'venue_name' => 'Stelios Kyriakides Stadium']
        );

        $atalanta = Team::firstOrCreate(
            ['name' => 'Atalanta'],
            ['short_name' => 'ATA', 'country' => 'Italy', 'venue_name' => 'Gewiss Stadium']
        );

        $astonVilla = Team::firstOrCreate(
            ['name' => 'Aston Villa'],
            ['short_name' => 'AVL', 'country' => 'England', 'venue_name' => 'Villa Park']
        );

        $arsenal = Team::firstOrCreate(
            ['name' => 'Arsenal'],
            ['short_name' => 'ARS', 'country' => 'England', 'venue_name' => 'Emirates Stadium']
        );

        $burnley = Team::firstOrCreate(
            ['name' => 'Burnley'],
            ['short_name' => 'BRN', 'country' => 'England', 'venue_name' => 'Turf Moor']
        );

        $leeds = Team::firstOrCreate(
            ['name' => 'Leeds United'],
            ['short_name' => 'LEE', 'country' => 'England', 'venue_name' => 'Elland Road']
        );

        $wolves = Team::firstOrCreate(
            ['name' => 'Wolverhampton Wanderers'],
            ['short_name' => 'WOL', 'country' => 'England', 'venue_name' => 'Molineux Stadium']
        );

        $matchesData = [
            // 1. PSG 5 - 2 Chelsea (CL)
            [
                'league_id' => $championsLeague->id,
                'home_team_id' => $psg->id,
                'away_team_id' => $chelsea->id,
                'match_date' => Carbon::parse('2026-03-11 15:00:00'),
                'status' => 'finished',
                'home_goals' => 5,
                'away_goals' => 2,
                'round' => 'Ronda de 16',
                'scorers' => [
                    ['name' => 'Bradley Barcola', 'minute' => 10, 'team' => 'home'],
                    ['name' => 'Ousmane Dembélé', 'minute' => 40, 'team' => 'home'],
                    ['name' => 'Vitinha', 'minute' => 74, 'team' => 'home'],
                    ['name' => 'Khvicha Kvaratskhelia', 'minute' => 86, 'team' => 'home'],
                    ['name' => 'Khvicha Kvaratskhelia', 'minute' => '90+4', 'team' => 'home'],
                    ['name' => 'Malo Gusto', 'minute' => 28, 'team' => 'away', 'is_red_card' => false],
                    ['name' => 'Enzo Fernández', 'minute' => 57, 'team' => 'away', 'is_red_card' => false],
                ],
                'attendance' => 47566,
                'venue_name' => 'Parc des Princes',
                'referee_name' => 'Alejandro José Hernández Hernández',
                'home_stats' => [ 'xg' => 2.8, 'shots_on_target' => 8, 'shots_total' => 9, 'possession' => 58.2, 'fouls' => 14, 'yellow_cards' => 1, 'red_cards' => 0, 'corners' => 2, 'saves' => 2, 'passes_total' => 580, 'passes_accuracy' => 88.0 ],
                'away_stats' => [ 'xg' => 1.2, 'shots_on_target' => 4, 'shots_total' => 9, 'possession' => 41.8, 'fouls' => 7, 'yellow_cards' => 0, 'red_cards' => 0, 'corners' => 3, 'saves' => 3, 'passes_total' => 410, 'passes_accuracy' => 82.0 ],
                'insight' => '¡PSG aplastó al Chelsea 5-2 en la UEFA Champions League!'
            ],
            // 2. Napoli 2 - 3 Chelsea (CL)
            [
                'league_id' => $championsLeague->id,
                'home_team_id' => $napoli->id,
                'away_team_id' => $chelsea->id,
                'match_date' => Carbon::parse('2026-01-28 15:00:00'),
                'status' => 'finished',
                'home_goals' => 2,
                'away_goals' => 3,
                'round' => 'League Phase',
                'scorers' => [
                    ['name' => 'Antonio Vergara', 'minute' => 33, 'team' => 'home'],
                    ['name' => 'Rasmus Højlund', 'minute' => 43, 'team' => 'home'],
                    ['name' => 'Enzo Fernández', 'minute' => 19, 'team' => 'away', 'is_red_card' => false],
                    ['name' => 'João Pedro', 'minute' => 61, 'team' => 'away'],
                    ['name' => 'João Pedro', 'minute' => 82, 'team' => 'away'],
                ],
                'attendance' => 46513,
                'venue_name' => 'Stadio Diego Armando Maradona',
                'referee_name' => 'Not Specified',
                'home_stats' => [ 'xg' => 1.5, 'shots_on_target' => 5, 'shots_total' => 8, 'possession' => 46.0, 'fouls' => 15, 'yellow_cards' => 2, 'red_cards' => 0, 'corners' => 4, 'saves' => 2, 'passes_total' => 460, 'passes_accuracy' => 81.0 ],
                'away_stats' => [ 'xg' => 2.1, 'shots_on_target' => 5, 'shots_total' => 11, 'possession' => 54.0, 'fouls' => 15, 'yellow_cards' => 1, 'red_cards' => 0, 'corners' => 1, 'saves' => 3, 'passes_total' => 540, 'passes_accuracy' => 86.0 ],
                'insight' => '¡Triunfazo de Chelsea ante Napoli! Obtuvo su lugar en los octavos de final'
            ],
            // 3. Chelsea 1 - 0 Pafos (CL)
            [
                'league_id' => $championsLeague->id,
                'home_team_id' => $chelsea->id,
                'away_team_id' => $pafos->id,
                'match_date' => Carbon::parse('2026-01-21 15:00:00'),
                'status' => 'finished',
                'home_goals' => 1,
                'away_goals' => 0,
                'round' => 'League Phase',
                'scorers' => [
                    ['name' => 'Moisés Caicedo', 'minute' => 78, 'team' => 'home'],
                ],
                'attendance' => 30774,
                'venue_name' => 'Stamford Bridge',
                'referee_name' => 'Erik Lambrechts',
                'home_stats' => [ 'xg' => 2.2, 'shots_on_target' => 7, 'shots_total' => 21, 'possession' => 71.4, 'fouls' => 6, 'yellow_cards' => 2, 'red_cards' => 0, 'corners' => 15, 'saves' => 2, 'passes_total' => 700, 'passes_accuracy' => 89.0 ],
                'away_stats' => [ 'xg' => 0.3, 'shots_on_target' => 2, 'shots_total' => 4, 'possession' => 28.6, 'fouls' => 10, 'yellow_cards' => 3, 'red_cards' => 0, 'corners' => 2, 'saves' => 6, 'passes_total' => 280, 'passes_accuracy' => 72.0 ],
                'insight' => '¡Con gol de Moisés Caicedo, el Chelsea ganó en la UEFA Champions League!'
            ],
            // 4. Atalanta 2 - 1 Chelsea (CL)
            [
                'league_id' => $championsLeague->id,
                'home_team_id' => $atalanta->id,
                'away_team_id' => $chelsea->id,
                'match_date' => Carbon::parse('2025-12-09 15:00:00'),
                'status' => 'finished',
                'home_goals' => 2,
                'away_goals' => 1,
                'round' => 'League Phase',
                'scorers' => [
                    ['name' => 'Gianluca Scamacca', 'minute' => 55, 'team' => 'home'],
                    ['name' => 'Charles De Ketelaere', 'minute' => 83, 'team' => 'home'],
                    ['name' => 'João Pedro', 'minute' => 25, 'team' => 'away'],
                ],
                'attendance' => 20685,
                'venue_name' => 'New Balance Arena',
                'referee_name' => 'Alejandro José Hernández Hernández',
                'home_stats' => [ 'xg' => 1.8, 'shots_on_target' => 4, 'shots_total' => 14, 'possession' => 49.4, 'fouls' => 6, 'yellow_cards' => 0, 'red_cards' => 0, 'corners' => 2, 'saves' => 4, 'passes_total' => 490, 'passes_accuracy' => 83.0 ],
                'away_stats' => [ 'xg' => 1.1, 'shots_on_target' => 5, 'shots_total' => 10, 'possession' => 50.6, 'fouls' => 14, 'yellow_cards' => 1, 'red_cards' => 0, 'corners' => 5, 'saves' => 2, 'passes_total' => 500, 'passes_accuracy' => 84.0 ],
                'insight' => 'Atalanta dio vuelta el resultado ante Chelsea'
            ],
            // 5. Aston Villa 1 - 4 Chelsea (PL)
            [
                'league_id' => $premierLeague->id,
                'home_team_id' => $astonVilla->id,
                'away_team_id' => $chelsea->id,
                'match_date' => Carbon::parse('2026-03-04 14:30:00'),
                'status' => 'finished',
                'home_goals' => 1,
                'away_goals' => 4,
                'round' => 'Matchday',
                'scorers' => [
                    ['name' => 'Douglas Luiz', 'minute' => 2, 'team' => 'home'],
                    ['name' => 'João Pedro', 'minute' => 35, 'team' => 'away'],
                    ['name' => 'João Pedro', 'minute' => '45+6', 'team' => 'away'],
                    ['name' => 'Cole Palmer', 'minute' => 55, 'team' => 'away'],
                    ['name' => 'João Pedro', 'minute' => 64, 'team' => 'away'],
                ],
                'attendance' => 42084,
                'venue_name' => 'Villa Park',
                'referee_name' => 'Not Specified',
                'home_stats' => [ 'xg' => 0.6, 'shots_on_target' => 4, 'shots_total' => 9, 'possession' => 43.1, 'fouls' => 10, 'yellow_cards' => 3, 'red_cards' => 0, 'corners' => 3, 'saves' => 4, 'passes_total' => 430, 'passes_accuracy' => 81.0 ],
                'away_stats' => [ 'xg' => 2.8, 'shots_on_target' => 8, 'shots_total' => 15, 'possession' => 56.9, 'fouls' => 9, 'yellow_cards' => 2, 'red_cards' => 0, 'corners' => 8, 'saves' => 3, 'passes_total' => 570, 'passes_accuracy' => 87.0 ],
                'insight' => 'Chelsea goleó al Aston Villa con un triplete de Joao Pedro'
            ],
            // 6. Arsenal 2 - 1 Chelsea (PL)
            [
                'league_id' => $premierLeague->id,
                'home_team_id' => $arsenal->id,
                'away_team_id' => $chelsea->id,
                'match_date' => Carbon::parse('2026-03-01 11:30:00'),
                'status' => 'finished',
                'home_goals' => 2,
                'away_goals' => 1,
                'round' => 'Matchday',
                'scorers' => [
                    ['name' => 'William Saliba', 'minute' => 21, 'team' => 'home'],
                    ['name' => 'Jurriën Timber', 'minute' => 66, 'team' => 'home'],
                    ['name' => 'Piero Hincapié', 'minute' => '45+2', 'team' => 'away', 'is_own_goal' => true],
                    ['name' => 'Pedro Neto', 'minute' => 70, 'team' => 'away', 'is_red_card' => true],
                ],
                'attendance' => 60296,
                'venue_name' => 'Emirates Stadium',
                'referee_name' => 'Not Specified',
                'home_stats' => [ 'xg' => 1.9, 'shots_on_target' => 5, 'shots_total' => 12, 'possession' => 41.1, 'fouls' => 11, 'yellow_cards' => 1, 'red_cards' => 0, 'corners' => 5, 'saves' => 4, 'passes_total' => 400, 'passes_accuracy' => 80.0 ],
                'away_stats' => [ 'xg' => 1.4, 'shots_on_target' => 3, 'shots_total' => 9, 'possession' => 58.9, 'fouls' => 14, 'yellow_cards' => 3, 'red_cards' => 1, 'corners' => 10, 'saves' => 3, 'passes_total' => 550, 'passes_accuracy' => 86.0 ],
                'insight' => '¡Triunfazo del Arsenal ante Chelsea para acercarse al título!'
            ],
            // 7. Chelsea 1 - 1 Burnley (PL)
            [
                'league_id' => $premierLeague->id,
                'home_team_id' => $chelsea->id,
                'away_team_id' => $burnley->id,
                'match_date' => Carbon::parse('2026-02-21 10:00:00'),
                'status' => 'finished',
                'home_goals' => 1,
                'away_goals' => 1,
                'round' => 'Matchday',
                'scorers' => [
                    ['name' => 'João Pedro', 'minute' => 4, 'team' => 'home'],
                    ['name' => 'Wesley Fofana', 'minute' => 72, 'team' => 'home', 'is_red_card' => true],
                    ['name' => 'Zian Flemming', 'minute' => '90+3', 'team' => 'away'],
                ],
                'attendance' => 39603,
                'venue_name' => 'Stamford Bridge',
                'referee_name' => 'Not Specified',
                'home_stats' => [ 'xg' => 1.2, 'shots_on_target' => 2, 'shots_total' => 12, 'possession' => 66.5, 'fouls' => 13, 'yellow_cards' => 2, 'red_cards' => 1, 'corners' => 9, 'saves' => 3, 'passes_total' => 610, 'passes_accuracy' => 88.0 ],
                'away_stats' => [ 'xg' => 1.0, 'shots_on_target' => 4, 'shots_total' => 12, 'possession' => 33.5, 'fouls' => 11, 'yellow_cards' => 2, 'red_cards' => 0, 'corners' => 5, 'saves' => 1, 'passes_total' => 300, 'passes_accuracy' => 74.0 ],
                'insight' => 'Al Chelsea se le escapó en el final: empate 1-1 ante Burnley'
            ],
            // 8. Chelsea 2 - 2 Leeds United (PL)
            [
                'league_id' => $premierLeague->id,
                'home_team_id' => $chelsea->id,
                'away_team_id' => $leeds->id,
                'match_date' => Carbon::parse('2026-02-10 14:30:00'),
                'status' => 'finished',
                'home_goals' => 2,
                'away_goals' => 2,
                'round' => 'Matchday',
                'scorers' => [
                    ['name' => 'João Pedro', 'minute' => 24, 'team' => 'home'],
                    ['name' => 'Cole Palmer', 'minute' => 58, 'team' => 'home'],
                    ['name' => 'Lukas Nmecha', 'minute' => 67, 'team' => 'away'],
                    ['name' => 'Noah Okafor', 'minute' => 73, 'team' => 'away'],
                ],
                'attendance' => 39253,
                'venue_name' => 'Stamford Bridge',
                'referee_name' => 'Robert Jones',
                'home_stats' => [ 'xg' => 2.0, 'shots_on_target' => 4, 'shots_total' => 19, 'possession' => 65.8, 'fouls' => 9, 'yellow_cards' => 4, 'red_cards' => 0, 'corners' => 4, 'saves' => 0, 'passes_total' => 600, 'passes_accuracy' => 87.0 ],
                'away_stats' => [ 'xg' => 0.8, 'shots_on_target' => 2, 'shots_total' => 4, 'possession' => 34.2, 'fouls' => 13, 'yellow_cards' => 4, 'red_cards' => 0, 'corners' => 1, 'saves' => 2, 'passes_total' => 310, 'passes_accuracy' => 75.0 ],
                'insight' => 'Al Chelsea se le escapó la victoria ante Leeds'
            ],
            // 9. Wolves 1 - 3 Chelsea (PL)
            [
                'league_id' => $premierLeague->id,
                'home_team_id' => $wolves->id,
                'away_team_id' => $chelsea->id,
                'match_date' => Carbon::parse('2026-02-07 10:00:00'),
                'status' => 'finished',
                'home_goals' => 1,
                'away_goals' => 3,
                'round' => 'Matchday',
                'scorers' => [
                    ['name' => 'Tolu Arokodare', 'minute' => 54, 'team' => 'home'],
                    ['name' => 'Cole Palmer', 'minute' => 13, 'team' => 'away'],
                    ['name' => 'Cole Palmer', 'minute' => 35, 'team' => 'away'],
                    ['name' => 'Cole Palmer', 'minute' => 38, 'team' => 'away'],
                ],
                'attendance' => 29762,
                'venue_name' => 'Molineux Stadium',
                'referee_name' => 'Jarred Gillett',
                'home_stats' => [ 'xg' => 0.9, 'shots_on_target' => 3, 'shots_total' => 11, 'possession' => 33.7, 'fouls' => 9, 'yellow_cards' => 1, 'red_cards' => 0, 'corners' => 3, 'saves' => 3, 'passes_total' => 310, 'passes_accuracy' => 74.0 ],
                'away_stats' => [ 'xg' => 2.5, 'shots_on_target' => 6, 'shots_total' => 15, 'possession' => 66.3, 'fouls' => 10, 'yellow_cards' => 1, 'red_cards' => 0, 'corners' => 4, 'saves' => 2, 'passes_total' => 620, 'passes_accuracy' => 89.0 ],
                'insight' => 'Palmer brilló con su hat-trick y Chelsea venció a Wolves'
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
