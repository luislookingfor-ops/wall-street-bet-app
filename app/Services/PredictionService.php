<?php

namespace App\Services;

use App\Models\FootballMatch;
use App\Models\Prediction;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Process;

class PredictionService
{
    private function getModelBias(): array
    {
        $recentEvaluated = Prediction::whereNotNull('accuracy_res')
            ->orderByDesc('predicted_at')
            ->take(10)
            ->get();

        $defaults = ['goals' => 0, 'possession' => 0, 'shots' => 0, 'corners' => 0, 'cards' => 0];
        if ($recentEvaluated->count() < 3) return $defaults;

        $weightedDiffs = array_fill_keys(array_keys($defaults), 0);
        $weightSum = 0;

        foreach ($recentEvaluated as $index => $p) {
            $match = $p->match;
            if (!$match || $match->status !== 'finished') continue;
            
            // Recency Weight: The $index-th element (most recent) gets highest weight
            $weight = (count($recentEvaluated) - $index);
            
            $actualGoals = ($match->home_goals ?? 0) + ($match->away_goals ?? 0);
            $predTotalGoals = $p->predicted_home_goals + $p->predicted_away_goals;
            $weightedDiffs['goals'] += ($predTotalGoals - $actualGoals) * $weight;

            $homeStats = $match->statistics->where('team_id', $match->home_team_id)->first();
            $awayStats = $match->statistics->where('team_id', $match->away_team_id)->first();
            
            if ($homeStats) {
                $weightedDiffs['possession'] += ($p->predicted_possession_home - ($homeStats->possession ?? 50)) * $weight;
                $weightedDiffs['shots'] += (($p->predicted_shots_total_home + $p->predicted_shots_total_away) - (($homeStats->shots_total ?? 0) + ($awayStats->shots_total ?? 0))) * $weight;
                $weightedDiffs['corners'] += (($p->predicted_corners_home + $p->predicted_corners_away) - (($homeStats->corners ?? 0) + ($awayStats->corners ?? 0))) * $weight;
                $weightedDiffs['cards'] += (($p->predicted_yellow_cards_home + $p->predicted_yellow_cards_away) - (($homeStats->yellow_cards ?? 0) + ($awayStats->yellow_cards ?? 0))) * $weight;
            }
            
            $weightSum += $weight;
        }

        if ($weightSum === 0) return $defaults;

        $results = [];
        foreach ($weightedDiffs as $key => $val) {
            $results[$key] = $val / $weightSum;
        }

        return $results;
    }

    /**
     * Run prediction for a specific match
     */
    public function predictMatch(FootballMatch $match): ?Prediction
    {
        // 1. Calculate Backend Metrics (Averages from last 5 matches)
        $homeStatsFull = $this->calculateTeamMetrics($match->home_team_id);
        $awayStatsFull = $this->calculateTeamMetrics($match->away_team_id);
        
        $bias = $this->getModelBias();

        // 2. Fetch Last H2H Match for Priority Weighting (40% weight if exists)
        $lastH2HMatch = FootballMatch::where(function($q) use ($match) {
            $q->where('home_team_id', $match->home_team_id)->where('away_team_id', $match->away_team_id);
        })->orWhere(function($q) use ($match) {
            $q->where('home_team_id', $match->away_team_id)->where('away_team_id', $match->home_team_id);
        })->where('status', 'finished')->latest('match_date')->first();

        // Weighted Stats
        $finalHome = $homeStatsFull;
        $finalAway = $awayStatsFull;

        if ($lastH2HMatch) {
            $h2hHome = $this->getMatchStatsForTeam($lastH2HMatch, $match->home_team_id);
            $h2hAway = $this->getMatchStatsForTeam($lastH2HMatch, $match->away_team_id);

            foreach ($finalHome as $key => $value) {
                $finalHome[$key] = ($value * 0.6) + ($h2hHome[$key] * 0.4);
            }
            foreach ($finalAway as $key => $value) {
                $finalAway[$key] = ($value * 0.6) + ($h2hAway[$key] * 0.4);
            }
        }

        // Apply Bias Adjustment (Correction Factor) to xG
        $finalHome['xg'] = max(0, $finalHome['xg'] - ($bias['goals'] / 2));
        $finalAway['xg'] = max(0, $finalAway['xg'] - ($bias['goals'] / 2));
        
        // Apply Bias to Possession
        $finalHome['possession'] = max(30, min(70, $finalHome['possession'] - ($bias['possession'] / 2)));
        $finalAway['possession'] = 100 - $finalHome['possession'];

        // Apply Bias to Shots
        $finalHome['shots_total'] = max(1, $finalHome['shots_total'] - ($bias['shots'] / 2));
        $finalAway['shots_total'] = max(1, $finalAway['shots_total'] - ($bias['shots'] / 2));

        // Apply Bias to Corners
        $finalHome['corners'] = max(0, $finalHome['corners'] - ($bias['corners'] / 2));
        $finalAway['corners'] = max(0, $finalAway['corners'] - ($bias['corners'] / 2));

        // Apply Bias to Cards
        $finalHome['yellow_cards'] = max(0, $finalHome['yellow_cards'] - ($bias['cards'] / 2));
        $finalAway['yellow_cards'] = max(0, $finalAway['yellow_cards'] - ($bias['cards'] / 2));

        // 3. Effectiveness Calculations
        $finalHome['shots_on_target'] = round($finalHome['shots_total'] * 0.35);
        $finalAway['shots_on_target'] = round($finalAway['shots_total'] * 0.35);

        $eff = [
            'home' => [
                'goals' => ($finalHome['shots_on_target'] > 0) ? ($finalHome['xg'] / $finalHome['shots_on_target']) * 100 : 0,
                'cards' => ($finalHome['fouls'] > 0) ? (($finalHome['yellow_cards'] + $finalHome['red_cards']) / $finalHome['fouls']) * 100 : 0,
                'corners' => ($finalHome['shots_total'] > 0) ? ($finalHome['corners'] / $finalHome['shots_total']) * 100 : 0,
            ],
            'away' => [
                'goals' => ($finalAway['shots_on_target'] > 0) ? ($finalAway['xg'] / $finalAway['shots_on_target']) * 100 : 0,
                'cards' => ($finalAway['fouls'] > 0) ? (($finalAway['yellow_cards'] + $finalAway['red_cards']) / $finalAway['fouls']) * 100 : 0,
                'corners' => ($finalAway['shots_total'] > 0) ? ($finalAway['corners'] / $finalAway['shots_total']) * 100 : 0,
            ]
        ];

        // 4. Derive Probabilities (Fluid Strength Model)
        $strengthDiff = ($finalHome['xg'] - $finalAway['xr']) - ($finalAway['xg'] - $finalHome['xr']);
        
        // Sigmoid-like probability distribution
        $homeWinProb = round(100 / (1 + exp(-$strengthDiff))); 
        $drawProb = max(15, round(30 - abs($strengthDiff) * 5));
        
        // Normalize
        $remaining = 100 - $drawProb;
        $homeWinProb = round($remaining * ($homeWinProb / 100));
        $awayWinProb = 100 - $drawProb - $homeWinProb;

        // 5. Prepare AI Insight
        $insight = "Análisis Predictivo v4 (Adaptive Weighted Bias):\n";
        $insight .= "Aprendizaje activo detectado. Aplicando corrección por recencia en 5 dimensiones (Goles, Posesión, Tiros, Corners, Tarjetas).\n";
        $insight .= "Ajuste de Goles (Bias: " . round($bias['goals'], 2) . ") | Corners (Bias: " . round($bias['corners'], 2) . ").\n";
        $insight .= "- {$match->homeTeam->name}: xG " . round($finalHome['xg'], 1) . " (Efec: " . round($eff['home']['goals'], 1) . "%)\n";
        $insight .= "- {$match->awayTeam->name}: xG " . round($finalAway['xg'], 1) . " (Efec: " . round($eff['away']['goals'], 1) . "%)\n";
        
        return Prediction::updateOrCreate(
            ['match_id' => $match->id],
            [
                'model_version' => 'php_stats_v4_adaptive_weighted',
                'home_win_prob' => $homeWinProb,
                'draw_prob' => $drawProb,
                'away_win_prob' => $awayWinProb,
                'predicted_home_goals' => round($finalHome['xg']),
                'predicted_away_goals' => round($finalAway['xg']),
                'predicted_possession_home' => round($finalHome['possession'], 1),
                'predicted_possession_away' => round($finalAway['possession'], 1),
                'predicted_shots_total_home' => round($finalHome['shots_total']),
                'predicted_shots_total_away' => round($finalAway['shots_total']),
                'predicted_shots_on_target_home' => round($finalHome['shots_on_target']),
                'predicted_shots_on_target_away' => round($finalAway['shots_on_target']),
                'predicted_corners_home' => round($finalHome['corners']),
                'predicted_corners_away' => round($finalAway['corners']),
                'predicted_yellow_cards_home' => round($finalHome['yellow_cards']),
                'predicted_yellow_cards_away' => round($finalAway['yellow_cards']),
                'predicted_fouls_home' => round($finalHome['fouls']),
                'predicted_fouls_away' => round($finalAway['fouls']),
                'predicted_saves_home' => round($finalHome['saves']),
                'predicted_saves_away' => round($finalAway['saves']),
                'goals_effectiveness_home' => $eff['home']['goals'],
                'goals_effectiveness_away' => $eff['away']['goals'],
                'cards_effectiveness_home' => $eff['home']['cards'],
                'cards_effectiveness_away' => $eff['away']['cards'],
                'corners_effectiveness_home' => $eff['home']['corners'],
                'corners_effectiveness_away' => $eff['away']['corners'],
                'ai_insight' => $insight,
                'predicted_at' => now(),
            ]
        );
    }

    private function calculateTeamMetrics($teamId)
    {
        $matches = FootballMatch::where(function($q) use ($teamId) {
            $q->where('home_team_id', $teamId)->orWhere('away_team_id', $teamId);
        })->where('status', 'finished')->latest('match_date')->take(5)->get();

        $defaults = [
            'xg' => 1.0, 'xr' => 1.0, 'possession' => 50, 'shots_total' => 10, 
            'shots_on_target' => 4, 'corners' => 5, 'fouls' => 12, 'yellow_cards' => 2, 'red_cards' => 0, 'saves' => 3
        ];

        if ($matches->isEmpty()) return $defaults;

        $sums = array_fill_keys(array_keys($defaults), 0);
        
        foreach ($matches as $m) {
            $stats = $this->getMatchStatsForTeam($m, $teamId);
            foreach ($sums as $key => $val) {
                $sums[$key] += $stats[$key] ?? $defaults[$key];
            }
        }

        $count = $matches->count();
        $results = [];
        foreach ($sums as $key => $val) {
            $results[$key] = round($val / $count, 2);
        }

        return $results;
    }

    private function getMatchStatsForTeam(FootballMatch $match, $teamId)
    {
        $isHome = $match->home_team_id == $teamId;
        $stats = $match->statistics->where('team_id', $teamId)->first();
        
        return [
            'xg' => $isHome ? $match->home_goals : $match->away_goals,
            'xr' => $isHome ? $match->away_goals : $match->home_goals,
            'possession' => $stats->possession ?? 50,
            'shots_total' => $stats->shots_total ?? 10,
            'shots_on_target' => $stats->shots_on_target ?? 4,
            'corners' => $stats->corners ?? 5,
            'fouls' => $stats->fouls ?? 12,
            'yellow_cards' => $stats->yellow_cards ?? 2,
            'red_cards' => $stats->red_cards ?? 0,
            'saves' => $stats->saves ?? 3,
        ];
    }

    /**
     * Evaluate prediction accuracy for finished matches
     */
    public function evaluatePredictions(): int
    {
        $updated = 0;
        $predictions = Prediction::whereNull('accuracy_res')
            ->whereHas('match', fn($q) => $q->where('status', 'finished'))
            ->with(['match.statistics'])
            ->get();

        foreach ($predictions as $prediction) {
            $match = $prediction->match;
            $actualResult = $match->result;
            $predictedResult = $prediction->predicted_result;

            // 1. Result Accuracy (Win/Draw/Loss)
            // Store the probability that was assigned to the ACTUAL outcome
            $accuracyRes = 0;
            if ($actualResult === 'home') $accuracyRes = $prediction->home_win_prob;
            elseif ($actualResult === 'away') $accuracyRes = $prediction->away_win_prob;
            else $accuracyRes = $prediction->draw_prob;

            // 2. Metric Accuracies (1 - relative error)
            $homeStats = $match->statistics->where('team_id', $match->home_team_id)->first();
            $awayStats = $match->statistics->where('team_id', $match->away_team_id)->first();

            if ($homeStats && $awayStats) {
                $accGoals = $this->calculateAccuracy(
                    $prediction->predicted_home_goals + $prediction->predicted_away_goals,
                    ($match->home_goals ?? 0) + ($match->away_goals ?? 0),
                    1
                );

                $accPoss = $this->calculateAccuracy(
                    $prediction->predicted_possession_home,
                    $homeStats->possession,
                    50
                );

                $accShots = $this->calculateAccuracy(
                    ($prediction->predicted_shots_total_home ?? 0) + ($prediction->predicted_shots_total_away ?? 0),
                    ($homeStats->shots_total ?? 0) + ($awayStats->shots_total ?? 0),
                    10
                );

                $accCorners = $this->calculateAccuracy(
                    ($prediction->predicted_corners_home ?? 0) + ($prediction->predicted_corners_away ?? 0),
                    ($homeStats->corners ?? 0) + ($awayStats->corners ?? 0),
                    5
                );

                $accCards = $this->calculateAccuracy(
                    (($prediction->predicted_yellow_cards_home ?? 0) + ($prediction->predicted_yellow_cards_away ?? 0)),
                    (($homeStats->yellow_cards ?? 0) + ($awayStats->yellow_cards ?? 0)),
                    2
                );

                $prediction->accuracy_goals = $accGoals;
                $prediction->accuracy_possession = $accPoss;
                $prediction->accuracy_shots = $accShots;
                $prediction->accuracy_corners = $accCorners;
                $prediction->accuracy_cards = $accCards;
            }

            $prediction->was_correct = ($actualResult === $predictedResult);
            $prediction->accuracy_res = $accuracyRes;
            $prediction->save();
            $updated++;
        }

        return $updated;
    }

    private function calculateAccuracy($predicted, $actual, $minDenominator = 1)
    {
        if ($actual == 0 && $predicted == 0) return 100.0;
        
        $diff = abs($predicted - $actual);
        $max = max($predicted, $actual, $minDenominator);
        
        $accuracy = (1 - ($diff / $max)) * 100;
        return max(0, min(100, round($accuracy, 2)));
    }
}
