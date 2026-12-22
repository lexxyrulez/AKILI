<?php

namespace App\Support;

use App\Models\Attempt;
use App\Models\LiveGame;
use App\Models\Question;
use App\Models\User;

class Totals
{
    /**
     * Numbers for the admin page.
     *
     * @return array<string, int>
     */
    public static function all(): array
    {
        return [
            'Students' => User::count(),
            'Questions' => Question::count(),
            'Games this week' => Attempt::where('week', Akili::week())->whereNotNull('finished_at')->count(),
            'Live games' => LiveGame::count(),
        ];
    }
}
