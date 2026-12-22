<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\Akili;
use App\Support\Ranking;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RankController extends Controller
{
    public function index(Request $request): View
    {
        $user = $this->user();
        $filters = $request->validate([
            'board' => ['nullable', Rule::in(array_keys(Akili::BOARDS))],
            'subject' => ['nullable', Rule::in(array_keys(config('akili.subjects')))],
            'band' => ['nullable', Rule::in(array_keys(config('akili.bands')))],
            'scope' => ['nullable', Rule::in(['all', 'friends', 'school'])],
            'week' => ['nullable', Rule::in(['this', 'last'])],
        ]);
        $board = $filters['board'] ?? 'score';
        $scope = $filters['scope'] ?? 'all';
        $band = $filters['band'] ?? $user->band();
        $week = ($filters['week'] ?? 'this') === 'last' ? Akili::lastWeek() : Akili::week();

        $rows = Ranking::board($board, $week, [
            'subject' => $filters['subject'] ?? null,
            'band' => $band,
            'users' => $scope === 'friends' ? [...$user->following()->pluck('users.id')->all(), $user->id] : null,
            'school' => $scope === 'school' ? ($user->school ?? '—') : null,
        ]);

        return view('ranks.index', compact('rows', 'board', 'scope', 'band', 'filters') + ['me' => $user]);
    }

    public function winners(): View
    {
        $week = Akili::lastWeek();
        $winners = Ranking::winners($week);

        return view('ranks.winners', ['winners' => $winners, 'week' => $week, 'users' => User::whereIn('id', collect($winners)->flatten(2)->pluck('user_id')->unique())->get()->keyBy('id')]);
    }
}
