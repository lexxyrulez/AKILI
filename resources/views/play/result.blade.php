@extends('layouts.app')

@section('title', __('Result'))

@section('content')
    @php($percent = $attempt->answered ? (int) round(100 * $attempt->correct / $attempt->answered) : 0)
    <section class="ak-result">
        <p class="ak-chip">{{ __(\App\Support\Akili::MODES[$attempt->mode]) }} · {{ __(\App\Support\Akili::subjectNames()[$attempt->subject]) }}@if ($attempt->topic) · {{ $attempt->topic }}@endif</p>
        <p class="ak-result-emoji">{{ $percent >= 90 ? '🏆' : ($percent >= 70 ? '🎉' : ($percent >= 50 ? '👍' : '💪')) }}</p>
        <h1>{{ $attempt->correct }} / {{ $attempt->answered }}</h1>
        <div class="ak-result-stats">
            <span><b>{{ number_format($attempt->score) }}</b><small>{{ __('points') }}</small></span>
            <span><b>{{ $attempt->durationText() }}</b><small>{{ __('time') }}</small></span>
            <span><b>{{ $percent }}%</b><small>{{ __('right') }}</small></span>
        </div>
        @if ($attempt->ranked)<p>🏆 {{ __('This game counts in this week\'s rankings.') }}</p>@endif
        <div class="ak-actions ak-center-actions">
            <a class="button ak-white" href="{{ route('play.subject', $attempt->subject) }}">🔁 {{ __('Play again') }}</a>
            @if ($attempt->mode !== 'blitz')
                @php($duelUrl = route('play.duel', $attempt->duel_of ?? false ? $attempt->original : $attempt))
                <a class="button button-whatsapp" target="_blank" rel="noopener" href="{{ \App\Models\User::whatsappLink(null, __('I got :correct/:total in :subject on Akili. Can you beat me?', ['correct' => $attempt->correct, 'total' => $attempt->answered, 'subject' => __(\App\Support\Akili::subjectNames()[$attempt->subject])]).' '.$duelUrl) }}">⚔️ {{ __('Challenge a friend') }}</a>
            @endif
            <a class="button button-ghost" href="{{ route('ranks', ['subject' => $attempt->subject]) }}">🏆 {{ __('Rankings') }}</a>
        </div>
    </section>

    @if ($attempt->original || $attempt->rivals->isNotEmpty())
        <section class="card">
            <h2>⚔️ {{ __('Challenge') }}</h2>
            @foreach (collect([$attempt->original, $attempt, ...$attempt->rivals])->filter()->unique('id')->sortByDesc(fn ($a) => [$a->correct, -$a->duration_ms]) as $row)
                <div class="list-row"><span class="row-icon">{{ $row->user->avatar }}</span><span class="row-text"><strong>{{ $row->user->username }}</strong><small>{{ $row->durationText() }}</small></span><span class="row-amount">{{ $row->finished_at ? $row->correct.'/'.count($row->questions) : '…' }}</span></div>
            @endforeach
        </section>
    @endif

    <section class="card">
        <h2>📝 {{ __('Your answers') }}</h2>
        @foreach ($questions as $i => $question)
            @php($given = $answers[$i] ?? null)
            <div class="ak-review {{ ($given['ok'] ?? false) ? 'is-ok' : 'is-wrong' }}">
                <p><strong>{{ $i + 1 }}.</strong> {{ $question->text }}</p>
                <p>{{ ($given['ok'] ?? false) ? '✅' : '❌' }} @if (! ($given['ok'] ?? false) && isset($given['c']))<s>{{ $question->options[$given['c']] ?? '' }}</s> · @endif<strong>{{ $question->options[$question->answer] }}</strong></p>
                @if ($question->explanation)<p class="muted small">💡 {{ $question->explanation }}</p>@endif
            </div>
        @endforeach
    </section>
@endsection
