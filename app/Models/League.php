<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class League extends Model
{
    protected $fillable = [
        'api_football_id', 'sportmonks_id', 'name', 'country', 'type', 'logo_url', 'season',
    ];

    protected $casts = [
        'season' => 'integer',
    ];

    public function matches(): HasMany
    {
        return $this->hasMany(FootballMatch::class);
    }
}
