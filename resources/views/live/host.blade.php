@extends('layouts.app')

@section('title', 'PIN '.$game->pin)
@section('main-class', 'page-wide')

@section('content')
    <div class="ak-live ak-live-host" id="live" data-role="host" data-state-url="{{ route('live.state', $game) }}" data-next-url="{{ route('live.next', $game) }}"
         data-t-start="{{ __('Start the game') }}" data-t-reveal="{{ __('Show the answer') }}" data-t-next="{{ __('Next question') }}" data-t-end="{{ __('See the podium') }}" data-t-answered="{{ __('answered') }}" data-t-players="{{ __('players') }}" data-t-over="{{ __('Game over!') }}">
        <div class="ak-live-bar">
            <div><small>{{ __('Join at') }}</small><strong>{{ route('live.join') }}</strong></div>
            <div class="ak-live-pin"><small>PIN</small><strong>{{ implode(' ', str_split($game->pin, 3)) }}</strong></div>
            <div><small>{{ $game->subjectName() }}</small><strong data-progress></strong></div>
        </div>
        <div class="ak-live-stage" data-stage></div>
        <div class="ak-live-controls"><button class="button button-primary button-big" type="button" data-next-button></button></div>
        <ol class="ak-live-players" data-players></ol>
    </div>
@endsection
