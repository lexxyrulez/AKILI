<?php

namespace App\Support\Bank;

use App\Support\Bank\Maker as M;

class Computer
{
    public static function build(M $m): void
    {
        $m->at('primary', 'Computer basics');
        $input = ['keyboard', 'mouse', 'scanner', 'microphone', 'webcam', 'joystick', 'touchpad'];
        $output = ['monitor', 'printer', 'speaker', 'projector', 'headphones'];
        $m->group('Which of these is an input device?', 'Which of these is not an input device?', $input, $output);
        $m->group('Which of these is an output device?', '', $output, $input);
        $storage = ['flash disk', 'hard disk', 'memory card', 'DVD'];
        $m->group('Which of these is used to store files?', '', $storage, ['keyboard', 'mouse', 'speaker', 'monitor', 'microphone']);
        $basics = [
            ['Which part of a computer is called its brain?', 'the CPU', ['the monitor', 'the keyboard', 'the mouse']],
            ['What does CPU stand for?', 'Central Processing Unit', ['Computer Personal Unit', 'Central Printing Unit', 'Control Program Unit']],
            ['Which key makes a space between words?', 'space bar', ['Enter', 'Shift', 'Delete']],
            ['Which key starts a new line when typing?', 'Enter', ['Space bar', 'Tab', 'Esc']],
            ['Which key removes the letter to the left of the cursor?', 'Backspace', ['Delete', 'Enter', 'Shift']],
            ['Which key is held down to type one capital letter?', 'Shift', ['Caps Lock', 'Ctrl', 'Alt']],
            ['What do we call the programs on a computer?', 'software', ['hardware', 'firmware cables', 'peripherals']],
            ['What do we call the parts of a computer we can touch?', 'hardware', ['software', 'data', 'the internet']],
            ['Which of these connects computers all over the world?', 'the internet', ['a printer', 'a flash disk', 'a keyboard']],
            ['Which program is used to look at websites?', 'a web browser', ['a calculator', 'a word processor', 'a media player']],
            ['Which program is best for typing a letter?', 'a word processor', ['a spreadsheet', 'a web browser', 'a paint program']],
            ['Which program is best for tables of numbers and sums?', 'a spreadsheet', ['a word processor', 'a media player', 'a web browser']],
            ['Which program is best for making slides for a talk?', 'presentation software', ['a spreadsheet', 'an antivirus', 'a calculator']],
            ['What protects a computer from harmful programs?', 'antivirus software', ['a printer', 'a speaker', 'a word processor']],
            ['What is the safest kind of password?', 'a long mix of letters, numbers and symbols', ['your name', '123456', 'your date of birth']],
            ['What should you do if a stranger online asks for your home address?', 'not share it and tell a trusted adult', ['send it quickly', 'post it for everyone', 'send a photo of your house']],
            ['What is the small arrow on the screen moved by the mouse called?', 'the pointer', ['the icon', 'the window', 'the cursor key']],
            ['What is a small picture on the desktop that opens a program called?', 'an icon', ['a window', 'a folder', 'a pointer']],
            ['Which shortcut copies selected text?', 'Ctrl + C', ['Ctrl + V', 'Ctrl + X', 'Ctrl + Z']],
            ['Which shortcut pastes text?', 'Ctrl + V', ['Ctrl + C', 'Ctrl + P', 'Ctrl + S']],
            ['Which shortcut saves a document?', 'Ctrl + S', ['Ctrl + P', 'Ctrl + Z', 'Ctrl + A']],
            ['Which shortcut undoes the last action?', 'Ctrl + Z', ['Ctrl + Y', 'Ctrl + X', 'Ctrl + U']],
            ['Which shortcut prints a document?', 'Ctrl + P', ['Ctrl + S', 'Ctrl + C', 'Ctrl + N']],
            ['Which shortcut selects everything?', 'Ctrl + A', ['Ctrl + S', 'Ctrl + E', 'Ctrl + C']],
        ];
        foreach ($basics as [$text, $right, $wrong]) {
            $m->add($text, $right, $wrong);
        }
        $units = ['bits in 1 byte' => 8, 'bytes in 1 kilobyte (KB)' => 1024, 'kilobytes in 1 megabyte (MB)' => 1024, 'megabytes in 1 gigabyte (GB)' => 1024, 'gigabytes in 1 terabyte (TB)' => 1024];
        foreach ($units as $what => $value) {
            $m->num("How many $what are there?", $value, null, '', [$value === 8 ? 4 : 1000, $value === 8 ? 16 : 100, $value === 8 ? 10 : 512]);
        }

        $m->at('lower', 'Number systems');
        $m->repeat(45, function () use ($m) {
            $x = M::r(5, 255);

            return $m->add("Write $x in binary.", decbin($x), [decbin($x + 1), decbin($x - 1), decbin($x ^ 2), strrev(decbin($x)) === decbin($x) ? decbin($x + 2) : strrev(decbin($x))], 'Divide by 2 and read the remainders from bottom to top.');
        });
        $m->repeat(45, function () use ($m) {
            $x = M::r(5, 255);

            return $m->num('What is the binary number '.decbin($x).' in decimal?', $x, 'Add the place values 1, 2, 4, 8, 16, … where there is a 1.', '', [$x + 1, $x - 1, (int) decbin($x) % 1000]);
        });
        $m->repeat(15, function () use ($m) {
            [$mb, $unit] = [M::r(2, 64), M::any(['KB', 'MB'])];

            return $m->num("How many ".($unit === 'MB' ? 'KB' : 'bytes')." are in $mb $unit?", $mb * 1024, '1 '.$unit.' = 1,024 '.($unit === 'MB' ? 'KB' : 'bytes').'.', '', [$mb * 1000, $mb * 100, $mb * 8]);
        });
        $system = ['Windows', 'Linux', 'Android', 'macOS', 'iOS'];
        $apps = ['Microsoft Word', 'Excel', 'Google Chrome', 'WhatsApp', 'PowerPoint', 'VLC media player'];
        $m->group('Which of these is an operating system?', 'Which of these is not an operating system?', $system, $apps);
        $terms = ['RAM' => 'memory that loses its data when the power goes off', 'ROM' => 'memory that keeps its data without power', 'operating system' => 'software that controls the whole computer',
            'URL' => 'the address of a web page', 'email' => 'a message sent over the internet', 'virus' => 'a program that harms a computer', 'download' => 'copying a file from the internet to your device',
            'upload' => 'sending a file from your device to the internet', 'LAN' => 'a network in one building', 'WAN' => 'a network that covers a large area', 'router' => 'a device that sends data between networks',
            'byte' => 'a group of 8 bits'];
        $m->both($terms, 'What is %s?', 'What is the name for %s?');

        $m->at('upper', 'Number systems');
        $m->repeat(40, function () use ($m) {
            $x = M::r(16, 255);

            return $m->add("Write $x in hexadecimal.", strtoupper(dechex($x)), [strtoupper(dechex($x + 1)), strtoupper(dechex($x - 1)), strtoupper(dechex($x + 16)), (string) $x], 'Divide by 16: the digits 10–15 are A–F.');
        });
        $m->repeat(40, function () use ($m) {
            $x = M::r(16, 255);

            return $m->num('What is the hexadecimal number '.strtoupper(dechex($x)).' in decimal?', $x, null, '', [$x + 16, $x - 1, (int) preg_replace('/\D/', '', dechex($x)) ?: $x + 2]);
        });
        $m->repeat(15, function () use ($m) {
            [$a, $b] = [M::r(3, 60), M::r(3, 60)];

            return $m->add('Add the binary numbers '.decbin($a).' + '.decbin($b).'.', decbin($a + $b), [decbin($a + $b + 1), decbin($a + $b - 1), decbin($a + $b + 2), decbin($a ^ $b), decbin($a | $b)]);
        });
        $gates = ['AND' => '0001', 'OR' => '0111', 'XOR' => '0110', 'NAND' => '1110', 'NOR' => '1000', 'XNOR' => '1001'];
        foreach ($gates as $gate => $column) {
            $m->pick("For the inputs AB = 00, 01, 10, 11, what is the output of a $gate gate?", $column, array_values($gates));
            $m->pick("Which logic gate gives the outputs $column for the inputs AB = 00, 01, 10, 11?", $gate, array_keys($gates));
        }
        $python = [];
        foreach (range(1, 80) as $i) {
            [$a, $b] = [M::r(7, 60), M::r(2, 9)];
            $python[] = match ($i % 5) {
                0 => ["print($a // $b)", intdiv($a, $b), [round($a / $b, 2), $a % $b, intdiv($a, $b) + 1, intdiv($a, $b) - 1, $a * $b]],
                1 => ["print($a % $b)", $a % $b, [intdiv($a, $b), $b, ($a % $b) + 1, ($a % $b) + 2, $a]],
                2 => ["print($b ** 2)", $b ** 2, [$b * 2, $b + 2, 2 ** $b, $b ** 3, $b * $b + 1, $b * $b + 2, $b * 10 + 2]],
                3 => ["print(len(\"".substr('akili-quiz-for-students', 0, $b)."\"))", $b, [$b + 1, $b - 1, $b + 2]],
                default => ["x = $a\nx = x + $b\nprint(x)", $a + $b, [$a, $b, $a * $b, $a + $b + 1]],
            };
        }
        foreach ($python as [$code, $right, $wrong]) {
            $m->add("What does this Python code print?\n$code", M::n($right), array_map(fn ($w) => M::n(is_float($w) ? round($w, 2) : $w), $wrong));
        }
        $words = ['Akili', 'Tanzania', 'Python', 'Kilimanjaro', 'Dodoma'];
        foreach ($words as $word) {
            $m->add("What does print(\"$word\"[0]) show?", $word[0], [$word[1], substr($word, -1), (string) strlen($word), strtolower($word[0]), '0']);
            $m->add("What does print(\"$word\".upper()) show?", strtoupper($word), [strtolower($word), $word, strrev(strtoupper($word)), strtoupper(substr($word, 0, -1))]);
            $m->add("What does print(\"$word\"[1:3]) show?", substr($word, 1, 2), [substr($word, 0, 3), substr($word, 1, 3), substr($word, 0, 2)]);
        }

        $m->at('advanced', 'Data representation');
        $m->repeat(40, function () use ($m) {
            $x = M::r(1, 127);
            $twos = str_pad(decbin(256 - $x), 8, '0', STR_PAD_LEFT);

            return $m->add("What is −$x in 8-bit two's complement?", $twos, [str_pad(decbin($x), 8, '0', STR_PAD_LEFT), '1'.substr(str_pad(decbin($x), 8, '0', STR_PAD_LEFT), 1), str_pad(decbin(255 - $x), 8, '0', STR_PAD_LEFT)], 'Flip the bits of '.$x.' and add 1.');
        });
        $m->repeat(15, function () use ($m) {
            [$w, $h, $bits] = [M::any([100, 200, 256, 400, 640, 800]), M::any([100, 200, 256, 480, 600]), M::any([1, 8, 24])];

            return $m->num("An image is $w × $h pixels with $bits bits for each pixel. How many bytes does it need (no compression)?", $w * $h * $bits / 8, 'Size = width × height × bits ÷ 8.', ' bytes', [$w * $h * $bits, $w * $h, $w * $h * $bits / 1024]);
        });
        $m->repeat(15, function () use ($m) {
            [$mb, $speed] = [M::any([10, 20, 50, 100, 200, 500]), M::any([1, 2, 5, 10, 20])];

            return $m->num("How many seconds does it take to send a $mb MB file at $speed MB per second?", $mb / $speed, null, ' s', [$mb * $speed, $mb / $speed * 8]);
        });
        $m->repeat(30, function () use ($m) {
            $x = M::r(8, 255);

            return $m->add("Write $x in octal (base 8).", decoct($x), [decoct($x + 1), decoct($x - 1), (string) $x, decoct($x + 8)]);
        });
        $advanced = [
            'algorithm' => 'a step-by-step set of instructions to solve a problem', 'compiler' => 'a program that translates a whole program into machine code at once',
            'interpreter' => 'a program that translates and runs code one line at a time', 'primary key' => 'a field that uniquely identifies each record in a table',
            'foreign key' => 'a field that links to the primary key of another table', 'IP address' => 'a number that identifies a device on a network', 'protocol' => 'a set of rules for communication between devices',
            'encryption' => 'scrambling data so only the right person can read it', 'firewall' => 'a system that blocks unwanted network traffic', 'phishing' => 'tricking people into giving passwords with fake messages',
            'recursion' => 'a function that calls itself', 'array' => 'a list of items of the same type stored under one name', 'bug' => 'an error in a program', 'cache' => 'small fast memory that keeps data used often',
        ];
        $m->both($advanced, 'What is a %s?', 'What is the name for %s?');
        $sql = [
            ['Which SQL command gets data from a table?', 'SELECT', ['INSERT', 'UPDATE', 'DELETE']],
            ['Which SQL command adds a new row?', 'INSERT', ['SELECT', 'UPDATE', 'CREATE']],
            ['Which SQL command changes data in existing rows?', 'UPDATE', ['INSERT', 'ALTER', 'SELECT']],
            ['Which SQL command removes rows?', 'DELETE', ['DROP', 'REMOVE', 'SELECT']],
            ['Which SQL keyword picks only rows that match a condition?', 'WHERE', ['ORDER BY', 'FROM', 'GROUP BY']],
            ['Which SQL keyword sorts the results?', 'ORDER BY', ['WHERE', 'GROUP BY', 'SORT']],
            ['How many searches does binary search need at most for 1,024 sorted items?', '10', ['1,024', '512', '100']],
            ['Which search works only on a sorted list?', 'binary search', ['linear search', 'random search', 'bubble search']],
            ['Which data structure is first in, first out?', 'queue', ['stack', 'tree', 'array']],
            ['Which data structure is last in, first out?', 'stack', ['queue', 'list', 'graph']],
            ['How many different values can 8 bits store?', '256', ['8', '255', '128']],
            ['What is the largest number 8 unsigned bits can store?', '255', ['256', '128', '127']],
            ['How many bits is an IPv4 address?', '32', ['64', '128', '16']],
            ['How many bits is an IPv6 address?', '128', ['32', '64', '256']],
            ['Which layer of the OSI model is at the top?', 'Application', ['Physical', 'Network', 'Transport']],
            ['How many layers does the OSI model have?', '7', ['4', '5', '6']],
        ];
        foreach ($sql as [$text, $right, $wrong]) {
            $m->add($text, $right, $wrong);
        }
    }
}
