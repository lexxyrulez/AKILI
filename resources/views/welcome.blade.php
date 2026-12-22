@extends('layouts.app')

@section('content')
    <section class="ak-hero">
        <div class="ak-hero-text">
            <p class="ak-chip">🏆 {{ __('New winners every week') }}</p>
            <h1>{{ __('Play, learn and climb the ranks') }}</h1>
            <p class="ak-lead">{{ __('Quiz games for NECTA, Cambridge and IB students: play alone or with your class, beat the clock, and be among the winners of the week.') }}</p>
            <div class="ak-actions">
                <a class="button button-primary button-big" href="{{ route('register') }}">🎮 {{ __('Start playing free') }}</a>
                <a class="button button-ghost button-big" href="{{ route('live.join') }}">📡 {{ __('Join with a PIN') }}</a>
            </div>
            <p class="ak-numbers"><span><b>{{ number_format($questions) }}</b> {{ __('questions') }}</span><span><b>12</b> {{ __('subjects') }}</span><span><b>{{ number_format($players) }}</b> {{ __('players') }}</span></p>
        </div>
        <div class="ak-hero-cards" aria-hidden="true">
            <div class="ak-float ak-float-1">⚡ +142</div>
            <div class="ak-float ak-float-2">🥇 #1</div>
            <div class="ak-qcard"><small>{{ __('Physics') }} · 20 s</small><strong>{{ __('What is the unit of force?') }}</strong><span class="ok">Newton</span><span>Joule</span><span>Watt</span><span>Pascal</span></div>
        </div>
    </section>
    <section class="ak-modes">
        <div><b>🎯</b><strong>{{ __('Classic') }}</strong><small>{{ __('20 seconds a question. Fast and right gets more points.') }}</small></div>
        <div><b>⏱️</b><strong>{{ __('Beat the clock') }}</strong><small>{{ __('As many right answers as you can in 60 seconds.') }}</small></div>
        <div><b>🏆</b><strong>{{ __('Weekly challenge') }}</strong><small>{{ __('Same questions for everyone. Winners announced every week.') }}</small></div>
        <div><b>📡</b><strong>{{ __('Live with your class') }}</strong><small>{{ __('The teacher shows the questions, everyone answers on a phone.') }}</small></div>
        <div><b>⚔️</b><strong>{{ __('Challenge a friend') }}</strong><small>{{ __('Same questions, who does better?') }}</small></div>
        <div><b>📄</b><strong>{{ __('Worksheets') }}</strong><small>{{ __('Print or save as PDF, with the answers.') }}</small></div>
    </section>
    <section class="ak-subject-strip">
        @foreach (config('akili.subjects') as $key => [$label, $emoji, $color])
            <span style="--c: {{ $color }}">{{ $emoji }} {{ __($label) }}</span>
        @endforeach
    </section>
    @include('partials.install')
@endsection
