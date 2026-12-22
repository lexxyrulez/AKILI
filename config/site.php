<?php

$akili = require __DIR__.'/akili.php';

return [
    'name' => 'Akili',
    'color' => '#3730a3',
    'tagline' => 'Play, learn and climb the ranks',
    'description' => 'Quiz games for NECTA, Cambridge and IB students: play alone or with your class, beat the clock, and be among the winners of the week.',
    'organisation' => null,
    'perks' => ['12 subjects for NECTA, Cambridge and IB', 'Weekly rankings and winners', 'Play live with your class and challenge friends'],
    'nav' => [
        ['dashboard', 'dashboard', '🏠', 'Home'],
        ['play.index', 'play.*', '🎮', 'Play'],
        ['ranks', ['ranks', 'winners'], '🏆', 'Ranks'],
        ['live.join', 'live.*', '📡', 'Live'],
        ['worksheets.index', 'worksheets.*', '📄', 'Worksheets'],
        ['friends', ['friends', 'profiles.*'], '👥', 'Friends'],
        ['account.edit', 'account.*', '👤', 'My account'],
    ],
    'words' => [
        $akili['bands'],
        array_merge(...array_map(fn (array $curriculum) => array_map(fn (array $level) => $level[0], $curriculum['levels']), array_values($akili['curricula']))),
        array_map(fn (array $subject) => $subject[0], $akili['subjects']),
        App\Support\Akili::BOARDS, App\Support\Akili::MODES, App\Support\Akili::BADGES,
        ['Everyone', 'Friends', 'My school'],
    ],
];
