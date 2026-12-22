<?php

namespace App\Support;

use App\Models\Question;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * The rules of the game in one place: classes, subjects, weeks, points and badges.
 */
class Akili
{
    public const MODES = ['classic' => 'Classic', 'blitz' => 'Beat the clock', 'weekly' => 'Weekly challenge', 'duel' => 'Challenge'];

    public const BOARDS = ['score' => 'Best score', 'correct' => 'Most correct', 'fastest' => 'Fastest', 'blitz' => 'Beat the clock'];

    public const BADGES = ['first' => 'First game', 'ten' => '10 games', 'fifty' => '50 games', 'perfect' => 'Perfect score', 'winner' => 'Winner of the week', 'blitz20' => '20 in a minute', 'streak7' => '7 days in a row'];

    public const AVATARS = ['🦁', '🐯', '🐘', '🦒', '🦓', '🐆', '🦏', '🐒', '🦅', '🐢', '🐬', '🦉', '🚀', '⚽', '🎨', '🎧'];

    /**
     * @return array<string, string> level => label
     */
    public static function levelLabels(): array
    {
        return collect(config('akili.curricula'))->flatMap(fn (array $curriculum) => collect($curriculum['levels'])->map(fn (array $level) => $level[0]))->all();
    }

    /**
     * @return array<string, string>
     */
    public static function subjectNames(): array
    {
        return collect(config('akili.subjects'))->map(fn (array $subject) => $subject[0])->all();
    }

    public static function band(?string $level): string
    {
        foreach (config('akili.curricula') as $curriculum) {
            if (isset($curriculum['levels'][$level])) {
                return $curriculum['levels'][$level][1];
            }
        }

        return 'primary';
    }

    /**
     * Subjects that have questions for a band. General science is for primary, the three sciences after it.
     *
     * @return array<string, array{0: string, 1: string, 2: string}>
     */
    public static function subjectsFor(string $band): array
    {
        return collect(config('akili.subjects'))->reject(fn ($subject, string $key) => ($band === 'primary' && in_array($key, ['biology', 'chemistry', 'physics'], true)) || ($band !== 'primary' && $key === 'science'))->all();
    }

    public static function week(?CarbonImmutable $at = null): string
    {
        return ($at ?? CarbonImmutable::now())->format('o-\WW');
    }

    public static function lastWeek(): string
    {
        return self::week(CarbonImmutable::now()->subWeek());
    }

    /**
     * The same questions for everybody in a subject and band for the whole week.
     *
     * @return list<int>
     */
    public static function weeklyQuestions(string $subject, string $band, ?string $week = null): array
    {
        $ids = Question::where('subject', $subject)->where('band', $band)->orderBy('id')->pluck('id')->all();
        mt_srand(crc32(($week ?? self::week()).$subject.$band));
        shuffle($ids);
        mt_srand();

        return array_slice($ids, 0, (int) config('akili.weekly_questions'));
    }

    /**
     * 100 for a right answer, and up to 50 more for answering fast.
     */
    public static function points(bool $correct, int $ms, int $seconds): int
    {
        return $correct ? 100 + (int) round(50 * max(0, 1 - $ms / ($seconds * 1000))) : 0;
    }

    public static function levelFromXp(int $xp): int
    {
        return (int) floor(sqrt($xp / 250)) + 1;
    }

    /**
     * @return array{0: int, 1: int} xp of this level, xp of the next
     */
    public static function levelRange(int $level): array
    {
        return [($level - 1) ** 2 * 250, $level ** 2 * 250];
    }

    /**
     * @param  Collection<int, \App\Models\Attempt>  $attempts
     */
    public static function streak(Collection $attempts): int
    {
        $days = $attempts->map(fn ($attempt) => $attempt->finished_at?->toDateString())->filter()->unique()->values();
        $streak = 0;
        $day = now()->startOfDay();
        if (! $days->contains($day->toDateString())) {
            $day = $day->subDay();
        }
        while ($days->contains($day->toDateString())) {
            $streak++;
            $day = $day->subDay();
        }

        return $streak;
    }
}
