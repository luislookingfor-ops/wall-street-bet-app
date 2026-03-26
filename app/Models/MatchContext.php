<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MatchContext extends Model
{
    protected $table = 'match_contexts';

    protected $fillable = [
        'match_id', 'importance', 'home_streak', 'away_streak',
        'home_injuries', 'away_injuries', 'competition_stage', 'notes',
    ];

    protected $casts = [
        'home_streak' => 'integer',
        'away_streak' => 'integer',
        'home_injuries' => 'integer',
        'away_injuries' => 'integer',
    ];

    public function match(): BelongsTo
    {
        return $this->belongsTo(FootballMatch::class, 'match_id');
    }
}
