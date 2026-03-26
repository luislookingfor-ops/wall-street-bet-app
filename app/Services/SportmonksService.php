<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class SportmonksService
{
    protected string $baseUrl;
    protected string $apiToken;

    public function __construct()
    {
        $this->baseUrl = config('services.sportmonks.base_url', 'https://api.sportmonks.com/v3/football');
        $this->apiToken = config('services.sportmonks.token', '');
    }

    protected function request(string $endpoint, array $params = []): array
    {
        $response = Http::withHeaders([
            'Authorization' => $this->apiToken,
        ])->get("{$this->baseUrl}/{$endpoint}", $params);

        if ($response->failed()) {
            throw new \Exception("Sportmonks API request failed: {$response->status()} - {$response->body()}");
        }

        return $response->json('data', []);
    }

    /**
     * Get fixture by ID with includes
     */
    public function getFixtureById(int $fixtureId, string $include = 'participants;league;venue;state;scores;events.type;events.period;events.player;predictions.type'): array
    {
        return $this->request("fixtures/{$fixtureId}", [
            'include' => $include,
        ]);
    }

    /**
     * Get upcoming matches for a team
     */
    public function getUpcomingByTeam(int $teamId, string $include = 'upcoming.participants;upcoming.league'): array
    {
        return $this->request("teams/{$teamId}", [
            'include' => $include,
        ]);
    }

    /**
     * Get schedules for a team
     */
    public function getSchedulesByTeam(int $teamId): array
    {
        return $this->request("schedules/teams/{$teamId}");
    }

    /**
     * Get all leagues
     */
    public function getLeagues(): array
    {
        return $this->request("leagues");
    }
}
