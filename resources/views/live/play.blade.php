@extends('layouts.app')

@section('title', __('Live game'))
@section('main-class', 'page-narrow ak-game-page')

@section('content')
    <div class="ak-live ak-live-player" id="live" data-role="player" data-state-url="{{ route('live.state', $game) }}" data-answer-url="{{ route('live.answer', $game) }}"
         data-t-wait="{{ __('You are in! Look at the big screen, the game starts soon.') }}" data-t-sent="{{ __('Answer sent. Wait for the others…') }}" data-t-right="{{ __('Right!') }}" data-t-wrong="{{ __('Not this time') }}" data-t-none="{{ __('No answer') }}" data-t-place="{{ __('Place') }}" data-t-over="{{ __('Game over!') }}" data-t-points="{{ __('points') }}">
        <div class="ak-game-top"><span data-me></span><span class="ak-game-score">⭐ <b data-my-score>0</b></span></div>
        <div class="ak-live-stage" data-stage></div>
    </div>
@endsection
