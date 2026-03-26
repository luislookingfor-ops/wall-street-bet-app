<?php

namespace App\Http\Controllers;

use App\Models\FootballMatch;
use App\Models\League;
use App\Models\Team;
use App\Models\MatchStatistic;
use App\Models\Prediction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class MatchController extends Controller
{
    public function index(Request $request)
    {
        // ... (existing index code)
        $query = FootballMatch::with(['homeTeam', 'awayTeam', 'league', 'prediction', 'statistics']);

        if ($request->filled('league_id')) {
            $query->where('league_id', $request->league_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('condition') && $request->filled('team_id')) {
            if ($request->condition === 'home') {
                $query->where('home_team_id', $request->team_id);
            } else {
                $query->where('away_team_id', $request->team_id);
            }
        }

        $matches = $query->orderByDesc('match_date')->paginate(20);
        $leagues = League::orderBy('name')->get();

        return Inertia::render('Matches/Index', [
            'matches' => $matches,
            'leagues' => $leagues,
            'filters' => $request->only(['league_id', 'status', 'condition', 'team_id']),
        ]);
    }

    public function create()
    {
        return Inertia::render('Matches/Create', [
            'leagues' => League::orderBy('name')->get(),
            'teams' => Team::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, \App\Services\PredictionService $predictionService)
    {
        $validated = $request->validate([
            'league_name' => 'required|string',
            'home_team_name' => 'required|string',
            'away_team_name' => 'required|string',
            'match_date' => 'required|date',
            'status' => 'required|in:scheduled,finished',
            'home_goals' => 'nullable|integer',
            'away_goals' => 'nullable|integer',
            'venue_name' => 'nullable|string',
            'scorers' => 'nullable|array',
            // Stats
            'stats.home.possession' => 'nullable|numeric',
            'stats.home.shots_total' => 'nullable|integer',
            'stats.home.shots_on_target' => 'nullable|integer',
            'stats.home.corners' => 'nullable|integer',
            'stats.home.yellow_cards' => 'nullable|integer',
            'stats.away.possession' => 'nullable|numeric',
            'stats.away.shots_total' => 'nullable|integer',
            'stats.away.shots_on_target' => 'nullable|integer',
            'stats.away.corners' => 'nullable|integer',
            'stats.away.yellow_cards' => 'nullable|integer',
        ]);

        $matchResponse = DB::transaction(function () use ($validated, $predictionService) {
            // Dynamic League Creation
            $league = League::firstOrCreate(
                ['name' => $validated['league_name']],
                ['country' => 'Not Specified', 'season' => date('Y')]
            );

            // Dynamic Team Creation
            $homeTeam = Team::firstOrCreate(
                ['name' => $validated['home_team_name']],
                ['country' => 'Not Specified']
            );

            $awayTeam = Team::firstOrCreate(
                ['name' => $validated['away_team_name']],
                ['country' => 'Not Specified']
            );

            // Try to find an existing scheduled match for the same teams and date
            // We search for matches within the same 24h period to handle minor date discrepancies
            $existingMatch = FootballMatch::where('home_team_id', $homeTeam->id)
                ->where('away_team_id', $awayTeam->id)
                ->where('status', 'scheduled')
                ->whereDate('match_date', date('Y-m-d', strtotime($validated['match_date'])))
                ->first();

            $matchData = [
                'league_id' => $league->id,
                'home_team_id' => $homeTeam->id,
                'away_team_id' => $awayTeam->id,
                'match_date' => $validated['match_date'],
                'status' => $validated['status'],
                'venue_name' => $validated['venue_name'] ?? null,
            ];

            if ($validated['status'] === 'finished') {
                $matchData['home_goals'] = $validated['home_goals'] ?? 0;
                $matchData['away_goals'] = $validated['away_goals'] ?? 0;
                $matchData['scorers'] = isset($validated['scorers']) ? $validated['scorers'] : null;
            }

            if ($existingMatch) {
                $existingMatch->update($matchData);
                $match = $existingMatch;
            } else {
                $match = FootballMatch::create($matchData);
            }

            if ($validated['status'] === 'finished' && isset($validated['stats'])) {
                // Remove existing stats if any (in case of update)
                $match->statistics()->delete();

                MatchStatistic::create(array_merge($validated['stats']['home'] ?? [], [
                    'match_id' => $match->id,
                    'team_id' => $homeTeam->id,
                ]));
                MatchStatistic::create(array_merge($validated['stats']['away'] ?? [], [
                    'match_id' => $match->id,
                    'team_id' => $awayTeam->id,
                ]));

                // Trigger Evaluation for the prediction
                $predictionService->evaluatePredictions();
            }

            // Trigger Prediction for Scheduled Matches (only if it's a new or updated scheduled)
            if ($validated['status'] === 'scheduled') {
                $predictionService->predictMatch($match);
            }
            
            return $match;
        });

        return redirect()->route('matches.show', $matchResponse->id)->with('success', 'Partido registrado correctamente.');
    }

    public function show(FootballMatch $match)
    {
        $match->load([
            'homeTeam', 'awayTeam', 'league',
            'statistics.team', 'context', 'prediction'
        ]);

        return Inertia::render('Matches/Show', [
            'match' => $match,
        ]);
    }

    public function destroy(FootballMatch $match)
    {
        DB::transaction(function () use ($match) {
            $leagueId = $match->league_id;
            $homeTeamId = $match->home_team_id;
            $awayTeamId = $match->away_team_id;

            // Delete the match (cascading deletes for stats/predictions should be handled if migration set up correctly, 
            // but we'll be safe)
            $match->statistics()->delete();
            $match->prediction()->delete();
            $match->delete();

            // Cleanup orphaned entities
            // Check League
            if (FootballMatch::where('league_id', $leagueId)->count() === 0) {
                League::find($leagueId)?->delete();
            }

            // Check Home Team
            if (FootballMatch::where('home_team_id', $homeTeamId)->orWhere('away_team_id', $homeTeamId)->count() === 0) {
                Team::find($homeTeamId)?->delete();
            }

            // Check Away Team (only if different)
            if ($awayTeamId !== $homeTeamId) {
                if (FootballMatch::where('home_team_id', $awayTeamId)->orWhere('away_team_id', $awayTeamId)->count() === 0) {
                    Team::find($awayTeamId)?->delete();
                }
            }
        });

        return redirect()->back()->with('success', 'Partido y entidades huérfanas eliminadas correctamente.');
    }
}
