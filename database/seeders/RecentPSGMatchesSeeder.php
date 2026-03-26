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

class RecentPSGMatchesSeeder extends Seeder
{
    public function run(): void
    {
        $championsLeague = League::firstOrCreate(
            ['name' => 'Champions League'],
            ['country' => 'Europe', 'type' => 'international', 'season' => 2025]
        );

        $ligue1 = League::firstOrCreate(
            ['name' => 'Ligue 1'],
            ['country' => 'France', 'type' => 'league', 'season' => 2025]
        );

        $psg = Team::where('name', 'PSG')->first() ?? Team::firstOrCreate(
            ['name' => 'PSG'],
            ['short_name' => 'PSG', 'country' => 'France', 'venue_name' => 'Parc des Princes', 'logo_url' => 'https://logodownload.org/wp-content/uploads/2017/02/psg-logo-escudo-1.png']
        );

        $chelsea = Team::where('name', 'Chelsea')->first() ?? Team::firstOrCreate(
            ['name' => 'Chelsea'],
            ['short_name' => 'CHE', 'country' => 'England', 'venue_name' => 'Stamford Bridge']
        );

        $monaco = Team::firstOrCreate(
            ['name' => 'AS Monaco'],
            ['short_name' => 'ASM', 'country' => 'France', 'venue_name' => 'Stade Louis II']
        );

        $newcastle = Team::firstOrCreate(
            ['name' => 'Newcastle United'],
            ['short_name' => 'NEW', 'country' => 'England', 'venue_name' => 'St. James\' Park']
        );

        $sporting = Team::firstOrCreate(
            ['name' => 'Sporting CP'],
            ['short_name' => 'SCP', 'country' => 'Portugal', 'venue_name' => 'Estádio José Alvalade']
        );

        $leHavre = Team::firstOrCreate(
            ['name' => 'Le Havre AC'],
            ['short_name' => 'HAC', 'country' => 'France', 'venue_name' => 'Stade Océane']
        );

        $metz = Team::firstOrCreate(
            ['name' => 'Metz'],
            ['short_name' => 'MTZ', 'country' => 'France', 'venue_name' => 'Stade Saint-Symphorien']
        );

        $rennes = Team::firstOrCreate(
            ['name' => 'Stade Rennais'],
            ['short_name' => 'REN', 'country' => 'France', 'venue_name' => 'Roazhon Park']
        );

        $marseille = Team::firstOrCreate(
            ['name' => 'Marseille'],
            ['short_name' => 'OLM', 'country' => 'France', 'venue_name' => 'Orange Vélodrome']
        );

        $matchesData = [
            // --- CHAMPIONS LEAGUE (Original 5) ---
            [
                'league_id' => $championsLeague->id,
                'home_team_id' => $psg->id,
                'away_team_id' => $chelsea->id,
                'match_date' => Carbon::parse('2026-03-11 15:00:00'),
                'home_goals' => 5,
                'away_goals' => 2,
                'round' => 'Ronda de 16',
                'scorers' => [
                    ['name' => 'Bradley Barcola', 'minute' => 10, 'team' => 'home'],
                    ['name' => 'Ousmane Dembélé', 'minute' => 40, 'team' => 'home'],
                    ['name' => 'Vitinha', 'minute' => 74, 'team' => 'home'],
                    ['name' => 'Khvicha Kvaratskhelia', 'minute' => 86, 'team' => 'home'],
                    ['name' => 'Khvicha Kvaratskhelia', 'minute' => '90+4', 'team' => 'home'],
                    ['name' => 'Malo Gusto', 'minute' => 28, 'team' => 'away'],
                    ['name' => 'Enzo Fernández', 'minute' => 57, 'team' => 'away'],
                ],
                'attendance' => 47566,
                'venue_name' => 'Parc des Princes',
                'home_stats' => [ 'xg' => 2.8, 'shots_on_target' => 8, 'shots_total' => 9, 'possession' => 58.2, 'fouls' => 14, 'yellow_cards' => 1, 'red_cards' => 0, 'corners' => 2, 'saves' => 2 ],
                'away_stats' => [ 'xg' => 1.2, 'shots_on_target' => 4, 'shots_total' => 9, 'possession' => 41.8, 'fouls' => 7, 'yellow_cards' => 0, 'red_cards' => 0, 'corners' => 3, 'saves' => 3 ],
                'insight' => '¡PSG aplastó al Chelsea 5-2 en la UEFA Champions League!'
            ],
            [
                'league_id' => $championsLeague->id,
                'home_team_id' => $psg->id,
                'away_team_id' => $monaco->id,
                'match_date' => Carbon::parse('2026-02-25 15:00:00'),
                'home_goals' => 2,
                'away_goals' => 2,
                'round' => 'Knockout Round Playoffs',
                'scorers' => [
                    ['name' => 'Marquinhos', 'minute' => 60, 'team' => 'home'],
                    ['name' => 'Khvicha Kvaratskhelia', 'minute' => 66, 'team' => 'home'],
                    ['name' => 'Maghnes Akliouche', 'minute' => 45, 'team' => 'away'],
                    ['name' => 'Jordan Teze', 'minute' => '90+1', 'team' => 'away'],
                    ['name' => 'Mamadou Coulibaly', 'minute' => 58, 'team' => 'away', 'is_red_card' => true],
                ],
                'attendance' => 47511,
                'venue_name' => 'Parc des Princes',
                'home_stats' => [ 'xg' => 1.8, 'shots_on_target' => 6, 'shots_total' => 21, 'possession' => 72.6, 'fouls' => 8, 'yellow_cards' => 1, 'red_cards' => 0, 'corners' => 8, 'saves' => 2 ],
                'away_stats' => [ 'xg' => 1.1, 'shots_on_target' => 4, 'shots_total' => 10, 'possession' => 27.4, 'fouls' => 12, 'yellow_cards' => 3, 'red_cards' => 1, 'corners' => 4, 'saves' => 4 ],
                'insight' => 'PSG bancó el triunfo de la ida, igualó 2-2 ante Monaco y pasó a octavos de final'
            ],
            [
                'league_id' => $championsLeague->id,
                'home_team_id' => $psg->id,
                'away_team_id' => $newcastle->id,
                'match_date' => Carbon::parse('2026-01-28 15:00:00'),
                'home_goals' => 1,
                'away_goals' => 1,
                'round' => 'League Phase',
                'scorers' => [
                    ['name' => 'Vitinha', 'minute' => 8, 'team' => 'home'],
                    ['name' => 'Joe Willock', 'minute' => '45+2', 'team' => 'away'],
                ],
                'attendance' => 47637,
                'venue_name' => 'Parc des Princes',
                'home_stats' => [ 'xg' => 1.9, 'shots_on_target' => 7, 'shots_total' => 25, 'possession' => 67.1, 'fouls' => 8, 'yellow_cards' => 0, 'red_cards' => 0, 'corners' => 5, 'saves' => 3 ],
                'away_stats' => [ 'xg' => 0.9, 'shots_on_target' => 4, 'shots_total' => 10, 'possession' => 32.9, 'fouls' => 8, 'yellow_cards' => 1, 'red_cards' => 0, 'corners' => 1, 'saves' => 6 ],
                'insight' => 'PSG y Newcastle empataron 1-1 en París y quedaron afuera de los ocho clasificados'
            ],
            [
                'league_id' => $championsLeague->id,
                'home_team_id' => $sporting->id,
                'away_team_id' => $psg->id,
                'match_date' => Carbon::parse('2026-01-20 15:00:00'),
                'home_goals' => 2,
                'away_goals' => 1,
                'round' => 'League Phase',
                'scorers' => [
                    ['name' => 'Luis Suárez', 'minute' => 74, 'team' => 'home'],
                    ['name' => 'Luis Suárez', 'minute' => 90, 'team' => 'home'],
                    ['name' => 'Khvicha Kvaratskhelia', 'minute' => 79, 'team' => 'away'],
                ],
                'attendance' => 51428,
                'venue_name' => 'Estádio José Alvalade',
                'home_stats' => [ 'xg' => 1.1, 'shots_on_target' => 4, 'shots_total' => 10, 'possession' => 25.4, 'fouls' => 10, 'yellow_cards' => 2, 'red_cards' => 0, 'corners' => 2, 'saves' => 5 ],
                'away_stats' => [ 'xg' => 2.4, 'shots_on_target' => 6, 'shots_total' => 28, 'possession' => 74.6, 'fouls' => 11, 'yellow_cards' => 1, 'red_cards' => 0, 'corners' => 10, 'saves' => 2 ],
                'insight' => 'Noche inolvidable: Luis Suárez la rompió ante el PSG en la Champions'
            ],
            [
                'league_id' => $championsLeague->id,
                'home_team_id' => $monaco->id,
                'away_team_id' => $psg->id,
                'match_date' => Carbon::parse('2026-02-17 15:00:00'),
                'home_goals' => 2,
                'away_goals' => 3,
                'round' => 'Knockout Round Playoffs',
                'scorers' => [
                    ['name' => 'Folarin Balogun', 'minute' => 1, 'team' => 'home'],
                    ['name' => 'Folarin Balogun', 'minute' => 18, 'team' => 'home'],
                    ['name' => 'Aleksandr Golovin', 'minute' => 48, 'team' => 'home', 'is_red_card' => true],
                    ['name' => 'Désiré Doué', 'minute' => 29, 'team' => 'away'],
                    ['name' => 'Désiré Doué', 'minute' => 67, 'team' => 'away'],
                    ['name' => 'Achraf Hakimi', 'minute' => 41, 'team' => 'away'],
                ],
                'attendance' => 10287,
                'venue_name' => 'Stade Louis II',
                'home_stats' => [ 'xg' => 0.9, 'shots_on_target' => 4, 'shots_total' => 7, 'possession' => 19.6, 'fouls' => 11, 'yellow_cards' => 2, 'red_cards' => 1, 'corners' => 1, 'saves' => 7 ],
                'away_stats' => [ 'xg' => 2.9, 'shots_on_target' => 10, 'shots_total' => 30, 'possession' => 80.4, 'fouls' => 4, 'yellow_cards' => 0, 'red_cards' => 0, 'corners' => 8, 'saves' => 2 ],
                'insight' => 'En un partidazo que tuvo de todo, PSG lo dio vuelta y se quedó con el triunfo por 3-2 ante Monaco'
            ],
            // --- LIGUE 1 (Extra 5) ---
            [
                'league_id' => $ligue1->id,
                'home_team_id' => $leHavre->id,
                'away_team_id' => $psg->id,
                'match_date' => Carbon::parse('2026-02-28 15:05:00'),
                'home_goals' => 0,
                'away_goals' => 1,
                'round' => 'Matchday',
                'scorers' => [
                    ['name' => 'Bradley Barcola', 'minute' => 37, 'team' => 'away'],
                ],
                'attendance' => 23569,
                'venue_name' => 'Stade Océane',
                'referee_name' => 'Marc Bollengier',
                'home_stats' => [ 'xg' => 0.4, 'shots_on_target' => 2, 'shots_total' => 10, 'possession' => 32.3, 'fouls' => 12, 'yellow_cards' => 3, 'red_cards' => 0, 'corners' => 3, 'saves' => 7 ],
                'away_stats' => [ 'xg' => 2.1, 'shots_on_target' => 9, 'shots_total' => 22, 'possession' => 67.7, 'fouls' => 10, 'yellow_cards' => 0, 'red_cards' => 0, 'corners' => 3, 'saves' => 2 ],
                'insight' => '¡Por la mínima, PSG superó a Le Havre en la Ligue 1!'
            ],
            [
                'league_id' => $ligue1->id,
                'home_team_id' => $psg->id,
                'away_team_id' => $monaco->id,
                'match_date' => Carbon::parse('2026-03-06 14:45:00'),
                'home_goals' => 1,
                'away_goals' => 3,
                'round' => 'Matchday',
                'scorers' => [
                    ['name' => 'Bradley Barcola', 'minute' => 71, 'team' => 'home'],
                    ['name' => 'Maghnes Akliouche', 'minute' => 27, 'team' => 'away'],
                    ['name' => 'Aleksandr Golovin', 'minute' => 55, 'team' => 'away'],
                    ['name' => 'Folarin Balogun', 'minute' => 73, 'team' => 'away'],
                ],
                'attendance' => 46808,
                'venue_name' => 'Parc des Princes',
                'home_stats' => [ 'xg' => 1.5, 'shots_on_target' => 6, 'shots_total' => 20, 'possession' => 72.1, 'fouls' => 12, 'yellow_cards' => 1, 'red_cards' => 0, 'corners' => 7, 'saves' => 3 ],
                'away_stats' => [ 'xg' => 1.8, 'shots_on_target' => 6, 'shots_total' => 11, 'possession' => 27.9, 'fouls' => 6, 'yellow_cards' => 3, 'red_cards' => 0, 'corners' => 3, 'saves' => 5 ],
                'insight' => '¡Mónaco pisó fuerte de visitante y venció a PSG en el Parque de los Príncipes!'
            ],
            [
                'league_id' => $ligue1->id,
                'home_team_id' => $psg->id,
                'away_team_id' => $metz->id,
                'match_date' => Carbon::parse('2026-02-21 15:05:00'),
                'home_goals' => 3,
                'away_goals' => 0,
                'round' => 'Matchday',
                'scorers' => [
                    ['name' => 'Désiré Doué', 'minute' => 3, 'team' => 'home'],
                    ['name' => 'Bradley Barcola', 'minute' => '45+3', 'team' => 'home'],
                    ['name' => 'Gonçalo Ramos', 'minute' => 77, 'team' => 'home'],
                ],
                'attendance' => 46841,
                'venue_name' => 'Parc des Princes',
                'home_stats' => [ 'xg' => 2.3, 'shots_on_target' => 7, 'shots_total' => 17, 'possession' => 67.1, 'fouls' => 9, 'yellow_cards' => 0, 'red_cards' => 0, 'corners' => 4, 'saves' => 0 ],
                'away_stats' => [ 'xg' => 0.2, 'shots_on_target' => 0, 'shots_total' => 3, 'possession' => 32.9, 'fouls' => 15, 'yellow_cards' => 2, 'red_cards' => 0, 'corners' => 1, 'saves' => 4 ],
                'insight' => '¡Goleada de PSG frente a Metz en la Ligue 1!'
            ],
            [
                'league_id' => $ligue1->id,
                'home_team_id' => $rennes->id,
                'away_team_id' => $psg->id,
                'match_date' => Carbon::parse('2026-02-13 13:00:00'),
                'home_goals' => 3,
                'away_goals' => 1,
                'round' => 'Matchday',
                'scorers' => [
                    ['name' => 'Mousa Al-Tamari', 'minute' => 34, 'team' => 'home'],
                    ['name' => 'Esteban Lepaul', 'minute' => 69, 'team' => 'home'],
                    ['name' => 'Breel Embolo', 'minute' => 81, 'team' => 'home'],
                    ['name' => 'Ousmane Dembélé', 'minute' => 71, 'team' => 'away'],
                ],
                'attendance' => 28545,
                'venue_name' => 'Roazhon Park',
                'referee_name' => 'Benoit Bastien',
                'home_stats' => [ 'xg' => 1.6, 'shots_on_target' => 4, 'shots_total' => 13, 'possession' => 32.6, 'fouls' => 10, 'yellow_cards' => 0, 'red_cards' => 0, 'corners' => 5, 'saves' => 6 ],
                'away_stats' => [ 'xg' => 2.2, 'shots_on_target' => 7, 'shots_total' => 22, 'possession' => 67.4, 'fouls' => 9, 'yellow_cards' => 0, 'red_cards' => 0, 'corners' => 8, 'saves' => 1 ],
                'insight' => 'Rennes sorprendió al PSG en casa con marcador de 3 goles a 1'
            ],
            [
                'league_id' => $ligue1->id,
                'home_team_id' => $psg->id,
                'away_team_id' => $marseille->id,
                'match_date' => Carbon::parse('2026-02-08 14:45:00'),
                'home_goals' => 5,
                'away_goals' => 0,
                'round' => 'Matchday',
                'scorers' => [
                    ['name' => 'Ousmane Dembélé', 'minute' => 12, 'team' => 'home'],
                    ['name' => 'Ousmane Dembélé', 'minute' => 37, 'team' => 'home'],
                    ['name' => 'Facundo Medina', 'minute' => 64, 'team' => 'home', 'is_own_goal' => true],
                    ['name' => 'Khvicha Kvaratskhelia', 'minute' => 66, 'team' => 'home'],
                    ['name' => 'Lee Kang-in', 'minute' => 74, 'team' => 'home'],
                ],
                'attendance' => 47926,
                'venue_name' => 'Parc des Princes',
                'referee_name' => 'Willy Delajod',
                'home_stats' => [ 'xg' => 3.1, 'shots_on_target' => 7, 'shots_total' => 22, 'possession' => 58.2, 'fouls' => 11, 'yellow_cards' => 2, 'red_cards' => 0, 'corners' => 5, 'saves' => 3 ],
                'away_stats' => [ 'xg' => 0.8, 'shots_on_target' => 3, 'shots_total' => 9, 'possession' => 41.8, 'fouls' => 18, 'yellow_cards' => 2, 'red_cards' => 0, 'corners' => 2, 'saves' => 3 ],
                'insight' => 'PSG aplastó al Marsella y se adueñó del clásico'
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
                    'referee_name' => $data['referee_name'] ?? 'Not Specified',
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
