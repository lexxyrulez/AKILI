@extends('layouts.app')

@section('title', __(\App\Support\Akili::subjectNames()[$attempt->subject]))
@section('main-class', 'page-narrow ak-game-page')

@section('content')
    <div class="ak-game" id="game"
         data-mode="{{ $attempt->mode }}"
         data-seconds="{{ $attempt->seconds() }}"
         data-remaining="{{ $remainingMs }}"
         data-start="{{ $attempt->answered }}"
         data-score="{{ $attempt->score }}"
         data-answer-url="{{ route('play.answer', $attempt) }}"
         data-finish-url="{{ route('play.finish', $attempt) }}"
         data-result-url="{{ route('play.result', $attempt) }}"
         data-right="{{ __('Right!') }}" data-wrong="{{ __('Not this time') }}" data-late="{{ __('Time is up') }}">
        <script type="application/json" data-questions>@json($questions)</script>
        <div class="ak-game-top">
            <span class="ak-game-count" data-count></span>
            <span class="ak-game-score">⭐ <b data-score-text>{{ $attempt->score }}</b></span>
        </div>
        <div class="ak-timer"><span data-timer></span></div>
        <p class="ak-topic" data-topic></p>
        <h1 class="ak-question" data-text></h1>
        <div class="ak-options" data-options></div>
        <div class="ak-feedback" data-feedback hidden><strong data-feedback-title></strong><p data-feedback-text></p><button class="button button-primary button-wide" type="button" data-next>{{ __('Next') }} →</button></div>
        <noscript><p class="notice notice-error">{{ __('Turn on JavaScript to play.') }}</p></noscript>
    </div>
@endsection
