<?php

namespace App\Http\Controllers;

use App\Models\Attempt;
use App\Models\Question;
use App\Support\Akili;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PlayController extends Controller
{
    public function index(): View
    {
        $band = $this->user()->band();

        return view('play.index', ['band' => $band, 'subjects' => Akili::subjectsFor($band), 'counts' => Question::where('band', $band)->selectRaw('subject, count(*) as total')->groupBy('subject')->pluck('total', 'subject')]);
    }

    public function subject(Request $request, string $subject): View
    {
        abort_unless(array_key_exists($subject, config('akili.subjects')), 404);
        $band = array_key_exists((string) $request->query('band'), config('akili.bands')) ? $request->query('band') : $this->user()->band();
        $topics = Question::where('subject', $subject)->where('band', $band)->selectRaw('topic, count(*) as total')->groupBy('topic')->orderBy('topic')->pluck('total', 'topic');

        $weekly = $this->user()->attempts()->where('week', Akili::week())->where('subject', $subject)->where('band', $band)->where('ranked', true)->first();

        return view('play.subject', compact('subject', 'band', 'topics', 'weekly'));
    }

    public function start(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'subject' => ['required', Rule::in(array_keys(config('akili.subjects')))],
            'band' => ['required', Rule::in(array_keys(config('akili.bands')))],
            'topic' => ['nullable', 'string', 'max:60'],
            'mode' => ['required', Rule::in(['classic', 'blitz'])],
            'count' => ['nullable', 'integer', Rule::in([10, 20, 30])],
        ]);

        $count = $data['mode'] === 'blitz' ? 60 : ($data['count'] ?? 10);
        $ids = Question::where('subject', $data['subject'])->where('band', $data['band'])
            ->when($data['topic'] ?? null, fn ($query, $topic) => $query->where('topic', $topic))
            ->inRandomOrder()->limit($count)->pluck('id')->all();

        if ($ids === []) {
            return back()->withErrors(['subject' => __('There are no questions here yet.')]);
        }

        // Beat the clock is ranked every week too: the best minute counts.
        $attempt = $this->user()->attempts()->create($data + ['questions' => $ids, 'week' => $data['mode'] === 'blitz' && empty($data['topic']) ? Akili::week() : null]);

        return redirect()->route('play.show', $attempt);
    }

    public function weekly(string $subject): RedirectResponse
    {
        abort_unless(array_key_exists($subject, config('akili.subjects')), 404);
        $user = $this->user();
        $band = $user->band();
        $ids = Akili::weeklyQuestions($subject, $band);
        abort_if($ids === [], 404);

        // Only the first try of the week counts in the rankings; more tries are for practice.
        $ranked = ! $user->attempts()->where('week', Akili::week())->where('subject', $subject)->where('band', $band)->where('ranked', true)->exists();
        $attempt = $user->attempts()->create(['subject' => $subject, 'band' => $band, 'mode' => 'weekly', 'questions' => $ids, 'ranked' => $ranked, 'week' => $ranked ? Akili::week() : null]);

        return redirect()->route('play.show', $attempt);
    }

    public function show(Attempt $attempt): View|RedirectResponse
    {
        $this->ensureOwns($attempt);
        if ($attempt->isOver()) {
            return redirect()->route('play.result', $attempt);
        }

        return view('play.show', [
            'attempt' => $attempt,
            'questions' => $attempt->questionList()->map->forPlayer()->values(),
            'remainingMs' => $attempt->mode === 'blitz' ? max(0, $attempt->seconds() * 1000 - (int) $attempt->created_at->diffInMilliseconds(now())) : null,
        ]);
    }

    /**
     * Answers come one at a time and are checked here, so the page never holds the right answers.
     * Time is measured by the server from the previous answer.
     */
    public function answer(Request $request, Attempt $attempt): JsonResponse
    {
        $this->ensureOwns($attempt);
        $data = $request->validate(['index' => ['required', 'integer', 'min:0'], 'choice' => ['nullable', 'integer', 'min:0', 'max:3']]);

        return DB::transaction(function () use ($attempt, $data) {
            $attempt = Attempt::lockForUpdate()->findOrFail($attempt->id);
            if ($attempt->isOver() || $data['index'] !== $attempt->answered) {
                return response()->json(['over' => $attempt->isOver(), 'expected' => $attempt->answered], 409);
            }

            $question = Question::findOrFail($attempt->questions[$data['index']]);
            $limit = $attempt->seconds() * 1000;
            $ms = min((int) $attempt->last_at->diffInMilliseconds(now()), $attempt->mode === 'blitz' ? $limit : $limit + 1500);
            $late = $attempt->mode !== 'blitz' && $ms > $limit;
            $correct = ! $late && $data['choice'] !== null && $data['choice'] === $question->answer;
            $points = $attempt->mode === 'blitz' ? ($correct ? 100 : 0) : Akili::points($correct, $ms, $attempt->seconds());

            $answers = $attempt->answers ?? [];
            $answers[] = ['c' => $data['choice'], 'ok' => $correct, 'ms' => $ms];
            $attempt->forceFill([
                'answers' => $answers,
                'answered' => $attempt->answered + 1,
                'correct' => $attempt->correct + ($correct ? 1 : 0),
                'score' => $attempt->score + $points,
                'duration_ms' => $attempt->duration_ms + $ms,
                'last_at' => now(),
            ]);
            if ($attempt->isOver()) {
                $attempt->finished_at = now();
            }
            $attempt->save();

            return response()->json(['correct' => $correct, 'answer' => $question->answer, 'explanation' => $question->explanation, 'points' => $points, 'score' => $attempt->score, 'over' => $attempt->finished_at !== null]);
        });
    }

    public function finish(Attempt $attempt): RedirectResponse
    {
        $this->ensureOwns($attempt);
        if ($attempt->finished_at === null && ($attempt->isOver() || $attempt->mode === 'blitz')) {
            $attempt->update(['finished_at' => now()]);
        }

        return redirect()->route('play.result', $attempt);
    }

    public function result(Attempt $attempt): View|RedirectResponse
    {
        $this->ensureOwns($attempt);
        if ($attempt->finished_at === null) {
            if (! $attempt->isOver()) {
                return redirect()->route('play.show', $attempt);
            }
            $attempt->update(['finished_at' => now()]);
        }

        $questions = $attempt->questionList()->take($attempt->answered);

        return view('play.result', [
            'attempt' => $attempt->load(['original.user', 'rivals.user']),
            'questions' => $questions,
            'answers' => $attempt->answers ?? [],
        ]);
    }

    public function duel(Attempt $attempt): View
    {
        abort_if($attempt->finished_at === null || $attempt->mode === 'blitz', 404);
        $original = $attempt->duel_of ? $attempt->original : $attempt;
        $mine = $original->rivals()->where('user_id', auth()->id())->whereNotNull('finished_at')->first();

        return view('play.duel', ['original' => $original->load('user'), 'mine' => $mine, 'isMine' => $original->user_id === auth()->id()]);
    }

    public function acceptDuel(Attempt $attempt): RedirectResponse
    {
        $original = $attempt->duel_of ? $attempt->original : $attempt;
        abort_if($original->finished_at === null || $original->user_id === auth()->id(), 404);

        $existing = $original->rivals()->where('user_id', auth()->id())->first();
        if ($existing) {
            return redirect()->route($existing->finished_at ? 'play.result' : 'play.show', $existing);
        }

        $duel = $this->user()->attempts()->create(['subject' => $original->subject, 'topic' => $original->topic, 'band' => $original->band, 'mode' => 'duel', 'questions' => $original->questions, 'duel_of' => $original->id]);

        return redirect()->route('play.show', $duel);
    }
}
