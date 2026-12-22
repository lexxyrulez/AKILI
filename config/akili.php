<?php

return [
    // Every class of every syllabus points to one of four bands of questions.
    'curricula' => [
        'necta' => ['name' => 'NECTA (Tanzania)', 'levels' => [
            'std4' => ['Standard 4', 'primary'], 'std5' => ['Standard 5', 'primary'], 'std6' => ['Standard 6', 'primary'], 'std7' => ['Standard 7', 'primary'],
            'form1' => ['Form 1', 'lower'], 'form2' => ['Form 2', 'lower'], 'form3' => ['Form 3', 'upper'], 'form4' => ['Form 4', 'upper'],
            'form5' => ['Form 5', 'advanced'], 'form6' => ['Form 6', 'advanced'],
        ]],
        'cambridge' => ['name' => 'Cambridge', 'levels' => [
            'cam_primary' => ['Cambridge Primary', 'primary'], 'cam_lower' => ['Cambridge Lower Secondary', 'lower'],
            'igcse' => ['IGCSE', 'upper'], 'alevel' => ['AS and A Level', 'advanced'],
        ]],
        'ib' => ['name' => 'IB', 'levels' => [
            'pyp' => ['IB Primary Years (PYP)', 'primary'], 'myp_lower' => ['IB Middle Years 1 to 3', 'lower'],
            'myp_upper' => ['IB Middle Years 4 and 5', 'upper'], 'dp' => ['IB Diploma (DP)', 'advanced'],
        ]],
    ],
    'bands' => ['primary' => 'Primary', 'lower' => 'Lower secondary', 'upper' => 'Upper secondary', 'advanced' => 'Advanced'],
    'subjects' => [
        'mathematics' => ['Mathematics', '➗', '#4f46e5'],
        'english' => ['English', '📘', '#0ea5e9'],
        'kiswahili' => ['Kiswahili', '🗣️', '#16a34a'],
        'biology' => ['Biology', '🧬', '#22c55e'],
        'chemistry' => ['Chemistry', '⚗️', '#a855f7'],
        'physics' => ['Physics', '⚡', '#f59e0b'],
        'geography' => ['Geography', '🌍', '#14b8a6'],
        'history' => ['History', '🏛️', '#b45309'],
        'civics' => ['Civics', '⚖️', '#64748b'],
        'computer' => ['Computer Science', '💻', '#0f172a'],
        'business' => ['Business and Commerce', '💼', '#be123c'],
        'science' => ['General Science', '🔬', '#0891b2'],
    ],
    'classic_seconds' => 20,
    'blitz_seconds' => 60,
    'weekly_questions' => 10,
];
