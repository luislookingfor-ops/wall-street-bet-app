<?php

namespace App\Console\Commands;

use App\Models\FootballMatch;
use App\Models\League;
use App\Models\Team;
use App\Models\MatchStatistic;
use App\Services\SportmonksService;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class FetchSportmonksMatchesCommand extends Command
{
    protected $signature = 'football:fetch-sportmonks {--team= : Sportmonks team ID} {--fixture= : Sportmonks fixture ID}';
    protected $description = 'Fetch match data from Sportmonks API and store it';

    public function handle(SportmonksService $apiService): int
    {
        $teamId = $this->option('team');
        $fixtureId = $this->option('fixture');

        if (!$teamId && !$fixtureId) {
            $this->error('Please provide a --team or --fixture ID.');
            return 1;
        }

        $apiToken = config('services.sportmonks.token');
        if (empty($apiToken)) {
            $this->warn('SPORTMONKS_API_TOKEN not configured.');
            return 1;
        }

        try {
            if ($fixtureId) {
                $this->info("Fetching fixture {$fixtureId}...");
                $fixture = $apiService->getFixtureById((int)$fixtureId);
                if ($fixture) {
                    $this->processFixture($fixture);
                }
            } elseif ($teamId) {
                $this->info("Fetching upcoming matches for team {$teamId}...");
                $team = $apiService->getUpcomingByTeam((int)$teamId);
                $upcoming = $team['upcoming'] ?? [];
                foreach ($upcoming as $fixture) {
                    $this->processFixture($fixture);
                }
            }

            $this->info("Done.");
        } catch (\Exception $e) {
            $this->error("Error: " . $e->getMessage());
            return 1;
        }

        return 0;
    }

    protected function processFixture(array $fixture): void
    {
        $leagueData = $fixture['league'] ?? [];
        $participants = $fixture['participants'] ?? [];
        $scores = $fixture['scores'] ?? [];
        $state = $fixture['state'] ?? [];

        if (empty($leagueData) || empty($participants)) {
            $this->warn("Skipping fixture {$fixture['id']} due to missing data.");
            return;
        }

        // Upsert league
        $league = League::updateOrCreate(
            ['sportmonks_id' => $leagueData['id']],
            [
                'name' => $leagueData['name'],
                'country' => $leagueData['country'] ?? 'Unknown',
                'logo_url' => $leagueData['image_path'] ?? null,
                'type' => $leagueData['type'] ?? 'league',
                'season' => date('Y'), // Sportmonks has separate seasons API, using current year for now
            ]
        );

        // Find teams
        $homeParticipant = collect($participants)->firstWhere('meta.location', 'home') ?? $participants[0];
        $awayParticipant = collect($participants)->firstWhere('meta.location', 'away') ?? $participants[1];

        $homeTeam = Team::updateOrCreate(
            ['sportmonks_id' => $homeParticipant['id']],
            [
                'name' => $homeParticipant['name'],
                'logo_url' => $homeParticipant['image_path'] ?? null,
                'country' => $leagueData['country'] ?? 'Unknown',
            ]
        );

        $awayTeam = Team::updateOrCreate(
            ['sportmonks_id' => $awayParticipant['id']],
            [
                'name' => $awayParticipant['name'],
                'logo_url' => $awayParticipant['image_path'] ?? null,
                'country' => $leagueData['country'] ?? 'Unknown',
            ]
        );

        // Status mapping
        $statusKey = strtoupper($state['name'] ?? 'NS');
        $statusMap = [
            'FINISHED' => 'finished',
            'NS' => 'scheduled',
            'SCD' => 'scheduled',
            'LIVE' => 'live',
            'INPLAY' => 'live',
            'POSTPONED' => 'postponed',
            'CANCELLED' => 'cancelled',
        ];
        $status = $statusMap[$statusKey] ?? 'scheduled';

        // Extract scores
        $homeGoals = null;
        $awayGoals = null;

        foreach ($scores as $score) {
            if (($score['description'] ?? '') === 'CURRENT') {
                if ($score['participant_id'] == $homeParticipant['id']) {
                    $homeGoals = $score['score']['goals'] ?? 0;
                } elseif ($score['participant_id'] == $awayParticipant['id']) {
                    $awayGoals = $score['score']['goals'] ?? 0;
                }
            }
        }

        // Upsert match
        FootballMatch::updateOrCreate(
            ['sportmonks_id' => $fixture['id']],
            [
                'league_id' => $league->id,
                'home_team_id' => $homeTeam->id,
                'away_team_id' => $awayTeam->id,
                'match_date' => Carbon::parse($fixture['starting_at']),
                'status' => $status,
                'home_goals' => $homeGoals,
                'away_goals' => $awayGoals,
                'round' => $fixture['round_name'] ?? null,
            ]
        );

        $this->info("Processed fixture: {$homeTeam->name} vs {$awayTeam->name}");
    }
}
