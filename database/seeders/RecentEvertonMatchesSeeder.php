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

class RecentEvertonMatchesSeeder extends Seeder
{
    public function run(): void
    {
        $premierLeague = League::where('name', 'Premier League')->first() ?? League::create([
            'name' => 'Premier League',
            'country' => 'England',
            'type' => 'league',
            'season' => 2025
        ]);

        $everton = Team::firstOrCreate(
            ['name' => 'Everton'],
            ['short_name' => 'EVE', 'country' => 'England', 'venue_name' => 'Goodison Park']
        );

        $burnley = Team::where('name', 'Burnley')->first() ?? Team::create([
            'name' => 'Burnley', 'short_name' => 'BRN', 'country' => 'England', 'venue_name' => 'Turf Moor'
        ]);

        $newcastle = Team::where('name', 'Newcastle United')->first() ?? Team::create([
            'name' => 'Newcastle United', 'short_name' => 'NEW', 'country' => 'England', 'venue_name' => 'St. James\' Park'
        ]);

        $manUtd = Team::where('name', 'Manchester United')->first() ?? Team::create([
            'name' => 'Manchester United', 'short_name' => 'MUN', 'country' => 'England', 'venue_name' => 'Old Trafford'
        ]);

        $bournemouth = Team::firstOrCreate(
            ['name' => 'AFC Bournemouth'],
            ['short_name' => 'BOU', 'country' => 'England', 'venue_name' => 'Vitality Stadium']
        );

        $fulham = Team::firstOrCreate(
            ['name' => 'Fulham'],
            ['short_name' => 'FUL', 'country' => 'England', 'venue_name' => 'Craven Cottage']
        );

        $matchesData = [
            [
                'league_id' => $premierLeague->id,
                'home_team_id' => $everton->id,
                'away_team_id' => $burnley->id,
                'match_date' => Carbon::parse('2026-03-03 14:30:00'),
                'home_goals' => 2,
                'away_goals' => 0,
                'round' => 'Matchday',
                'scorers' => [
                    ['name' => 'James Tarkowski', 'minute' => 32, 'team' => 'home'],
                    ['name' => 'Kiernan Dewsbury-Hall', 'minute' => 60, 'team' => 'home'],
                ],
                'attendance' => 51959,
                'venue_name' => 'Hill Dickinson Stadium',
                'home_stats' => [ 'xg' => 1.4, 'shots_on_target' => 5, 'shots_total' => 14, 'possession' => 55.4, 'fouls' => 10, 'yellow_cards' => 0, 'red_cards' => 0, 'corners' => 6, 'saves' => 2 ],
                'away_stats' => [ 'xg' => 0.5, 'shots_on_target' => 2, 'shots_total' => 5, 'possession' => 44.6, 'fouls' => 12, 'yellow_cards' => 1, 'red_cards' => 0, 'corners' => 3, 'saves' => 3 ],
                'insight' => 'Gran victoria del Everton ante Burnley por 2-0'
            ],
            [
                'league_id' => $premierLeague->id,
                'home_team_id' => $newcastle->id,
                'away_team_id' => $everton->id,
                'match_date' => Carbon::parse('2026-02-28 10:00:00'),
                'home_goals' => 2,
                'away_goals' => 3,
                'round' => 'Matchday',
                'scorers' => [
                    ['name' => 'Jacob Ramsey', 'minute' => 32, 'team' => 'home'],
                    ['name' => 'Jacob Murphy', 'minute' => 82, 'team' => 'home'],
                    ['name' => 'Jarrad Branthwaite', 'minute' => 19, 'team' => 'away'],
                    ['name' => 'Beto', 'minute' => 34, 'team' => 'away'],
                    ['name' => 'Thierno Barry', 'minute' => 83, 'team' => 'away'],
                ],
                'attendance' => 52514,
                'venue_name' => 'St. James\' Park',
                'referee_name' => 'Stuart Attwell',
                'home_stats' => [ 'xg' => 1.6, 'shots_on_target' => 7, 'shots_total' => 17, 'possession' => 66.1, 'fouls' => 15, 'yellow_cards' => 2, 'red_cards' => 0, 'corners' => 7, 'saves' => 2 ],
                'away_stats' => [ 'xg' => 1.8, 'shots_on_target' => 5, 'shots_total' => 9, 'possession' => 33.9, 'fouls' => 7, 'yellow_cards' => 3, 'red_cards' => 0, 'corners' => 2, 'saves' => 4 ],
                'insight' => 'Everton se impuso ante el Newcastle en un partidazo por la Premier League'
            ],
            [
                'league_id' => $premierLeague->id,
                'home_team_id' => $everton->id,
                'away_team_id' => $manUtd->id,
                'match_date' => Carbon::parse('2026-02-23 15:00:00'),
                'home_goals' => 0,
                'away_goals' => 1,
                'round' => 'Matchday',
                'scorers' => [
                    ['name' => 'Benjamin Sesko', 'minute' => 71, 'team' => 'away'],
                ],
                'attendance' => 52326,
                'venue_name' => 'Hill Dickinson Stadium',
                'referee_name' => 'Darren England',
                'home_stats' => [ 'xg' => 1.1, 'shots_on_target' => 4, 'shots_total' => 12, 'possession' => 47.8, 'fouls' => 12, 'yellow_cards' => 2, 'red_cards' => 0, 'corners' => 10, 'saves' => 1 ],
                'away_stats' => [ 'xg' => 0.9, 'shots_on_target' => 3, 'shots_total' => 11, 'possession' => 52.2, 'fouls' => 7, 'yellow_cards' => 3, 'red_cards' => 0, 'corners' => 1, 'saves' => 4 ],
                'insight' => 'Manchester United ganó por la mínima en la casa de Everton'
            ],
            [
                'league_id' => $premierLeague->id,
                'home_team_id' => $everton->id,
                'away_team_id' => $bournemouth->id,
                'match_date' => Carbon::parse('2026-02-10 14:30:00'),
                'home_goals' => 1,
                'away_goals' => 2,
                'round' => 'Matchday',
                'scorers' => [
                    ['name' => 'Iliman Ndiaye', 'minute' => 42, 'team' => 'home', 'is_penalty' => true],
                    ['name' => 'Jake O\'Brien', 'minute' => 69, 'team' => 'home', 'is_red_card' => true],
                    ['name' => 'Rayan', 'minute' => 61, 'team' => 'away'],
                    ['name' => 'Amine Adli', 'minute' => 64, 'team' => 'away'],
                ],
                'attendance' => 50196,
                'venue_name' => 'Hill Dickinson Stadium',
                'referee_name' => 'Andy Madley',
                'home_stats' => [ 'xg' => 1.3, 'shots_on_target' => 6, 'shots_total' => 16, 'possession' => 52.7, 'fouls' => 14, 'yellow_cards' => 1, 'red_cards' => 1, 'corners' => 7, 'saves' => 2 ],
                'away_stats' => [ 'xg' => 1.1, 'shots_on_target' => 4, 'shots_total' => 11, 'possession' => 47.3, 'fouls' => 15, 'yellow_cards' => 3, 'red_cards' => 0, 'corners' => 2, 'saves' => 5 ],
                'insight' => 'Bournemouth lo dio vuelta y sumó tres puntos contra Everton'
            ],
            [
                'league_id' => $premierLeague->id,
                'home_team_id' => $fulham->id,
                'away_team_id' => $everton->id,
                'match_date' => Carbon::parse('2026-02-07 10:00:00'),
                'home_goals' => 1,
                'away_goals' => 2,
                'round' => 'Matchday',
                'scorers' => [
                    ['name' => 'Vitaliy Mykolenko', 'minute' => 18, 'team' => 'home', 'is_own_goal' => true],
                    ['name' => 'Kiernan Dewsbury-Hall', 'minute' => 75, 'team' => 'away'],
                    ['name' => 'Bernd Leno', 'minute' => 83, 'team' => 'away', 'is_own_goal' => true],
                ],
                'attendance' => 27155,
                'venue_name' => 'Craven Cottage',
                'home_stats' => [ 'xg' => 0.8, 'shots_on_target' => 3, 'shots_total' => 13, 'possession' => 55.4, 'fouls' => 11, 'yellow_cards' => 1, 'red_cards' => 0, 'corners' => 6, 'saves' => 2 ],
                'away_stats' => [ 'xg' => 1.2, 'shots_on_target' => 3, 'shots_total' => 16, 'possession' => 44.6, 'fouls' => 12, 'yellow_cards' => 5, 'red_cards' => 0, 'corners' => 6, 'saves' => 3 ],
                'insight' => 'Everton remontó un partidazo ante el Fulham y terminó ganando 2-1'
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
