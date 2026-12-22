<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'nickname', 'token'])]
class LivePlayer extends Model
{
    /** @return BelongsTo<LiveGame, $this> */
    public function game(): BelongsTo
    {
        return $this->belongsTo(LiveGame::class, 'live_game_id');
    }

    /** @return HasMany<LiveAnswer, $this> */
    public function answers(): HasMany
    {
        return $this->hasMany(LiveAnswer::class);
    }
}
