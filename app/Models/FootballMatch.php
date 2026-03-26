<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class FootballMatch extends Model
{
    protected $table = 'matches';

    protected $fillable = [
        'api_football_id', 'sportmonks_id', 'league_id', 'home_team_id', 'away_team_id',
        'match_date', 'status', 'home_goals', 'away_goals', 'round',
        'scorers', 'attendance', 'venue_name', 'referee_name',
    ];

    protected $casts = [
        'match_date' => 'datetime',
        'home_goals' => 'integer',
        'away_goals' => 'integer',
        'scorers' => 'json',
        'attendance' => 'integer',
    ];

    public function league(): BelongsTo
    {
        return $this->belongsTo(League::class);
    }

    public function homeTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'home_team_id');
    }

    public function awayTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'away_team_id');
    }

    public function statistics(): HasMany
    {
        return $this->hasMany(MatchStatistic::class, 'match_id');
    }

    public function context(): HasOne
    {
        return $this->hasOne(MatchContext::class, 'match_id');
    }

    public function prediction(): HasOne
    {
        return $this->hasOne(Prediction::class, 'match_id');
    }

    /**
     * Determine the match result
     */
    public function getResultAttribute(): ?string
    {
        if ($this->status !== 'finished') return null;
        if ($this->home_goals > $this->away_goals) return 'home';
        if ($this->home_goals < $this->away_goals) return 'away';
        return 'draw';
    }

    /**
     * Scope: finished matches only
     */
    public function scopeFinished($query)
    {
        return $query->where('status', 'finished');
    }

    /**
     * Scope: upcoming/scheduled matches
     */
    public function scopeScheduled($query)
    {
        return $query->where('status', 'scheduled');
    }
}
