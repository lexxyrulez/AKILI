@extends('layouts.app')

@php([$label, $emoji, $color] = config('akili.subjects.'.$subject))
@section('title', __($label))

@section('content')
    <x-heading :title="$emoji.' '.__($label)" :back="route('play.index')" :backText="__('Subjects')" />
    <nav class="pills filter-bar">
        @foreach (config('akili.bands') as $key => $name)
            <a class="pill {{ $band === $key ? 'active' : '' }}" href="{{ route('play.subject', [$subject, 'band' => $key]) }}">{{ __($name) }}</a>
        @endforeach
    </nav>
    @error('subject')<div class="notice notice-error">{{ $message }}</div>@enderror

    @if ($band === auth()->user()->band())
        <section class="ak-weekly" style="--c: {{ $color }}">
            <div><p class="ak-chip">🏆 {{ __('Weekly challenge') }}</p><h2>{{ __(':count questions, the same for everyone', ['count' => config('akili.weekly_questions')]) }}</h2>
                <p>{{ $weekly ? __('You played it: :correct right, :score points. More tries are practice and do not change your rank.', ['correct' => $weekly->correct, 'score' => number_format($weekly->score)]) : __('Only your first try counts. Be fast and right!') }}</p></div>
            <form method="post" action="{{ route('play.weekly', $subject) }}">@csrf<button class="button button-big ak-white" type="submit">{{ $weekly ? '🔁 '.__('Practise it') : '🚀 '.__('Play now') }}</button></form>
        </section>
    @endif

    <form method="post" action="{{ route('play.start') }}" class="card form-stack ak-setup">
        @csrf
        <input type="hidden" name="subject" value="{{ $subject }}"><input type="hidden" name="band" value="{{ $band }}">
        <h2>{{ __('Practice') }}</h2>
        <div class="ak-choice-row">
            <label class="ak-choice"><input type="radio" name="mode" value="classic" checked><span><b>🎯</b>{{ __('Classic') }}<small>{{ __('20 seconds a question') }}</small></span></label>
            <label class="ak-choice"><input type="radio" name="mode" value="blitz"><span><b>⏱️</b>{{ __('Beat the clock') }}<small>{{ __('60 seconds, as many as you can') }}</small></span></label>
        </div>
        <div class="form-row">
            <label>{{ __('Topic') }}
                <select name="topic"><option value="">{{ __('The whole subject') }}</option>@foreach ($topics as $topic => $total)<option value="{{ $topic }}">{{ $topic }} ({{ $total }})</option>@endforeach</select>
            </label>
            <label>{{ __('Questions') }}
                <select name="count">@foreach ([10, 20, 30] as $n)<option value="{{ $n }}">{{ $n }}</option>@endforeach</select>
            </label>
        </div>
        <button class="button button-primary button-big" type="submit">▶️ {{ __('Start') }}</button>
    </form>
@endsection
