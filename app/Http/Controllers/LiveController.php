<?php

namespace App\Http\Controllers;

use App\Models\LiveAnswer;
use App\Models\LiveGame;
use App\Models\LivePlayer;
use App\Models\Question;
use App\Support\Akili;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Class games: the host shows the questions, players answer on their phones. Pages ask the
 * server for the state every second or two, which works on any hosting without extra servers.
 */
class LiveController extends Controller
{
    public function join(Request $request): View
    {
        return view('live.join', ['pin' => $request->query('pin')]);
    }

    public function enter(Request $request): RedirectResponse
    {
        $data = $request->validate(['pin' => ['required', 'digits:6'], 'nickname' => [auth()->check() ? 'nullable' : 'required', 'string', 'min:2', 'max:20', 'regex:/^[\pL\pN _.-]+$/u']]);
        $game = LiveGame::where('pin', $data['pin'])->first();

        if (! $game || $game->status === 'finished') {
            return back()->withErrors(['pin' => __('No game is waiting with this PIN.')])->withInput();
        }
        if ($game->status !== 'lobby') {
            return back()->withErrors(['pin' => __('This game has already started.')])->withInput();
        }

        $nickname = trim($data['nickname'] ?? '') ?: (auth()->user()->username ?? 'player');
        if ($game->players()->where('nickname', $nickname)->exists() && ! $this->player($request, $game)) {
            $nickname = Str::limit($nickname, 16, '').random_int(10, 99);
        }

        $player = $this->player($request, $game) ?? $game->players()->create(['user_id' => auth()->id(), 'nickname' => $nickname, 'token' => Str::random(40)]);
        $request->session()->put("live.{$game->id}", $player->token);

        return redirect()->route('live.play', $game);
    }

    public function play(Request $request, LiveGame $liveGame): View|RedirectResponse
    {
        if (! $this->player($request, $liveGame)) {
            return redirect()->route('live.join', ['pin' => $liveGame->pin]);
        }

        return view('live.play', ['game' => $liveGame]);
    }

    public function create(): View
    {
        $band = $this->user()->band();

        return view('live.create', ['band' => $band, 'subjects' => Akili::subjectsFor($band), 'topics' => Question::where('band', $band)->select('subject', 'topic')->distinct()->orderBy('topic')->get()->groupBy('subject')]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'subject' => ['required', Rule::in(array_keys(config('akili.subjects')))],
            'band' => ['required', Rule::in(array_keys(config('akili.bands')))],
            'topic' => ['nullable', 'string', 'max:60'],
            'count' => ['required', 'integer', 'min:5', 'max:30'],
            'seconds' => ['required', 'integer', Rule::in([10, 15, 20, 30])],
        ]);
        $ids = Question::where('subject', $data['subject'])->where('band', $data['band'])
            ->when($data['topic'] ?? null, fn ($query, $topic) => $query->where('topic', $topic))
            ->inRandomOrder()->limit($data['count'])->pluck('id')->all();

        if ($ids === []) {
            return back()->withErrors(['subject' => __('There are no questions here yet.')])->withInput();
        }

        $game = new LiveGame($data + ['questions' => $ids]);
        $game->host_id = $this->user()->id;
        $game->save();

        return redirect()->route('live.host', $game);
    }

    public function host(LiveGame $liveGame): View
    {
        abort_unless($liveGame->host_id === auth()->id(), 404);

        return view('live.host', ['game' => $liveGame]);
    }

    /**
     * The host moves the game on: start, show the answer, next question, end.
     */
    public function next(LiveGame $liveGame): JsonResponse
    {
        abort_unless($liveGame->host_id === auth()->id(), 404);

        match ($liveGame->status) {
            'lobby' => $liveGame->update(['status' => 'question', 'current' => 0, 'question_at' => now()]),
            'question' => $liveGame->update(['status' => 'reveal']),
            'reveal' => $liveGame->current + 1 < count($liveGame->questions)
                ? $liveGame->update(['status' => 'question', 'current' => $liveGame->current + 1, 'question_at' => now()])
                : $liveGame->update(['status' => 'finished']),
            default => null,
        };

        return response()->json(['status' => $liveGame->status]);
    }

    public function state(Request $request, LiveGame $liveGame): JsonResponse
    {
        $player = $this->player($request, $liveGame);
        $isHost = auth()->id() === $liveGame->host_id;
        abort_unless($player || $isHost, 403);

        $liveGame->closeIfDone();
        $question = in_array($liveGame->status, ['question', 'reveal'], true) ? $liveGame->question() : null;
        $answers = $question ? LiveAnswer::whereIn('live_player_id', $liveGame->players()->select('id'))->where('question', $liveGame->current)->get() : collect();
        $mine = $player ? $answers->firstWhere('live_player_id', $player->id) : null;

        return response()->json([
            'status' => $liveGame->status,
            'current' => $liveGame->current,
            'total' => count($liveGame->questions),
            'seconds' => $liveGame->seconds,
            'remaining' => $liveGame->status === 'question' ? max(0, $liveGame->seconds * 1000 - $liveGame->elapsedMs()) : 0,
            'question' => $question ? ['text' => $question->text, 'options' => array_values($question->options)] : null,
            'answer' => $liveGame->status === 'reveal' || $liveGame->status === 'finished' ? $question?->answer : null,
            'explanation' => $liveGame->status === 'reveal' ? $question?->explanation : null,
            'counts' => $liveGame->status === 'reveal' ? collect(range(0, 3))->map(fn (int $i) => $answers->where('choice', $i)->count())->all() : null,
            'answered' => $answers->count(),
            'players' => $liveGame->players()->orderByDesc('score')->orderBy('id')->limit($isHost || $liveGame->status === 'finished' ? 50 : 5)->get(['nickname', 'score'])->toArray(),
            'playerCount' => $liveGame->players()->count(),
            'me' => $player ? ['nickname' => $player->nickname, 'score' => $player->score, 'answered' => (bool) $mine, 'correct' => $liveGame->status === 'reveal' ? (bool) $mine?->correct : null, 'points' => $liveGame->status === 'reveal' ? (int) $mine?->points : null,
                'rank' => $liveGame->players()->where('score', '>', $player->score)->count() + 1] : null,
        ]);
    }

    public function answer(Request $request, LiveGame $liveGame): JsonResponse
    {
        $player = $this->player($request, $liveGame);
        abort_unless($player, 403);
        $data = $request->validate(['choice' => ['required', 'integer', 'min:0', 'max:3'], 'question' => ['required', 'integer']]);

        return DB::transaction(function () use ($liveGame, $player, $data) {
            $game = LiveGame::lockForUpdate()->findOrFail($liveGame->id);
            if ($game->status !== 'question' || $data['question'] !== $game->current || $game->elapsedMs() > $game->seconds * 1000 + 500
                || $player->answers()->where('question', $game->current)->exists()) {
                return response()->json(['accepted' => false], 409);
            }
            $correct = $data['choice'] === $game->question()?->answer;
            // Up to 1,000 points: 500 for being right and up to 500 more for being quick.
            $points = $correct ? 500 + (int) round(500 * max(0, 1 - $game->elapsedMs() / ($game->seconds * 1000))) : 0;
            $player->answers()->create(['question' => $game->current, 'choice' => $data['choice'], 'correct' => $correct, 'points' => $points]);
            $player->increment('score', $points);

            return response()->json(['accepted' => true]);
        });
    }

    private function player(Request $request, LiveGame $game): ?LivePlayer
    {
        $token = $request->session()->get("live.{$game->id}");

        return $token ? $game->players()->where('token', $token)->first() : null;
    }
}
