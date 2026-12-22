<?php

namespace App\Http\Controllers;

use App\Models\Attempt;
use App\Models\User;
use App\Support\Akili;
use App\Support\Ranking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function friends(Request $request): View
    {
        $user = $this->user();
        $search = trim((string) $request->query('q'));
        $found = $search === '' ? collect() : User::whereKeyNot($user->id)->where(fn ($q) => $q->where('username', 'like', mb_strtolower($search).'%')->orWhere('name', 'like', '%'.$search.'%'))->limit(20)->get();
        $classmates = $user->school ? User::whereKeyNot($user->id)->where('school', $user->school)->whereNotIn('id', $user->following()->pluck('users.id'))->limit(12)->get() : collect();

        return view('profiles.friends', ['following' => $user->following()->orderBy('name')->get(), 'found' => $found, 'search' => $search, 'classmates' => $classmates]);
    }

    public function show(User $user): View
    {
        $attempts = $user->attempts()->whereNotNull('finished_at')->latest('finished_at')->get(['id', 'code', 'subject', 'topic', 'mode', 'correct', 'answered', 'score', 'duration_ms', 'finished_at', 'questions', 'ranked']);
        $xp = (int) $attempts->sum('score');

        $bySubject = $attempts->groupBy('subject')->map(fn ($group) => [
            'games' => $group->count(),
            'percent' => (int) round(100 * $group->sum('correct') / max(1, $group->sum('answered'))),
        ])->sortByDesc('games');

        return view('profiles.show', [
            'person' => $user,
            'xp' => $xp,
            'level' => Akili::levelFromXp($xp),
            'recent' => $attempts->take(8),
            'bySubject' => $bySubject,
            'badges' => $this->badges($user, $attempts),
            'follows' => $this->user()->following()->whereKey($user->id)->exists(),
            'followers' => $user->followers()->count(),
        ]);
    }

    public function follow(User $user): RedirectResponse
    {
        abort_if($user->id === auth()->id(), 404);
        $this->user()->following()->toggle([$user->id]);

        return back();
    }

    /**
     * @param  \Illuminate\Support\Collection<int, Attempt>  $attempts
     * @return list<string>
     */
    private function badges(User $user, $attempts): array
    {
        $badges = [];
        $count = $attempts->count();
        if ($count >= 1) {
            $badges[] = 'first';
        }
        if ($count >= 10) {
            $badges[] = 'ten';
        }
        if ($count >= 50) {
            $badges[] = 'fifty';
        }
        if ($attempts->contains(fn ($attempt) => $attempt->mode !== 'blitz' && $attempt->answered >= 10 && $attempt->correct === $attempt->answered)) {
            $badges[] = 'perfect';
        }
        if ($attempts->contains(fn ($attempt) => $attempt->mode === 'blitz' && $attempt->correct >= 20)) {
            $badges[] = 'blitz20';
        }
        if (Akili::streak($attempts) >= 7) {
            $badges[] = 'streak7';
        }
        if (in_array($user->id, Ranking::champions(Akili::lastWeek()), true)) {
            $badges[] = 'winner';
        }

        return $badges;
    }
}
