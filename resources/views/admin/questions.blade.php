@extends('layouts.app')

@section('title', __('Questions'))

@section('content')
    <x-heading :title="'❓ '.__('Questions')" :back="route('admin.index')" :backText="__('Admin')" />
    <section class="card table-wrap">
        <table class="table">
            <thead><tr><th>{{ __('Subject') }}</th>@foreach (config('akili.bands') as $label)<th class="num">{{ __($label) }}</th>@endforeach</tr></thead>
            <tbody>
                @foreach (\App\Support\Akili::subjectNames() as $key => $label)
                    <tr><td>{{ config('akili.subjects.'.$key.'.1') }} {{ __($label) }}</td>@foreach (array_keys(config('akili.bands')) as $b)<td class="num">{{ optional(($counts[$key] ?? collect())->firstWhere('band', $b))->total ?? 0 }}</td>@endforeach</tr>
                @endforeach
            </tbody>
        </table>
    </section>
    <details class="card add-card" @if ($errors->any()) open @endif>
        <summary>➕ {{ __('Add a question') }}</summary>
        <form method="post" action="{{ route('admin.questions.store') }}" class="form-stack">@csrf @include('admin.question-form', ['question' => null])<button class="button button-primary" type="submit">{{ __('Add') }}</button></form>
    </details>
    <details class="card add-card">
        <summary>📋 {{ __('Paste many questions') }}</summary>
        <form method="post" action="{{ route('admin.questions.import') }}" class="form-stack">
            @csrf
            <x-field name="lines" type="textarea" rows="8" :label="__('One question on each line')" :hint="'subject | band | topic | question | A | B | C | D | A/B/C/D | explanation'" placeholder="physics | lower | Forces | What is the unit of force? | Newton | Joule | Watt | Pascal | A | Force is measured in newtons." required />
            <button class="button button-primary" type="submit">{{ __('Add them') }}</button>
        </form>
    </details>
    <form class="filter-bar" method="get">
        <select name="subject" onchange="this.form.submit()"><option value="">{{ __('All subjects') }}</option>@foreach (\App\Support\Akili::subjectNames() as $key => $label)<option value="{{ $key }}" @selected($subject === $key)>{{ __($label) }}</option>@endforeach</select>
        <select name="band" onchange="this.form.submit()"><option value="">{{ __('Every level') }}</option>@foreach (config('akili.bands') as $key => $label)<option value="{{ $key }}" @selected($band === $key)>{{ __($label) }}</option>@endforeach</select>
        <input class="search-inline" type="search" name="q" value="{{ $search }}" placeholder="{{ __('Search') }}">
    </form>
    <section class="card">
        @foreach ($questions as $question)
            <div class="list-row wrap">
                <span class="row-text"><strong>{{ \Illuminate\Support\Str::limit($question->text, 120) }}</strong><small>{{ __(\App\Support\Akili::subjectNames()[$question->subject]) }} · {{ __(config('akili.bands.'.$question->band)) }} · {{ $question->topic }} · ✅ {{ $question->options[$question->answer] ?? '' }}</small></span>
                <a class="icon-button" href="{{ route('admin.questions.edit', $question) }}" aria-label="{{ __('Edit') }}">✏️</a>
                <x-delete :action="route('admin.questions.destroy', $question)" :confirm="__('Delete this question?')" />
            </div>
        @endforeach
    </section>
    {{ $questions->links() }}
@endsection
