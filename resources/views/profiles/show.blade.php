@extends('layouts.app')

@section('title', $person->username)

@section('content')
    <section class="ak-me ak-profile">
        <div class="ak-me-top">
            <span class="ak-avatar">{{ $person->avatar }}</span>
            <div><h1>{{ $person->username }}</h1><p>{{ $person->name }} · {{ $person->levelLabel() }}@if ($person->school) · {{ $person->school }}@endif</p></div>
        </div>
        <div class="ak-me-stats">
            <span><b>⭐ {{ $level }}</b><small>{{ __('Level') }}</small></span>
            <span><b>{{ number_format($xp) }}</b><small>XP</small></span>
            <span><b>{{ $followers }}</b><small>{{ __('followers') }}</small></span>
        </div>
        @if ($person->id !== auth()->id())
            <form method="post" action="{{ route('profiles.follow', $person) }}">@csrf<button class="button {{ $follows ? 'ak-white' : 'button-primary' }}" type="submit">{{ $follows ? '✓ '.__('Following') : '➕ '.__('Follow') }}</button></form>
        @endif
    </section>
    <section class="card">
        <h2>🎖️ {{ __('Badges') }}</h2>
        <div class="ak-badges">
            @foreach (\App\Support\Akili::BADGES as $key => $label)
                <span class="{{ in_array($key, $badges, true) ? 'has' : '' }}">{{ ['first' => '🎮', 'ten' => '🔟', 'fifty' => '💯', 'perfect' => '🎯', 'winner' => '👑', 'blitz20' => '⚡', 'streak7' => '🔥'][$key] }}<small>{{ __($label) }}</small></span>
            @endforeach
        </div>
    </section>
    <div class="two-col">
        <section class="card">
            <h2>📊 {{ __('Subjects') }}</h2>
            @forelse ($bySubject as $subject => $row)
                <div class="bar-row"><span>{{ config('akili.subjects.'.$subject.'.1') }} {{ __(\App\Support\Akili::subjectNames()[$subject] ?? $subject) }}</span><span>{{ $row['percent'] }}% · {{ trans_choice(':count game|:count games', $row['games']) }}</span><span class="meter"><span style="width: {{ $row['percent'] }}%"></span></span></div>
            @empty
                <x-empty icon="🎮">{{ __('No games yet.') }}</x-empty>
            @endforelse
        </section>
        <section class="card">
            <h2>🕹️ {{ __('Last games') }}</h2>
            @foreach ($recent as $attempt)
                <div class="list-row"><span class="row-icon">{{ config('akili.subjects.'.$attempt->subject.'.1') }}</span><span class="row-text"><strong>{{ __(\App\Support\Akili::subjectNames()[$attempt->subject] ?? $attempt->subject) }}</strong><small>{{ __(\App\Support\Akili::MODES[$attempt->mode]) }} · {{ $attempt->finished_at->diffForHumans() }}</small></span><span class="row-amount">{{ $attempt->correct }}/{{ $attempt->answered }}</span></div>
            @endforeach
        </section>
    </div>
@endsection
