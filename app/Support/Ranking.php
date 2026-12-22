<?php

namespace App\Support;

use App\Models\Attempt;
use Illuminate\Support\Collection;

/**
 * The four rankings of a week. Each person appears once, with their best game.
 */
class Ranking
{
    /**
     * @param  array{subject?: ?string, band?: ?string, users?: ?array<int>, school?: ?string}  $filters
     * @return Collection<int, Attempt>
     */
    public static function board(string $board, string $week, array $filters = [], int $limit = 50): Collection
    {
        $query = Attempt::query()->with('user')->whereNotNull('finished_at')->where('week', $week)
            ->when($filters['subject'] ?? null, fn ($q, $subject) => $q->where('subject', $subject))
            ->when($filters['band'] ?? null, fn ($q, $band) => $q->where('band', $band))
            ->when(isset($filters['users']), fn ($q) => $q->whereIn('user_id', $filters['users']))
            ->when($filters['school'] ?? null, fn ($q, $school) => $q->whereHas('user', fn ($u) => $u->where('school', $school)));

        $query = match ($board) {
            'blitz' => $query->where('mode', 'blitz')->orderByDesc('correct')->orderByRaw('answered - correct')->orderBy('id'),
            'correct' => $query->where('ranked', true)->orderByDesc('correct')->orderBy('duration_ms')->orderBy('id'),
            'fastest' => $query->where('ranked', true)->where('correct', '>=', (int) ceil(config('akili.weekly_questions') * .8))->orderBy('duration_ms')->orderBy('id'),
            default => $query->where('ranked', true)->orderByDesc('score')->orderBy('duration_ms')->orderBy('id'),
        };

        return $query->limit(2000)->get()->unique('user_id')->take($limit)->values();
    }

    /**
     * Last week's top three in each ranking of each subject.
     *
     * @return array<string, array<string, Collection<int, Attempt>>>
     */
    public static function winners(string $week): array
    {
        $subjects = Attempt::where('week', $week)->whereNotNull('finished_at')->distinct()->orderBy('subject')->pluck('subject');
        $result = [];
        foreach ($subjects as $subject) {
            foreach (array_keys(Akili::BOARDS) as $board) {
                $top = self::board($board, $week, ['subject' => $subject], 3);
                if ($top->isNotEmpty()) {
                    $result[$subject][$board] = $top;
                }
            }
        }

        return $result;
    }

    /**
     * @return list<int> users who were first somewhere that week
     */
    public static function champions(string $week): array
    {
        return collect(self::winners($week))->flatten(1)->map(fn (Collection $top) => $top->first()?->user_id)->filter()->unique()->values()->all();
    }
}
