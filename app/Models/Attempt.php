<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

#[Fillable(['subject', 'topic', 'band', 'mode', 'questions', 'ranked', 'week', 'duel_of'])]
class Attempt extends Model
{
    protected static function booted(): void
    {
        static::creating(function (Attempt $attempt): void {
            do {
                $attempt->code = collect(range(1, 8))->map(fn () => '23456789ABCDEFGHJKLMNPQRSTUVWXYZ'[random_int(0, 31)])->implode('');
            } while (self::where('code', $attempt->code)->exists());
            $attempt->last_at = now();
        });
    }

    protected function casts(): array
    {
        return ['user_id' => 'integer', 'duel_of' => 'integer', 'questions' => 'array', 'answers' => 'array', 'ranked' => 'boolean', 'last_at' => 'datetime', 'finished_at' => 'datetime'];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<Attempt, $this> */
    public function original(): BelongsTo
    {
        return $this->belongsTo(Attempt::class, 'duel_of');
    }

    /** @return HasMany<Attempt, $this> */
    public function rivals(): HasMany
    {
        return $this->hasMany(Attempt::class, 'duel_of');
    }

    public function seconds(): int
    {
        return (int) config($this->mode === 'blitz' ? 'akili.blitz_seconds' : 'akili.classic_seconds');
    }

    public function isOver(): bool
    {
        if ($this->finished_at !== null) {
            return true;
        }

        return $this->mode === 'blitz'
            ? $this->created_at->diffInMilliseconds(now()) > ($this->seconds() + 3) * 1000 || $this->answered >= count($this->questions)
            : $this->answered >= count($this->questions);
    }

    /**
     * @return Collection<int, Question> in the order they were played
     */
    public function questionList(): Collection
    {
        $questions = Question::whereIn('id', $this->questions)->get()->keyBy('id');

        return collect($this->questions)->map(fn (int $id) => $questions->get($id))->filter()->values();
    }

    public function durationText(): string
    {
        return number_format($this->duration_ms / 1000, 1).' s';
    }
}
