<?php

namespace App\Models;

use App\Support\Akili;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['subject', 'topic', 'band', 'questions', 'seconds'])]
class LiveGame extends Model
{
    protected static function booted(): void
    {
        static::creating(function (LiveGame $game): void {
            do {
                $game->pin = (string) random_int(100000, 999999);
            } while (self::where('pin', $game->pin)->exists());
        });
    }

    protected function casts(): array
    {
        return ['host_id' => 'integer', 'current' => 'integer', 'seconds' => 'integer', 'questions' => 'array', 'question_at' => 'datetime'];
    }

    public function getRouteKeyName(): string
    {
        return 'pin';
    }

    /** @return BelongsTo<User, $this> */
    public function host(): BelongsTo
    {
        return $this->belongsTo(User::class, 'host_id');
    }

    /** @return HasMany<LivePlayer, $this> */
    public function players(): HasMany
    {
        return $this->hasMany(LivePlayer::class);
    }

    public function question(): ?Question
    {
        return Question::find($this->questions[$this->current] ?? 0);
    }

    public function elapsedMs(): int
    {
        return $this->question_at ? (int) $this->question_at->diffInMilliseconds(now()) : 0;
    }

    /**
     * A question closes by itself when the time is over or everyone has answered.
     */
    public function closeIfDone(): void
    {
        if ($this->status !== 'question') {
            return;
        }
        $players = $this->players()->count();
        $answered = LiveAnswer::whereIn('live_player_id', $this->players()->select('id'))->where('question', $this->current)->count();
        if ($this->elapsedMs() >= $this->seconds * 1000 || ($players > 0 && $answered >= $players)) {
            $this->update(['status' => 'reveal']);
        }
    }

    public function subjectName(): string
    {
        return __(Akili::subjectNames()[$this->subject] ?? $this->subject);
    }
}
