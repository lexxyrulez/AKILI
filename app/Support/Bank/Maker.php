<?php

namespace App\Support\Bank;

/**
 * Builds multiple-choice questions: one right answer and three different wrong ones, in a mixed order.
 * The random numbers start from the subject's name, so the bank comes out the same every time.
 */
class Maker
{
    /** @var array<string, array<string, mixed>> */
    private array $rows = [];

    private string $band = 'primary';

    private string $topic = '';

    /** @var list<string> questions that could not be made because there were not enough wrong answers */
    public array $short = [];

    public function __construct(private string $subject)
    {
        mt_srand(crc32($subject));
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function rows(): array
    {
        mt_srand();

        return array_values($this->rows);
    }

    public function at(string $band, string $topic): static
    {
        $this->band = $band;
        $this->topic = $topic;

        return $this;
    }

    /**
     * @param  list<string|int|float>  $wrong
     */
    public function add(string $text, string|int|float $answer, array $wrong, ?string $why = null, bool $ordered = false): bool
    {
        $answer = self::n($answer);
        $pool = [];
        foreach ($wrong as $option) {
            $option = self::n($option);
            if ($option !== '' && $option !== $answer && ! in_array($option, $pool, true)) {
                $pool[] = $option;
            }
        }
        $key = $this->subject.'.'.$this->band.'.'.md5($text.'|'.$answer);
        if (count($pool) < 3) {
            $this->short[] = $text;

            return false;
        }
        if (isset($this->rows[$key])) {
            return false;
        }
        if (! $ordered) {
            shuffle($pool);
        }
        $options = [...array_slice($pool, 0, 3), $answer];
        shuffle($options);

        $this->rows[$key] = [
            'key' => $key, 'subject' => $this->subject, 'band' => $this->band, 'topic' => $this->topic,
            'text' => $text, 'options' => $options, 'answer' => array_search($answer, $options, true), 'explanation' => $why,
        ];

        return true;
    }

    /**
     * A number answer. Wrong answers are likely mistakes first, then numbers close to the answer.
     *
     * @param  list<int|float>  $mistakes
     */
    public function num(string $text, int|float $answer, ?string $why = null, string $unit = '', array $mistakes = []): bool
    {
        $whole = abs($answer - round($answer)) < 1e-9;
        $step = $whole ? max(1, (int) round(abs($answer) * 0.1)) : max(0.1, round(abs($answer) * 0.1, 1));
        $near = [];
        foreach ([1, -1, 2, -2, 3, -3] as $k) {
            $near[] = $answer + $k * $step;
        }
        $near[] = $answer * 2;
        $near[] = $answer + 10;
        shuffle($near);
        $all = array_filter([...$mistakes, ...$near], fn ($value) => ($answer < 0 || $value >= 0) && abs($value - $answer) > 1e-9);
        $format = fn ($value) => str_ends_with($unit, ' ') ? $unit.self::n($value) : self::n($value).$unit;

        return $this->add($text, $format($answer), array_map($format, array_values($all)), $why, true);
    }

    /**
     * @param  list<string>  $pool  all the possible answers of this kind
     */
    public function pick(string $text, string $answer, array $pool, ?string $why = null): bool
    {
        return $this->add($text, $answer, array_values(array_filter($pool, fn ($item) => $item !== $answer)), $why);
    }

    /**
     * "Which of these is a …?" for every item that is, and "Which of these is not a …?" for every item that is not.
     *
     * @param  list<string>  $yes
     * @param  list<string>  $no
     */
    public function group(string $which, string $whichNot, array $yes, array $no, ?string $why = null): int
    {
        $added = 0;
        foreach ($yes as $item) {
            $added += (int) $this->add($which, $item, $no, $why);
        }
        if ($whichNot !== '') {
            foreach ($no as $item) {
                $added += (int) $this->add($whichNot, $item, $yes, $why);
            }
        }

        return $added;
    }

    /**
     * Facts in both directions: "what is the X of A?" and "which has the X B?".
     *
     * @param  array<string, string>  $pairs
     * @param  list<string>  $moreValues  extra wrong answers for the first question
     * @param  list<string>  $moreKeys  extra wrong answers for the second question
     */
    public function both(array $pairs, string $forward, ?string $backward = null, ?string $why = null, array $moreValues = [], array $moreKeys = []): int
    {
        $added = 0;
        $keys = array_keys($pairs);
        $values = [...array_values(array_unique($pairs)), ...$moreValues];
        foreach ($pairs as $a => $b) {
            $added += (int) $this->pick(sprintf($forward, $a), $b, $values, $why ? sprintf($why, $a, $b) : null);
            if ($backward !== null) {
                $others = [...array_values(array_filter($keys, fn ($key) => $pairs[$key] !== $b)), ...$moreKeys];
                $added += (int) $this->pick(sprintf($backward, $b), (string) $a, $others, $why ? sprintf($why, $a, $b) : null);
            }
        }

        return $added;
    }

    public function repeat(int $times, callable $make): void
    {
        $made = 0;
        for ($try = 0; $made < $times && $try < $times * 15; $try++) {
            $made += $make() ? 1 : 0;
        }
    }

    public static function r(int $min, int $max): int
    {
        return mt_rand($min, $max);
    }

    /**
     * @template T
     *
     * @param  array<array-key, T>  $items
     * @return T
     */
    public static function any(array $items): mixed
    {
        return $items[array_rand($items)];
    }

    public static function n(string|int|float $value): string
    {
        if (is_string($value)) {
            return $value;
        }
        if (abs($value - round($value)) < 1e-9) {
            return number_format((int) round($value), 0, '.', ',');
        }

        return rtrim(rtrim(number_format($value, 2, '.', ','), '0'), '.');
    }

    public static function gcd(int $a, int $b): int
    {
        return $b === 0 ? max(1, abs($a)) : self::gcd($b, $a % $b);
    }

    public static function frac(int $top, int $bottom): string
    {
        if ($bottom < 0) {
            [$top, $bottom] = [-$top, -$bottom];
        }
        $g = self::gcd($top, $bottom);
        [$top, $bottom] = [intdiv($top, $g), intdiv($bottom, $g)];

        return $bottom === 1 ? (string) $top : $top.'/'.$bottom;
    }

    public static function sup(int|string $power): string
    {
        return strtr((string) $power, ['0' => '⁰', '1' => '¹', '2' => '²', '3' => '³', '4' => '⁴', '5' => '⁵', '6' => '⁶', '7' => '⁷', '8' => '⁸', '9' => '⁹', '-' => '⁻']);
    }

    public static function signed(int $value): string
    {
        return $value < 0 ? '− '.abs($value) : '+ '.$value;
    }
}
