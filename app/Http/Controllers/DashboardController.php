<?php

namespace App\Http\Controllers;

use App\Models\FootballMatch;
use App\Models\League;
use App\Models\Prediction;
use App\Models\Team;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        // Top teams by xG
        $topTeams = Team::select('teams.*')
            ->join('match_statistics', 'teams.id', '=', 'match_statistics.team_id')
            ->groupBy('teams.id')
            ->selectRaw('AVG(match_statistics.xg) as avg_xg')
            ->selectRaw('AVG(match_statistics.possession) as avg_possession')
            ->selectRaw('AVG(match_statistics.corners) as avg_corners')
            ->selectRaw('SUM(match_statistics.shots_on_target) as total_shots_on_target')
            ->selectRaw('SUM(match_statistics.shots_total) as total_shots')
            ->orderByDesc('avg_xg')
            ->limit(10)
            ->get();

        // Recent matches with predictions
        $recentMatches = FootballMatch::with(['homeTeam', 'awayTeam', 'league', 'prediction', 'statistics'])
            ->finished()
            ->orderByDesc('match_date')
            ->limit(10)
            ->get();

        // Upcoming matches
        $upcomingMatches = FootballMatch::with(['homeTeam', 'awayTeam', 'league', 'prediction'])
            ->scheduled()
            ->orderBy('match_date')
            ->limit(5)
            ->get();

        // Model accuracy stats
        $totalPredictions = Prediction::whereNotNull('was_correct')->count();
        $correctPredictions = Prediction::where('was_correct', true)->count();
        $accuracy = $totalPredictions > 0 ? round(($correctPredictions / $totalPredictions) * 100, 1) : 0;

        // Leagues
        $leagues = League::orderBy('name')->get();

        // xG efficiency data for charts
        $xgData = DB::table('match_statistics')
            ->join('teams', 'match_statistics.team_id', '=', 'teams.id')
            ->join('matches', 'match_statistics.match_id', '=', 'matches.id')
            ->where('matches.status', 'finished')
            ->groupBy('teams.id', 'teams.name', 'teams.short_name', 'teams.logo_url')
            ->select(
                'teams.id',
                'teams.name',
                'teams.short_name',
                'teams.logo_url',
                DB::raw('ROUND(AVG(match_statistics.xg), 2) as avg_xg'),
                DB::raw('ROUND(AVG(match_statistics.shots_on_target), 1) as avg_shots_on_target'),
                DB::raw('ROUND(AVG(match_statistics.possession), 1) as avg_possession'),
                DB::raw('ROUND(AVG(match_statistics.corners), 1) as avg_corners'),
                DB::raw('COUNT(match_statistics.id) as matches_played')
            )
            ->having('matches_played', '>=', 1)
            ->orderByDesc('avg_xg')
            ->limit(12)
            ->get();

        return Inertia::render('Dashboard/Index', [
            'topTeams' => $topTeams,
            'recentMatches' => $recentMatches,
            'upcomingMatches' => $upcomingMatches,
            'accuracy' => $accuracy,
            'totalPredictions' => $totalPredictions,
            'correctPredictions' => $correctPredictions,
            'leagues' => $leagues,
            'xgData' => $xgData,
        ]);
    }
}
