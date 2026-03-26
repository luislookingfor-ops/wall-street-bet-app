<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\FootballMatch;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::select('teams.*')
            ->leftJoin('match_statistics', 'teams.id', '=', 'match_statistics.team_id')
            ->leftJoin('matches', 'match_statistics.match_id', '=', 'matches.id')
            ->groupBy('teams.id')
            ->selectRaw('ROUND(AVG(match_statistics.xg), 2) as avg_xg')
            ->selectRaw('ROUND(AVG(match_statistics.possession), 1) as avg_possession')
            ->selectRaw('ROUND(AVG(match_statistics.corners), 1) as avg_corners')
            ->selectRaw('ROUND(AVG(match_statistics.shots_total), 1) as avg_shots_total')
            ->selectRaw('ROUND(AVG(CASE WHEN matches.home_team_id = teams.id THEN matches.home_goals ELSE matches.away_goals END), 2) as avg_goals')
            ->selectRaw('ROUND(AVG(match_statistics.yellow_cards + IFNULL(match_statistics.red_cards, 0)), 1) as avg_cards')
            ->selectRaw('COUNT(DISTINCT match_statistics.match_id) as matches_played')
            ->orderByDesc('avg_xg')
            ->paginate(500);

        return Inertia::render('Teams/Index', [
            'teams' => $teams,
        ]);
    }

    public function show(Team $team)
    {
        // Get team performance over time (last 20 matches)
        $matchStats = DB::table('match_statistics')
            ->join('matches', 'match_statistics.match_id', '=', 'matches.id')
            ->join('leagues', 'matches.league_id', '=', 'leagues.id')
            ->where('match_statistics.team_id', $team->id)
            ->where('matches.status', 'finished')
            ->orderByDesc('matches.match_date')
            ->limit(20)
            ->select(
                'matches.id as match_id',
                'matches.match_date',
                'match_statistics.xg',
                'match_statistics.shots_on_target',
                'match_statistics.possession',
                'match_statistics.corners',
                'matches.home_goals',
                'matches.away_goals',
                'matches.home_team_id',
                'leagues.name as league_name'
            )
            ->get()
            ->map(function ($stat) use ($team) {
                $isHome = $stat->home_team_id == $team->id;
                $stat->goals_scored = $isHome ? $stat->home_goals : $stat->away_goals;
                $stat->goals_conceded = $isHome ? $stat->away_goals : $stat->home_goals;
                $stat->is_home = $isHome;
                return $stat;
            });

        // Home vs Away split
        $homeStats = DB::table('match_statistics')
            ->join('matches', 'match_statistics.match_id', '=', 'matches.id')
            ->where('match_statistics.team_id', $team->id)
            ->where('matches.home_team_id', $team->id)
            ->where('matches.status', 'finished')
            ->select(
                DB::raw('ROUND(AVG(match_statistics.xg), 2) as avg_xg'),
                DB::raw('ROUND(AVG(match_statistics.possession), 1) as avg_possession'),
                DB::raw('COUNT(*) as total_matches')
            )
            ->first();

        $awayStats = DB::table('match_statistics')
            ->join('matches', 'match_statistics.match_id', '=', 'matches.id')
            ->where('match_statistics.team_id', $team->id)
            ->where('matches.away_team_id', $team->id)
            ->where('matches.status', 'finished')
            ->select(
                DB::raw('ROUND(AVG(match_statistics.xg), 2) as avg_xg'),
                DB::raw('ROUND(AVG(match_statistics.possession), 1) as avg_possession'),
                DB::raw('COUNT(*) as total_matches')
            )
            ->first();

        return Inertia::render('Teams/Show', [
            'team' => $team,
            'matchStats' => $matchStats,
            'homeStats' => $homeStats,
            'awayStats' => $awayStats,
        ]);
    }
}
