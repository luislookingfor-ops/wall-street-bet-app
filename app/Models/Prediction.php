<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Prediction extends Model
{
    protected $fillable = [
        'match_id', 'model_version', 'home_win_prob', 'draw_prob', 'away_win_prob',
        'predicted_home_goals', 'predicted_away_goals', 'ai_insight',
        'predicted_at', 'was_correct',
        'predicted_possession_home', 'predicted_possession_away',
        'predicted_corners_home', 'predicted_corners_away',
        'predicted_yellow_cards_home', 'predicted_yellow_cards_away',
        'predicted_red_cards_home', 'predicted_red_cards_away',
        'predicted_shots_on_target_home', 'predicted_shots_on_target_away',
        'predicted_shots_total_home', 'predicted_shots_total_away',
        'predicted_fouls_home', 'predicted_fouls_away',
        'predicted_saves_home', 'predicted_saves_away',
        'goals_effectiveness_home', 'goals_effectiveness_away',
        'cards_effectiveness_home', 'cards_effectiveness_away',
        'corners_effectiveness_home', 'corners_effectiveness_away',
        'accuracy_res', 'accuracy_goals', 'accuracy_possession', 'accuracy_shots', 'accuracy_corners', 'accuracy_cards',
        'is_selected',
    ];

    protected $casts = [
        'home_win_prob' => 'float',
        'draw_prob' => 'float',
        'away_win_prob' => 'float',
        'predicted_home_goals' => 'float',
        'predicted_away_goals' => 'float',
        'predicted_possession_home' => 'float',
        'predicted_possession_away' => 'float',
        'goals_effectiveness_home' => 'float',
        'goals_effectiveness_away' => 'float',
        'cards_effectiveness_home' => 'float',
        'cards_effectiveness_away' => 'float',
        'corners_effectiveness_home' => 'float',
        'corners_effectiveness_away' => 'float',
        'accuracy_res' => 'float',
        'accuracy_goals' => 'float',
        'accuracy_possession' => 'float',
        'accuracy_shots' => 'float',
        'accuracy_corners' => 'float',
        'accuracy_cards' => 'float',
        'predicted_at' => 'datetime',
        'was_correct' => 'boolean',
        'is_selected' => 'boolean',
    ];

    public function match(): BelongsTo
    {
        return $this->belongsTo(FootballMatch::class, 'match_id');
    }

    /**
     * Get the predicted outcome
     */
    public function getPredictedResultAttribute(): string
    {
        $max = max($this->home_win_prob, $this->draw_prob, $this->away_win_prob);
        if ($max == $this->home_win_prob) return 'home';
        if ($max == $this->away_win_prob) return 'away';
        return 'draw';
    }

    /**
     * Get confidence level of the prediction
     */
    public function getConfidenceAttribute(): float
    {
        return max($this->home_win_prob, $this->draw_prob, $this->away_win_prob);
    }
}
