<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MatchStatistic extends Model
{
    protected $table = 'match_statistics';

    protected $fillable = [
        'match_id', 'team_id', 'xg', 'shots_total', 'shots_on_target',
        'possession', 'corners', 'fouls', 'yellow_cards', 'red_cards',
        'saves', 'passes_total', 'passes_accuracy',
    ];

    protected $casts = [
        'xg' => 'float',
        'possession' => 'float',
        'passes_accuracy' => 'float',
    ];

    public function match(): BelongsTo
    {
        return $this->belongsTo(FootballMatch::class, 'match_id');
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }
}
