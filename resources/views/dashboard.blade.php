@extends('layouts.app')

@section('title', __('Home'))

@section('content')
    <section class="ak-me">
        <div class="ak-me-top">
            <span class="ak-avatar">{{ $user->avatar }}</span>
            <div><h1>{{ __('Hello, :name!', ['name' => $user->name]) }}</h1><p>@{{ $user->username }} · {{ $user->levelLabel() }}@if ($user->school) · {{ $user->school }}@endif</p></div>
        </div>
        <div class="ak-me-stats">
            <span><b>⭐ {{ $level }}</b><small>{{ __('Level') }}</small></span>
            <span><b>{{ number_format($xp) }}</b><small>XP</small></span>
            <span><b>🔥 {{ $streak }}</b><small>{{ __('Days in a row') }}</small></span>
        </div>
        @php([$from, $to] = $range)
        <div class="ak-xp" title="{{ number_format($xp - $from) }} / {{ number_format($to - $from) }}"><span style="width: {{ min(100, max(3, (int) round(100 * ($xp - $from) / max(1, $to - $from)))) }}%"></span></div>
        <small class="ak-xp-text">{{ __(':xp XP to level :level', ['xp' => number_format($to - $xp), 'level' => $level + 1]) }}</small>
    </section>

    @if ($user->is_admin)<p><a class="button button-quiet" href="{{ route('admin.questions.index') }}">🛠️ {{ __('Questions') }}</a></p>@endif

    <div class="ak-quick">
        <a class="ak-quick-live" href="{{ route('live.join') }}"><b>📡</b>{{ __('Join a live game') }}</a>
        <a class="ak-quick-host" href="{{ route('live.create') }}"><b>🎤</b>{{ __('Host a live game') }}</a>
        <a class="ak-quick-rank" href="{{ route('ranks') }}"><b>🏆</b>{{ __('Rankings') }}</a>
    </div>

    <h2 class="section-title">🏆 {{ __('This week\'s challenge') }}</h2>
    <div class="ak-subjects">
        @foreach ($subjects as $key => [$label, $emoji, $color])
            @include('partials.subject-tile', ['key' => $key, 'label' => $label, 'emoji' => $emoji, 'color' => $color, 'extra' => isset($weeklyPlayed[$key]) ? '✅ '.__(':score points', ['score' => number_format($weeklyPlayed[$key])]) : __('Not played yet')])
        @endforeach
    </div>

    @if ($champions->isNotEmpty())
        <section class="card ak-champions">
            <div class="card-heading"><h2>👑 {{ __('Winners of last week') }}</h2><a class="text-link" href="{{ route('winners') }}">{{ __('See all') }} →</a></div>
            <div class="ak-people">@foreach ($champions as $champion)<a href="{{ route('profiles.show', $champion) }}"><span class="ak-avatar small">{{ $champion->avatar }}</span>{{ $champion->username }}</a>@endforeach</div>
        </section>
    @endif

    <div class="two-col">
        <section class="card">
            <h2>🕹️ {{ __('My last games') }}</h2>
            @forelse ($recent as $attempt)
                @include('partials.attempt-row', ['attempt' => $attempt])
            @empty
                <x-empty icon="🎮">{{ __('No games yet. Pick a subject and play!') }}</x-empty>
            @endforelse
        </section>
        <section class="card">
            <h2>👥 {{ __('What friends played') }}</h2>
            @forelse ($feed as $attempt)
                <a class="list-row" href="{{ route('profiles.show', $attempt->user) }}">
                    <span class="row-icon">{{ $attempt->user->avatar }}</span>
                    <span class="row-text"><strong>{{ $attempt->user->username }}</strong><small>{{ __(\App\Support\Akili::subjectNames()[$attempt->subject] ?? $attempt->subject) }} · {{ __(\App\Support\Akili::MODES[$attempt->mode]) }} · {{ $attempt->finished_at->diffForHumans() }}</small></span>
                    <span class="row-amount">{{ $attempt->correct }}/{{ $attempt->answered }}</span>
                </a>
            @empty
                <x-empty icon="👥">{{ __('Follow friends to see what they play.') }}</x-empty>
                <p class="ak-center"><a class="button button-quiet" href="{{ route('friends') }}">👥 {{ __('Find friends') }}</a></p>
            @endforelse
        </section>
    </div>
    @include('partials.install')
@endsection
