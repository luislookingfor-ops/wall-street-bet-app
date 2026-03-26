<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ApiFootballService
{
    protected string $baseUrl;
    protected string $apiKey;

    public function __construct()
    {
        $this->baseUrl = 'https://' . config('services.api_football.host', 'v3.football.api-sports.io');
        $this->apiKey = config('services.api_football.key', '');
    }

    protected function request(string $endpoint, array $params = []): array
    {
        $response = Http::withHeaders([
            'x-apisports-key' => $this->apiKey,
        ])->get("{$this->baseUrl}/{$endpoint}", $params);

        if ($response->failed()) {
            throw new \Exception("API Football request failed: {$response->status()}");
        }

        return $response->json('response', []);
    }

    /**
     * Get fixtures by date and league
     */
    public function getFixtures(string $date, ?int $leagueId = null, ?int $season = null): array
    {
        $params = ['date' => $date];
        if ($leagueId) $params['league'] = $leagueId;
        if ($season) $params['season'] = $season;

        return $this->request('fixtures', $params);
    }

    /**
     * Get fixture statistics
     */
    public function getFixtureStatistics(int $fixtureId): array
    {
        return $this->request('fixtures/statistics', ['fixture' => $fixtureId]);
    }

    /**
     * Get teams by league
     */
    public function getTeams(int $leagueId, int $season): array
    {
        return $this->request('teams', [
            'league' => $leagueId,
            'season' => $season,
        ]);
    }

    /**
     * Get leagues
     */
    public function getLeagues(?string $country = null): array
    {
        $params = [];
        if ($country) $params['country'] = $country;

        return $this->request('leagues', $params);
    }

    /**
     * Get fixture events (goals, cards, substitutions)
     */
    public function getFixtureEvents(int $fixtureId): array
    {
        return $this->request('fixtures/events', ['fixture' => $fixtureId]);
    }
}
