<?php

namespace App\Console\Commands;

use App\Models\FootballMatch;
use App\Models\League;
use App\Models\MatchContext;
use App\Models\MatchStatistic;
use App\Models\Team;
use App\Services\ApiFootballService;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class FetchMatchesCommand extends Command
{
    protected $signature = 'football:fetch-matches {--date= : Date in Y-m-d format} {--league= : API Football league ID}';
    protected $description = 'Fetch match data from API-Football and store it';

    public function handle(ApiFootballService $apiService): int
    {
        $date = $this->option('date') ?? Carbon::today()->format('Y-m-d');
        $leagueId = $this->option('league');

        $apiKey = config('services.api_football.key');
        if (empty($apiKey)) {
            $this->warn('API_FOOTBALL_KEY not configured. Using sample data mode.');
            $this->info('Run php artisan db:seed to populate with sample data instead.');
            return 0;
        }

        try {
            $this->info("Fetching fixtures for {$date}...");
            $fixtures = $apiService->getFixtures($date, $leagueId);

            foreach ($fixtures as $fixture) {
                $this->processFixture($fixture, $apiService);
            }

            $this->info("Processed " . count($fixtures) . " fixtures.");
        } catch (\Exception $e) {
            $this->error("Error: " . $e->getMessage());
            return 1;
        }

        return 0;
    }

    protected function processFixture(array $fixture, ApiFootballService $apiService): void
    {
        $fixtureData = $fixture['fixture'] ?? [];
        $leagueData = $fixture['league'] ?? [];
        $teamsData = $fixture['teams'] ?? [];
        $goalsData = $fixture['goals'] ?? [];

        // Upsert league
        $league = League::updateOrCreate(
            ['api_football_id' => $leagueData['id']],
            [
                'name' => $leagueData['name'],
                'country' => $leagueData['country'] ?? 'Unknown',
                'logo_url' => $leagueData['logo'] ?? null,
                'season' => $leagueData['season'] ?? date('Y'),
            ]
        );

        // Upsert teams
        $homeTeam = Team::updateOrCreate(
            ['api_football_id' => $teamsData['home']['id']],
            [
                'name' => $teamsData['home']['name'],
                'logo_url' => $teamsData['home']['logo'] ?? null,
                'country' => $leagueData['country'] ?? 'Unknown',
            ]
        );

        $awayTeam = Team::updateOrCreate(
            ['api_football_id' => $teamsData['away']['id']],
            [
                'name' => $teamsData['away']['name'],
                'logo_url' => $teamsData['away']['logo'] ?? null,
                'country' => $leagueData['country'] ?? 'Unknown',
            ]
        );

        // Map status
        $statusMap = [
            'NS' => 'scheduled', 'TBD' => 'scheduled',
            '1H' => 'live', '2H' => 'live', 'HT' => 'live', 'ET' => 'live',
            'FT' => 'finished', 'AET' => 'finished', 'PEN' => 'finished',
            'PST' => 'postponed', 'CANC' => 'cancelled',
        ];
        $status = $statusMap[$fixtureData['status']['short'] ?? 'NS'] ?? 'scheduled';

        // Upsert match
        $match = FootballMatch::updateOrCreate(
            ['api_football_id' => $fixtureData['id']],
            [
                'league_id' => $league->id,
                'home_team_id' => $homeTeam->id,
                'away_team_id' => $awayTeam->id,
                'match_date' => Carbon::parse($fixtureData['date']),
                'status' => $status,
                'home_goals' => $goalsData['home'] ?? null,
                'away_goals' => $goalsData['away'] ?? null,
                'round' => $leagueData['round'] ?? null,
            ]
        );

        // Fetch and store statistics for finished matches
        if ($status === 'finished') {
            try {
                $stats = $apiService->getFixtureStatistics($fixtureData['id']);
                foreach ($stats as $teamStats) {
                    $teamApiId = $teamStats['team']['id'];
                    $team = Team::where('api_football_id', $teamApiId)->first();
                    if (!$team) continue;

                    $statsData = collect($teamStats['statistics'] ?? []);
                    $getStat = fn($type) => $statsData->firstWhere('type', $type)['value'] ?? 0;

                    MatchStatistic::updateOrCreate(
                        ['match_id' => $match->id, 'team_id' => $team->id],
                        [
                            'xg' => $getStat('expected_goals'),
                            'shots_total' => (int) $getStat('Total Shots'),
                            'shots_on_target' => (int) $getStat('Shots on Goal'),
                            'possession' => (float) str_replace('%', '', $getStat('Ball Possession')),
                            'corners' => (int) $getStat('Corner Kicks'),
                            'fouls' => (int) $getStat('Fouls'),
                            'yellow_cards' => (int) $getStat('Yellow Cards'),
                            'red_cards' => (int) $getStat('Red Cards'),
                            'passes_total' => (int) $getStat('Total passes'),
                            'passes_accuracy' => (float) str_replace('%', '', $getStat('Passes %')),
                        ]
                    );
                }
            } catch (\Exception $e) {
                // Statistics may not be available yet
            }
        }
    }
}
