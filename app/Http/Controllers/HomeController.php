<?php

namespace App\Http\Controllers;

use App\Models\Attempt;
use App\Models\Question;
use App\Models\User;
use App\Support\Akili;
use App\Support\Ranking;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function welcome(): View|RedirectResponse
    {
        if (auth()->check()) {
            return redirect()->route('dashboard');
        }

        return view('welcome', [
            'questions' => Question::count(),
            'players' => User::count(),
            'games' => Attempt::whereNotNull('finished_at')->count(),
        ]);
    }

    public function dashboard(): View
    {
        $user = $this->user();
        $recent = $user->attempts()->whereNotNull('finished_at')->latest('finished_at')->limit(60)->get();
        $xp = $user->xp();
        $level = Akili::levelFromXp($xp);
        $friends = $user->following()->pluck('users.id');

        $played = $user->attempts()->where('week', Akili::week())->where('ranked', true)->whereNotNull('finished_at')->pluck('score', 'subject');

        return view('dashboard', [
            'user' => $user,
            'xp' => $xp,
            'level' => $level,
            'range' => Akili::levelRange($level),
            'streak' => Akili::streak($recent),
            'recent' => $recent->take(5),
            'subjects' => Akili::subjectsFor($user->band()),
            'weeklyPlayed' => $played,
            'feed' => Attempt::with('user')->whereIn('user_id', $friends)->whereNotNull('finished_at')->latest('finished_at')->limit(8)->get(),
            'champions' => User::whereIn('id', Ranking::champions(Akili::lastWeek()))->limit(12)->get(),
        ]);
    }
}
