<?php

namespace App\Http\Controllers;

use App\Models\FootballMatch;
use App\Models\League;
use App\Models\Prediction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class PredictionController extends Controller
{
    public function index(Request $request)
    {
        $query = Prediction::with(['match.homeTeam', 'match.awayTeam', 'match.league'])
            ->orderByDesc('predicted_at');

        if ($request->filled('league_id')) {
            $query->whereHas('match', function ($q) use ($request) {
                $q->where('league_id', $request->league_id);
            });
        }

        $predictions = $query->paginate(20);
        $leagues = League::orderBy('name')->get();

        return Inertia::render('Predictions/Index', [
            'predictions' => $predictions,
            'leagues' => $leagues,
            'filters' => $request->only(['league_id']),
        ]);
    }

    public function compare(Request $request)
    {
        $query = Prediction::with(['match.homeTeam', 'match.awayTeam', 'match.league', 'match.statistics'])
            ->latest('predicted_at');

        if ($request->filled('league_id')) {
            $query->whereHas('match', function ($q) use ($request) {
                $q->where('league_id', $request->league_id);
            });
        }

        if ($request->boolean('only_selected', true)) {
            $query->where('is_selected', true);
        }

        $predictions = $query->orderByDesc('predicted_at')->paginate(20);

        // Accuracy by league
        $accuracyByLeague = DB::table('predictions')
            ->join('matches', 'predictions.match_id', '=', 'matches.id')
            ->join('leagues', 'matches.league_id', '=', 'leagues.id')
            ->whereNotNull('predictions.accuracy_res')
            ->groupBy('leagues.id', 'leagues.name')
            ->select(
                'leagues.id',
                'leagues.name',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN predictions.was_correct = 1 THEN 1 ELSE 0 END) as correct'),
                DB::raw('ROUND(AVG(predictions.accuracy_res), 1) as accuracy'),
                DB::raw('ROUND(AVG(predictions.accuracy_goals), 1) as acc_goals'),
                DB::raw('ROUND(AVG(predictions.accuracy_possession), 1) as acc_poss'),
                DB::raw('ROUND(AVG(predictions.accuracy_shots), 1) as acc_shots'),
                DB::raw('ROUND(AVG(predictions.accuracy_corners), 1) as acc_corners'),
                DB::raw('ROUND(AVG(predictions.accuracy_cards), 1) as acc_cards')
            )
            ->get();

        // Global Metric Averages
        $globalMetrics = DB::table('predictions')
            ->whereNotNull('accuracy_res')
            ->select([
                DB::raw('ROUND(AVG(accuracy_res), 1) as res'),
                DB::raw('ROUND(AVG(accuracy_goals), 1) as goals'),
                DB::raw('ROUND(AVG(accuracy_possession), 1) as possession'),
                DB::raw('ROUND(AVG(accuracy_shots), 1) as shots'),
                DB::raw('ROUND(AVG(accuracy_corners), 1) as corners'),
                DB::raw('ROUND(AVG(accuracy_cards), 1) as cards'),
            ])
            ->first();

        $leagues = League::orderBy('name')->get();

        return Inertia::render('Predictions/Compare', [
            'predictions' => $predictions,
            'accuracyByLeague' => $accuracyByLeague,
            'globalMetrics' => $globalMetrics,
            'leagues' => $leagues,
            'filters' => $request->only(['league_id', 'only_selected']),
        ]);
    }

    public function toggleSelection(Prediction $prediction)
    {
        $prediction->update(['is_selected' => !$prediction->is_selected]);
        return redirect()->back()->with('success', 'Visibilidad actualizada.');
    }
}
