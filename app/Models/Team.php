<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
    protected $fillable = [
        'api_football_id', 'sportmonks_id', 'name', 'short_name', 'logo_url', 'country', 'venue_name',
    ];

    public function homeMatches(): HasMany
    {
        return $this->hasMany(FootballMatch::class, 'home_team_id');
    }

    public function awayMatches(): HasMany
    {
        return $this->hasMany(FootballMatch::class, 'away_team_id');
    }

    public function statistics(): HasMany
    {
        return $this->hasMany(MatchStatistic::class);
    }

    /**
     * Get average xG across all matches
     */
    public function getAverageXgAttribute(): float
    {
        return round($this->statistics()->avg('xg') ?? 0, 2);
    }

    /**
     * Get shot efficiency (goals / shots on target)
     */
    public function getShotEfficiencyAttribute(): float
    {
        $stats = $this->statistics();
        $shotsOnTarget = $stats->sum('shots_on_target');
        if ($shotsOnTarget == 0) return 0;

        $totalGoals = $this->homeMatches()->where('status', 'finished')->sum('home_goals')
            + $this->awayMatches()->where('status', 'finished')->sum('away_goals');

        return round(($totalGoals / $shotsOnTarget) * 100, 1);
    }
}
