<?php

namespace App\Support\Bank;

use App\Support\Bank\Maker as M;

class Mathematics
{
    public static function build(M $m): void
    {
        self::primary($m);
        self::lower($m);
        self::upper($m);
        self::advanced($m);
    }

    private static function primary(M $m): void
    {
        $m->at('primary', 'Addition');
        $m->repeat(25, function () use ($m) {
            [$a, $b] = [M::r(100, 9999), M::r(100, 9999)];

            return $m->num('What is '.M::n($a).' + '.M::n($b).'?', $a + $b, null, '', [$a + $b + 100, $a + $b - 100, $a + $b + 1000]);
        });

        $m->at('primary', 'Subtraction');
        $m->repeat(25, function () use ($m) {
            [$a, $b] = [M::r(1000, 9999), M::r(100, 999)];

            return $m->num('What is '.M::n($a).' − '.M::n($b).'?', $a - $b, null, '', [$a - $b + 100, $a - $b - 100, $a + $b]);
        });

        $m->at('primary', 'Multiplication');
        $m->repeat(25, function () use ($m) {
            [$a, $b] = [M::r(11, 99), M::r(2, 12)];

            return $m->num("What is $a × $b?", $a * $b, null, '', [$a * ($b + 1), $a * ($b - 1), $a + $b]);
        });

        $m->at('primary', 'Division');
        $m->repeat(20, function () use ($m) {
            [$b, $q] = [M::r(2, 12), M::r(3, 60)];

            return $m->num('What is '.M::n($b * $q)." ÷ $b?", $q, "$b × $q = ".($b * $q).'.');
        });

        $m->at('primary', 'Fractions');
        $m->repeat(15, function () use ($m) {
            $d = M::any([2, 3, 4, 5, 6, 8, 10]);
            $t = M::r(1, $d - 1);
            $k = M::r(2, 20);

            return $m->num("What is $t/$d of ".($d * $k).'?', $t * $k, 'Divide by '.$d.' to get '.$k.', then multiply by '.$t.'.', '', [$k, $d * $k - $t * $k]);
        });

        $m->at('primary', 'Place value');
        $m->repeat(15, function () use ($m) {
            $digits = range(1, 9);
            shuffle($digits);
            $digits = array_slice($digits, 0, 5);
            $number = (int) implode('', $digits);
            $place = M::r(0, 4);
            $digit = $digits[4 - $place];
            $value = $digit * 10 ** $place;

            return $m->num("What is the value of the digit $digit in ".M::n($number).'?', $value, null, '', [$digit, $digit * 10 ** (($place + 1) % 5), $digit * 10 ** (($place + 4) % 5)]);
        });

        $m->at('primary', 'Money');
        $names = ['Asha', 'Juma', 'Neema', 'Baraka', 'Rehema', 'Musa', 'Zawadi', 'Petro'];
        $things = ['exercise books', 'pens', 'mangoes', 'loaves of bread', 'rulers', 'bottles of water', 'pencils', 'oranges'];
        $m->repeat(15, function () use ($m, $names, $things) {
            [$q, $p] = [M::r(2, 9), M::r(2, 50) * 100];

            return $m->num(M::any($names).' buys '.$q.' '.M::any($things).' at TSh '.M::n($p).' each. How much does it cost altogether?', $q * $p, null, 'TSh ', [$q + $p, ($q + 1) * $p]);
        });
        $m->repeat(10, function () use ($m, $names) {
            $cost = M::r(5, 95) * 100;

            return $m->num(M::any($names).' pays with a TSh 10,000 note for things costing TSh '.M::n($cost).'. How much change should be given?', 10000 - $cost, null, 'TSh ', [10000 - $cost + 1000, 10000 - $cost - 1000]);
        });

        $m->at('primary', 'Measurement');
        $m->repeat(10, function () use ($m) {
            [$l, $w] = [M::r(3, 30), M::r(2, 20)];

            return $m->num("A rectangle is $l m long and $w m wide. What is its perimeter?", 2 * ($l + $w), 'Perimeter = 2 × (length + width).', ' m', [$l + $w, $l * $w]);
        });
        $m->repeat(10, function () use ($m) {
            [$l, $w] = [M::r(3, 30), M::r(2, 20)];

            return $m->num("A rectangle is $l m long and $w m wide. What is its area?", $l * $w, 'Area = length × width.', ' m²', [2 * ($l + $w), $l + $w]);
        });
        $m->repeat(10, function () use ($m) {
            [$h, $min] = [M::r(1, 9), M::any([5, 10, 15, 20, 30, 45])];

            return $m->num("How many minutes are there in $h hours and $min minutes?", $h * 60 + $min, '1 hour = 60 minutes.', ' minutes', [$h * 100 + $min, $h * 60]);
        });
        $m->repeat(8, function () use ($m) {
            $kg = M::r(2, 40);

            return $m->num("How many grams are there in $kg kg?", $kg * 1000, '1 kg = 1,000 g.', ' g', [$kg * 100, $kg * 10]);
        });

        $m->at('primary', 'Rounding');
        $m->repeat(12, function () use ($m) {
            $x = M::r(1001, 99999);
            $to = M::any([10, 100, 1000]);

            return $m->num('Round '.M::n($x).' to the nearest '.M::n($to).'.', (int) (round($x / $to) * $to), null, '', [(int) (floor($x / $to) * $to) === (int) (round($x / $to) * $to) ? (int) (ceil($x / $to) * $to) : (int) (floor($x / $to) * $to)]);
        });

        $m->at('primary', 'Roman numerals');
        $m->repeat(15, function () use ($m) {
            $x = M::r(4, 99);

            return $m->num('What number is written as '.self::roman($x).' in Roman numerals?', $x);
        });
    }

    private static function lower(M $m): void
    {
        $m->at('lower', 'Integers');
        $m->repeat(25, function () use ($m) {
            [$a, $b] = [M::r(-40, 40), M::r(-40, 40)];
            $op = M::any(['+', '−', '×']);
            $value = match ($op) { '+' => $a + $b, '−' => $a - $b, default => $a * $b };

            return $m->num("What is ($a) $op ($b)?", $value, null, '', [-$value, $op === '−' ? $a + $b : $a - $b]);
        });

        $m->at('lower', 'Fractions');
        $m->repeat(15, function () use ($m) {
            [$b, $d] = [M::r(2, 9), M::r(2, 9)];
            [$a, $c] = [M::r(1, $b - 1 ?: 1), M::r(1, $d - 1 ?: 1)];
            $right = M::frac($a * $d + $c * $b, $b * $d);

            return $m->add("What is $a/$b + $c/$d?", $right, [M::frac($a + $c, $b + $d), M::frac($a + $c, $b * $d), M::frac($a * $c, $b * $d), M::frac($a * $d + $c * $b + 1, $b * $d), M::frac(abs($a * $d - $c * $b), $b * $d)], 'Use a common denominator: '.($b * $d).'.');
        });

        $m->at('lower', 'Percentages');
        $m->repeat(15, function () use ($m) {
            $p = M::any([5, 10, 15, 20, 25, 30, 40, 50, 60, 75]);
            $q = M::r(2, 50) * 20;

            return $m->num("What is $p% of ".M::n($q).'?', $q * $p / 100, "$p/100 × $q.", '', [$q * $p / 10, $q - $q * $p / 100]);
        });

        $m->at('lower', 'Equations');
        $m->repeat(25, function () use ($m) {
            [$a, $x, $b] = [M::r(2, 9), M::r(-6, 15), M::r(-20, 20)];
            $c = $a * $x + $b;

            return $m->add("Solve: {$a}x ".M::signed($b)." = $c", 'x = '.$x, ['x = '.($x + 1), 'x = '.($x - 1), 'x = '.(-$x), 'x = '.M::frac($c + $b, $a), 'x = '.($c - $b)], "Move $b to the other side, then divide by $a.");
        });

        $m->at('lower', 'Ratio');
        $m->repeat(15, function () use ($m) {
            [$p, $q, $k] = [M::r(1, 7), M::r(1, 7), M::r(2, 30) * 100];
            if ($p === $q) {
                return false;
            }
            $total = ($p + $q) * $k;

            return $m->num('Share TSh '.M::n($total)." in the ratio $p:$q. How much is the larger share?", max($p, $q) * $k, "Each part is TSh ".M::n($k).'.', 'TSh ', [min($p, $q) * $k, $total / 2]);
        });

        $m->at('lower', 'Angles');
        $m->repeat(15, function () use ($m) {
            [$a, $b] = [M::r(20, 100), M::r(20, 60)];
            if ($a + $b >= 170) {
                return false;
            }

            return $m->num("Two angles of a triangle are {$a}° and {$b}°. What is the third angle?", 180 - $a - $b, 'The angles of a triangle add up to 180°.', '°', [360 - $a - $b, 90 - min($a, $b)]);
        });
        $m->repeat(8, function () use ($m) {
            $a = M::r(10, 80);

            return $m->num("What is the complement of {$a}°?", 90 - $a, 'Complementary angles add up to 90°.', '°', [180 - $a]);
        });
        $m->repeat(8, function () use ($m) {
            $a = M::r(10, 170);

            return $m->num("What is the supplement of {$a}°?", 180 - $a, 'Supplementary angles add up to 180°.', '°', [90 - $a > 0 ? 90 - $a : 360 - $a]);
        });

        $m->at('lower', 'Circles');
        $m->repeat(12, function () use ($m) {
            $r = M::r(1, 20);

            return $m->num("Find the area of a circle of radius $r cm. (Use π = 3.14)", round(3.14 * $r * $r, 2), 'Area = πr².', ' cm²', [round(2 * 3.14 * $r, 2), round(3.14 * $r, 2)]);
        });
        $m->repeat(12, function () use ($m) {
            $r = M::r(1, 20);

            return $m->num("Find the circumference of a circle of radius $r cm. (Use π = 3.14)", round(2 * 3.14 * $r, 2), 'Circumference = 2πr.', ' cm', [round(3.14 * $r * $r, 2), round(3.14 * $r, 2)]);
        });

        $m->at('lower', 'Squares and roots');
        foreach (range(4, 25) as $x) {
            $m->num('What is the square root of '.($x * $x).'?', $x, null, '', [intdiv($x * $x, 2)]);
        }
        foreach (range(11, 25) as $x) {
            $m->num("What is {$x}²?", $x * $x, null, '', [2 * $x]);
        }
        foreach (range(2, 10) as $x) {
            $m->num("What is {$x}³?", $x ** 3, null, '', [3 * $x, $x * $x]);
        }

        $m->at('lower', 'Indices');
        $m->repeat(15, function () use ($m) {
            [$p, $q] = [M::r(2, 9), M::r(2, 9)];
            $op = M::any(['×', '÷']);
            if ($op === '÷' && $p <= $q) {
                [$p, $q] = [$q + 1, $p];
            }
            $right = $op === '×' ? $p + $q : $p - $q;

            return $m->add('Simplify: a'.M::sup($p)." $op a".M::sup($q), 'a'.M::sup($right), ['a'.M::sup($op === '×' ? $p * $q : $p + $q), 'a'.M::sup($op === '×' ? abs($p - $q) : intdiv($p, max(1, $q))), 'a'.M::sup($right + 1), 'a'.M::sup($right + 2), 'a'.M::sup($p * $q)], $op === '×' ? 'Add the powers.' : 'Subtract the powers.');
        });
        foreach ([2 => range(3, 10), 3 => range(2, 6), 5 => range(2, 4), 10 => range(2, 6)] as $base => $powers) {
            foreach ($powers as $power) {
                $m->num("What is $base".M::sup($power).'?', $base ** $power, null, '', [$base * $power, $base ** ($power - 1)]);
            }
        }

        $m->at('lower', 'LCM and HCF');
        $m->repeat(12, function () use ($m) {
            [$a, $b] = [M::r(4, 30), M::r(4, 30)];
            if ($a === $b) {
                return false;
            }
            $hcf = M::gcd($a, $b);

            return $m->num("What is the LCM of $a and $b?", $a * $b / $hcf, null, '', [$a * $b, $hcf]);
        });
        $m->repeat(12, function () use ($m) {
            $g = M::r(2, 12);
            [$a, $b] = [$g * M::r(2, 9), $g * M::r(2, 9)];
            if ($a === $b) {
                return false;
            }
            $hcf = M::gcd($a, $b);

            return $m->num("What is the HCF of $a and $b?", $hcf, null, '', [$a * $b / $hcf, min($a, $b), 1]);
        });

        $m->at('lower', 'Statistics');
        $m->repeat(10, function () use ($m) {
            $mean = M::r(10, 80);
            $values = [];
            for ($i = 0; $i < 4; $i++) {
                $values[] = $mean + M::r(-9, 9);
            }
            $values[] = 5 * $mean - array_sum($values);
            if (min($values) < 0) {
                return false;
            }

            return $m->num('Find the mean of '.implode(', ', $values).'.', $mean, 'Add them and divide by 5.', '', [max($values) - min($values), array_sum($values)]);
        });
    }

    private static function upper(M $m): void
    {
        $m->at('upper', 'Quadratic equations');
        $m->repeat(25, function () use ($m) {
            [$p, $q] = [M::r(-9, 9), M::r(-9, 9)];
            if ($p >= $q || $p === 0 || $q === 0 || $p + $q === 0) {
                return false;
            }
            $b = -($p + $q);
            $c = $p * $q;
            $text = 'Solve: x² '.M::signed($b).'x '.M::signed($c).' = 0';

            return $m->add($text, "x = $p or x = $q", ['x = '.(-$p).' or x = '.(-$q), "x = $p or x = ".(-$q), 'x = '.(-$p)." or x = $q", "x = $c or x = 1"], "It factorises as (x ".M::signed(-$p).")(x ".M::signed(-$q).') = 0.');
        });

        $m->at('upper', 'Simultaneous equations');
        $m->repeat(20, function () use ($m) {
            [$x, $y] = [M::r(-6, 9), M::r(-6, 9)];
            [$a, $b, $c, $d] = [M::r(1, 5), M::r(1, 5), M::r(1, 5), M::r(-5, -1)];
            if ($a * $d - $b * $c === 0) {
                return false;
            }
            $e1 = "{$a}x ".M::signed($b).'y = '.($a * $x + $b * $y);
            $e2 = "{$c}x ".M::signed($d).'y = '.($c * $x + $d * $y);

            return $m->add("Solve together: $e1 and $e2", "x = $x, y = $y", ["x = $y, y = $x", 'x = '.(-$x).", y = $y", "x = $x, y = ".(-$y), 'x = '.($x + 1).', y = '.($y - 1)]);
        });

        $m->at('upper', 'Pythagoras');
        $m->repeat(20, function () use ($m) {
            [$a, $b, $c] = M::any([[3, 4, 5], [5, 12, 13], [8, 15, 17], [7, 24, 25], [20, 21, 29]]);
            $k = M::r(1, 6);
            [$a, $b, $c] = [$a * $k, $b * $k, $c * $k];
            if (M::r(0, 1) === 0) {
                return $m->num("A right-angled triangle has shorter sides $a cm and $b cm. How long is the hypotenuse?", $c, 'c² = a² + b².', ' cm', [$a + $b, $c + $k]);
            }

            return $m->num("A right-angled triangle has hypotenuse $c cm and one side $a cm. How long is the other side?", $b, 'b² = c² − a².', ' cm', [$c - $a, $b + $k]);
        });

        $m->at('upper', 'Interest');
        $m->repeat(15, function () use ($m) {
            [$p, $r, $t] = [M::r(2, 100) * 50000, M::r(2, 15), M::r(1, 6)];

            return $m->num('Find the simple interest on TSh '.M::n($p)." at $r% a year for $t years.", $p * $r * $t / 100, 'I = P × R × T ÷ 100.', 'TSh ', [$p * $r / 100, $p + $p * $r * $t / 100]);
        });
        $m->repeat(10, function () use ($m) {
            [$p, $r] = [M::r(1, 40) * 100000, M::any([5, 10, 20])];
            $amount = $p * (1 + $r / 100) ** 2;

            return $m->num('TSh '.M::n($p)." is saved at $r% compound interest a year. What is the amount after 2 years?", round($amount), 'A = P(1 + r/100)².', 'TSh ', [$p + 2 * $p * $r / 100]);
        });

        $m->at('upper', 'Sequences');
        $m->repeat(15, function () use ($m) {
            [$a, $d, $n] = [M::r(-10, 20), M::r(-5, 9), M::r(8, 30)];
            if ($d === 0) {
                return false;
            }

            return $m->num("An arithmetic progression starts at $a with common difference $d. What is term number $n?", $a + ($n - 1) * $d, 'Tn = a + (n − 1)d.', '', [$a + $n * $d]);
        });
        $m->repeat(10, function () use ($m) {
            [$a, $d, $n] = [M::r(1, 10), M::r(1, 6), M::r(5, 20)];

            return $m->num("Find the sum of the first $n terms of the arithmetic progression $a, ".($a + $d).', '.($a + 2 * $d).', …', $n * (2 * $a + ($n - 1) * $d) / 2, 'Sn = n/2 × (2a + (n − 1)d).', '', [$a + ($n - 1) * $d]);
        });

        $m->at('upper', 'Probability');
        $m->repeat(15, function () use ($m) {
            [$r, $b, $g] = [M::r(1, 9), M::r(1, 9), M::r(0, 6)];
            $total = $r + $b + $g;
            $colour = M::any(['red' => $r, 'blue' => $b] + ($g ? ['green' => $g] : []));
            $name = array_search($colour, ['red' => $r, 'blue' => $b, 'green' => $g], true);

            return $m->add("A bag has $r red, $b blue and $g green balls. One ball is picked at random. What is the probability that it is $name?", M::frac($colour, $total), [M::frac($total - $colour, $total), "1/$total", M::frac($colour, max(1, $total - $colour)), M::frac($colour + 1, $total + 1)]);
        });

        $m->at('upper', 'Coordinate geometry');
        $m->repeat(15, function () use ($m) {
            [$x1, $y1, $dx, $k] = [M::r(-6, 6), M::r(-6, 6), M::r(1, 5), M::r(-4, 4)];
            $x2 = $x1 + $dx;
            $y2 = $y1 + $k * $dx;

            return $m->num("Find the gradient of the line through ($x1, $y1) and ($x2, $y2).", $k, 'Gradient = change in y ÷ change in x.', '', [-$k, $dx, $k + 1]);
        });

        $m->at('upper', 'Logarithms');
        foreach ([2 => range(2, 10), 3 => range(2, 5), 5 => range(2, 4), 10 => range(1, 6)] as $base => $powers) {
            foreach ($powers as $power) {
                $m->num('Find log'.strtr((string) $base, ['0' => '₀', '1' => '₁', '2' => '₂', '3' => '₃', '5' => '₅']).' '.M::n($base ** $power).'.', $power, null, '', [$base ** $power / $base, $power + 1, $power * 2]);
            }
        }

        $m->at('upper', 'Trigonometry');
        $values = ['sin 30°' => '1/2', 'cos 60°' => '1/2', 'sin 90°' => '1', 'cos 0°' => '1', 'tan 45°' => '1', 'sin 0°' => '0', 'cos 90°' => '0', 'sin 60°' => '√3/2', 'cos 30°' => '√3/2', 'tan 60°' => '√3', 'tan 30°' => '1/√3', 'sin 45°' => '1/√2', 'cos 45°' => '1/√2'];
        foreach ($values as $angle => $value) {
            $m->pick("What is the exact value of $angle?", $value, ['1/2', '1', '0', '√3/2', '√3', '1/√3', '1/√2', '2']);
        }
        $m->repeat(10, function () use ($m) {
            [$a, $b, $c] = M::any([[3, 4, 5], [5, 12, 13], [8, 15, 17], [7, 24, 25]]);
            $f = M::any(['sin' => "$a/$c", 'cos' => "$b/$c", 'tan' => "$a/$b"]);
            $name = array_search($f, ['sin' => "$a/$c", 'cos' => "$b/$c", 'tan' => "$a/$b"], true);

            return $m->pick("In a right-angled triangle the side opposite angle θ is $a, the side next to it is $b and the hypotenuse is $c. What is $name θ?", $f, ["$a/$c", "$b/$c", "$a/$b", "$b/$a", "$c/$a"]);
        });
    }

    private static function advanced(M $m): void
    {
        $m->at('advanced', 'Differentiation');
        $m->repeat(25, function () use ($m) {
            [$a, $n, $b, $k] = [M::r(1, 6), M::r(2, 4), M::r(-9, 9), M::r(-3, 3)];
            $value = $a * $n * $k ** ($n - 1) + $b;

            return $m->num("If f(x) = {$a}x".M::sup($n).' '.M::signed($b)."x + 7, find f′($k).", $value, 'f′(x) = '.($a * $n).'x'.M::sup($n - 1).' '.M::signed($b).'.', '', [$a * $k ** $n + $b * $k + 7, $a * $n * $k ** $n + $b]);
        });
        foreach ([[3, 2], [5, 3], [2, 4], [4, 5], [7, 2], [6, 3], [-2, 3], [9, 4], [-5, 2], [8, 6], [3, 7], [-4, 5], [10, 3], [2, 8], [1, 9]] as [$a, $n]) {
            $right = ($a * $n).'x'.M::sup($n - 1);
            $m->add("Differentiate y = {$a}x".M::sup($n).' with respect to x.', $right, [($a * $n).'x'.M::sup($n), $a.'x'.M::sup($n - 1), ($a * ($n - 1)).'x'.M::sup($n - 1), ($a * $n).'x'.M::sup($n + 1)], 'd/dx (axⁿ) = naxⁿ⁻¹.');
        }

        $m->at('advanced', 'Integration');
        $m->repeat(20, function () use ($m) {
            [$a, $b, $k] = [2 * M::r(1, 5), M::r(-6, 9), M::r(1, 6)];
            $value = $a * $k * $k / 2 + $b * $k;

            return $m->num("Evaluate ∫₀^$k ({$a}x ".M::signed($b).') dx.', $value, 'The integral is '.($a / 2).'x² '.M::signed($b)."x, from 0 to $k.", '', [$a * $k + $b, $a * $k * $k + $b * $k]);
        });

        $m->at('advanced', 'Matrices');
        $m->repeat(20, function () use ($m) {
            [$a, $b, $c, $d] = [M::r(-6, 9), M::r(-6, 9), M::r(-6, 9), M::r(-6, 9)];

            return $m->num("Find the determinant of the matrix [$a $b; $c $d].", $a * $d - $b * $c, 'det = ad − bc.', '', [$a * $d + $b * $c, $a * $b - $c * $d, $b * $c - $a * $d]);
        });

        $m->at('advanced', 'Permutations and combinations');
        $m->repeat(15, function () use ($m) {
            [$n, $r] = [M::r(5, 12), M::r(2, 4)];
            $p = 1;
            for ($i = 0; $i < $r; $i++) {
                $p *= $n - $i;
            }
            $f = array_product(range(1, $r));

            return $m->num("In how many ways can $r learners be chosen from $n? (order does not matter)", $p / $f, "ⁿCᵣ = $n! ÷ ($r! × ".($n - $r).'!).', '', [$p, $n * $r]);
        });
        $m->repeat(10, function () use ($m) {
            [$n, $r] = [M::r(4, 9), M::r(2, 3)];
            $p = 1;
            for ($i = 0; $i < $r; $i++) {
                $p *= $n - $i;
            }

            return $m->num("In how many ways can $r different prizes be given to $r of $n learners?", $p, "ⁿPᵣ = $n! ÷ ".($n - $r).'!.', '', [$p / array_product(range(1, $r)), $n ** $r]);
        });

        $m->at('advanced', 'Complex numbers');
        $m->repeat(10, function () use ($m) {
            [$a, $b, $c] = M::any([[3, 4, 5], [5, 12, 13], [8, 15, 17], [6, 8, 10], [7, 24, 25], [9, 12, 15]]);
            $sa = M::any([1, -1]);

            return $m->num('Find the modulus of z = '.($sa * $a).' '.M::signed($b).'i.', $c, '|z| = √(a² + b²).', '', [$a + $b, $c * $c]);
        });

        $m->at('advanced', 'Series');
        $m->repeat(10, function () use ($m) {
            [$a, $r, $n] = [M::r(1, 5), M::r(2, 3), M::r(3, 7)];

            return $m->num("Find the sum of the first $n terms of the geometric series $a + ".($a * $r).' + '.($a * $r * $r).' + …', $a * ($r ** $n - 1) / ($r - 1), 'Sn = a(rⁿ − 1) ÷ (r − 1).', '', [$a * $r ** ($n - 1), $a * $r ** $n]);
        });
        $m->repeat(10, function () use ($m) {
            [$a, $r, $n] = [M::r(1, 6), M::r(2, 3), M::r(4, 8)];

            return $m->num("Find term number $n of the geometric progression $a, ".($a * $r).', '.($a * $r * $r).', …', $a * $r ** ($n - 1), 'Tn = arⁿ⁻¹.', '', [$a * $r ** $n, $a * $r * $n]);
        });

        $m->at('advanced', 'Logarithms');
        $m->repeat(10, function () use ($m) {
            [$b, $k] = [M::any([2, 3, 4, 5, 10]), M::r(2, 4)];

            return $m->num("Solve: log$b x = $k (base $b)", $b ** $k, "x = $b".M::sup($k).'.', '', [$b * $k, $k ** $b]);
        });

        $m->at('advanced', 'Turning points');
        $m->repeat(15, function () use ($m) {
            [$a, $h, $c] = [M::any([1, 2, 3, -1, -2]), M::r(-5, 5), M::r(-9, 9)];
            if ($h === 0) {
                return false;
            }
            $b = -2 * $a * $h;

            return $m->add("At what value of x does y = {$a}x² ".M::signed($b).'x '.M::signed($c).' have its turning point?', "x = $h", ['x = '.(-$h), 'x = '.($h + 1), "x = $b", "x = $c"], 'dy/dx = 0 when x = −b ÷ 2a.');
        });
    }

    private static function roman(int $number): string
    {
        $map = ['XC' => 90, 'L' => 50, 'XL' => 40, 'X' => 10, 'IX' => 9, 'V' => 5, 'IV' => 4, 'I' => 1];
        $out = '';
        foreach ($map as $letters => $value) {
            while ($number >= $value) {
                $out .= $letters;
                $number -= $value;
            }
        }

        return $out;
    }
}
