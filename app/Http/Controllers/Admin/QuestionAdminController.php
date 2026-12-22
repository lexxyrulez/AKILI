<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class QuestionAdminController extends Controller
{
    public function index(Request $request): View
    {
        $subject = array_key_exists((string) $request->query('subject'), config('akili.subjects')) ? $request->query('subject') : null;
        $band = array_key_exists((string) $request->query('band'), config('akili.bands')) ? $request->query('band') : null;
        $search = trim((string) $request->query('q'));

        return view('admin.questions', [
            'questions' => Question::when($subject, fn ($q) => $q->where('subject', $subject))->when($band, fn ($q) => $q->where('band', $band))
                ->when($search !== '', fn ($q) => $q->where(fn ($inner) => $inner->where('text', 'like', '%'.$search.'%')->orWhere('topic', 'like', '%'.$search.'%')))
                ->orderByDesc('id')->paginate(40)->withQueryString(),
            'counts' => Question::selectRaw('subject, band, count(*) as total')->groupBy('subject', 'band')->get()->groupBy('subject'),
            'subject' => $subject, 'band' => $band, 'search' => $search,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Question::create($this->validated($request));

        return back()->with('status', __('The question is added.'));
    }

    public function edit(Question $question): View
    {
        return view('admin.question-edit', ['question' => $question]);
    }

    public function update(Request $request, Question $question): RedirectResponse
    {
        $question->update($this->validated($request));

        return redirect()->route('admin.questions.index', ['subject' => $question->subject])->with('status', __('Saved.'));
    }

    public function destroy(Question $question): RedirectResponse
    {
        $question->delete();

        return back()->with('status', __('Deleted.'));
    }

    /**
     * subject | band | topic | question | A | B | C | D | right letter | explanation (optional)
     */
    public function import(Request $request): RedirectResponse
    {
        $request->validate(['lines' => ['required', 'string', 'max:300000']]);
        $added = 0;
        $skipped = [];
        foreach (preg_split('/\R/', $request->input('lines')) as $number => $line) {
            if (trim($line) === '') {
                continue;
            }
            $p = array_map('trim', explode('|', $line));
            $answer = strpos('ABCD', strtoupper($p[8] ?? '')) ;
            if (count($p) < 9 || ! array_key_exists($p[0], config('akili.subjects')) || ! array_key_exists($p[1], config('akili.bands')) || $p[2] === '' || $p[3] === ''
                || $answer === false || strlen($p[8]) !== 1 || in_array('', array_slice($p, 4, 4), true) || count(array_unique(array_slice($p, 4, 4))) < 4) {
                $skipped[] = $number + 1;

                continue;
            }
            Question::create(['subject' => $p[0], 'band' => $p[1], 'topic' => mb_substr($p[2], 0, 60), 'text' => $p[3], 'options' => array_slice($p, 4, 4), 'answer' => $answer, 'explanation' => isset($p[9]) && $p[9] !== '' ? mb_substr($p[9], 0, 500) : null]);
            $added++;
        }

        return back()->with('status', __(':count questions added.', ['count' => $added]).($skipped ? ' '.__('Lines not understood: :lines', ['lines' => implode(', ', array_slice($skipped, 0, 30))]) : ''));
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'subject' => ['required', Rule::in(array_keys(config('akili.subjects')))],
            'band' => ['required', Rule::in(array_keys(config('akili.bands')))],
            'topic' => ['required', 'string', 'max:60'],
            'text' => ['required', 'string', 'max:2000'],
            'options' => ['required', 'array', 'size:4'],
            'options.*' => ['required', 'string', 'max:300', 'distinct'],
            'answer' => ['required', 'integer', 'min:0', 'max:3'],
            'explanation' => ['nullable', 'string', 'max:500'],
        ]);
        $data['options'] = array_values($data['options']);

        return $data;
    }
}
