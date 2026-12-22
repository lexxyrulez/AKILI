<?php

namespace App\Support\Bank;

use App\Models\Question;

/**
 * The first question bank. Calculations are generated with the right answer worked out in code;
 * the other questions come from checked lists of facts. Every question has a key, so installing a
 * newer bank updates the same questions instead of adding copies.
 */
class Bank
{
    public const SUBJECTS = [
        'mathematics' => Mathematics::class,
        'physics' => Physics::class,
        'chemistry' => Chemistry::class,
        'biology' => Biology::class,
        'geography' => Geography::class,
        'history' => History::class,
        'civics' => Civics::class,
        'computer' => Computer::class,
        'business' => Business::class,
        'english' => English::class,
        'kiswahili' => Kiswahili::class,
        'science' => Science::class,
    ];

    /** @var array<string, list<string>> */
    public static array $short = [];

    /**
     * @return list<array{key: string, subject: string, band: string, topic: string, text: string, options: list<string>, answer: int, explanation: ?string}>
     */
    public static function all(?string $only = null): array
    {
        $all = [];
        foreach (self::SUBJECTS as $subject => $class) {
            if ($only !== null && $only !== $subject) {
                continue;
            }
            $maker = new Maker($subject);
            $class::build($maker);
            self::$short[$subject] = $maker->short;
            array_push($all, ...$maker->rows());
        }

        return $all;
    }

    public static function install(): int
    {
        $now = now();
        $rows = self::all();
        foreach (array_chunk($rows, 250) as $chunk) {
            Question::upsert(array_map(fn (array $row) => ['options' => json_encode($row['options'], JSON_UNESCAPED_UNICODE), 'created_at' => $now, 'updated_at' => $now] + $row, $chunk),
                ['key'], ['subject', 'topic', 'band', 'text', 'options', 'answer', 'explanation', 'updated_at']);
        }

        return count($rows);
    }
}
