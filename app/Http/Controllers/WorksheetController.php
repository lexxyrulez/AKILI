<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Support\Akili;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WorksheetController extends Controller
{
    public function index(): View
    {
        $band = $this->user()->band();

        return view('worksheets.index', ['band' => $band, 'topics' => Question::select('subject', 'band', 'topic')->distinct()->orderBy('topic')->get()->groupBy(fn ($row) => $row->subject.'|'.$row->band)]);
    }

    public function show(Request $request): View
    {
        $data = $request->validate([
            'subject' => ['required', Rule::in(array_keys(config('akili.subjects')))],
            'band' => ['required', Rule::in(array_keys(config('akili.bands')))],
            'topic' => ['nullable', 'string', 'max:60'],
            'count' => ['required', 'integer', 'min:5', 'max:60'],
            'seed' => ['nullable', 'integer', 'min:1', 'max:999999'],
            'title' => ['nullable', 'string', 'max:120'],
        ]);
        $seed = $data['seed'] ?? random_int(1, 999999);

        $ids = Question::where('subject', $data['subject'])->where('band', $data['band'])
            ->when($data['topic'] ?? null, fn ($query, $topic) => $query->where('topic', $topic))
            ->orderBy('id')->pluck('id')->all();
        // The seed is in the address, so the same worksheet can be printed again or shared.
        mt_srand($seed);
        shuffle($ids);
        mt_srand();
        $picked = array_slice($ids, 0, $data['count']);
        $questions = Question::whereIn('id', $picked)->get()->sortBy(fn ($question) => array_search($question->id, $picked, true))->values();

        return view('worksheets.show', $data + ['seed' => $seed, 'questions' => $questions, 'subjectName' => __(Akili::subjectNames()[$data['subject']])]);
    }
}
