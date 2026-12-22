@extends('layouts.app')

@section('title', __('Challenge'))
@section('main-class', 'page-narrow')

@section('content')
    <section class="ak-result">
        <p class="ak-result-emoji">⚔️</p>
        <h1>{{ __(':name challenges you!', ['name' => $original->user->username]) }}</h1>
        <p>{{ __(\App\Support\Akili::subjectNames()[$original->subject]) }} · {{ trans_choice(':count question|:count questions', count($original->questions)) }}</p>
        <p class="ak-result-stats"><span><b>{{ $original->correct }}/{{ count($original->questions) }}</b><small>{{ __('their score') }}</small></span><span><b>{{ $original->durationText() }}</b><small>{{ __('their time') }}</small></span></p>
        @if ($isMine)
            <p>{{ __('This is your game. Send the link to friends so they play the same questions.') }}</p>
            <a class="button ak-white" href="{{ route('play.result', $original) }}">{{ __('See the results') }}</a>
        @elseif ($mine)
            <a class="button ak-white" href="{{ route('play.result', $mine) }}">{{ __('See who won') }}</a>
        @else
            <form method="post" action="{{ route('play.duel.accept', $original) }}">@csrf<button class="button button-big ak-white" type="submit">🚀 {{ __('Accept the challenge') }}</button></form>
        @endif
    </section>
@endsection
