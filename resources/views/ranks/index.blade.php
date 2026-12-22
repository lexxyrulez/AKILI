@extends('layouts.app')

@section('title', __('Rankings'))

@section('content')
    <x-heading :title="'🏆 '.__('Rankings')"><a class="button button-quiet" href="{{ route('winners') }}">👑 {{ __('Winners of last week') }}</a></x-heading>
    @php($keep = fn (array $change) => route('ranks', array_filter(array_merge($filters, ['board' => $board, 'scope' => $scope, 'band' => $band], $change))))
    <nav class="ak-boards">
        @foreach (\App\Support\Akili::BOARDS as $key => $label)
            <a class="{{ $board === $key ? 'active' : '' }}" href="{{ $keep(['board' => $key]) }}">{{ ['score' => '⭐', 'correct' => '✅', 'fastest' => '⚡', 'blitz' => '⏱️'][$key] }} {{ __($label) }}</a>
        @endforeach
    </nav>
    <div class="filter-bar">
        <nav class="pills">
            @foreach (['all' => 'Everyone', 'friends' => 'Friends', 'school' => 'My school'] as $key => $label)
                <a class="pill {{ $scope === $key ? 'active' : '' }}" href="{{ $keep(['scope' => $key]) }}">{{ __($label) }}</a>
            @endforeach
        </nav>
        <form method="get" class="form-inline ak-rank-form">
            <input type="hidden" name="board" value="{{ $board }}"><input type="hidden" name="scope" value="{{ $scope }}">
            <select name="subject" onchange="this.form.submit()" aria-label="{{ __('Subject') }}"><option value="">{{ __('All subjects') }}</option>@foreach (\App\Support\Akili::subjectNames() as $key => $label)<option value="{{ $key }}" @selected(($filters['subject'] ?? null) === $key)>{{ __($label) }}</option>@endforeach</select>
            <select name="band" onchange="this.form.submit()" aria-label="{{ __('Level') }}">@foreach (config('akili.bands') as $key => $label)<option value="{{ $key }}" @selected($band === $key)>{{ __($label) }}</option>@endforeach</select>
            <select name="week" onchange="this.form.submit()" aria-label="{{ __('Week') }}"><option value="this">{{ __('This week') }}</option><option value="last" @selected(($filters['week'] ?? null) === 'last')>{{ __('Last week') }}</option></select>
        </form>
    </div>
    <p class="muted small">{{ ['score' => __('Right answers and speed together, from the weekly challenge.'), 'correct' => __('The most right answers in the weekly challenge.'), 'fastest' => __('The quickest weekly challenge with at least 8 right.'), 'blitz' => __('The most right answers in 60 seconds this week.')][$board] }}</p>
    <section class="card ak-board">
        @forelse ($rows as $i => $row)
            <a class="ak-rank-row {{ $row->user_id === $me->id ? 'is-me' : '' }} {{ $i < 3 ? 'top'.($i + 1) : '' }}" href="{{ route('profiles.show', $row->user) }}">
                <span class="ak-place">{{ [1 => '🥇', 2 => '🥈', 3 => '🥉'][$i + 1] ?? $i + 1 }}</span>
                <span class="ak-avatar small">{{ $row->user->avatar }}</span>
                <span class="row-text"><strong>{{ $row->user->username }}</strong><small>{{ $row->user->school ?? $row->user->levelLabel() }} · {{ __(\App\Support\Akili::subjectNames()[$row->subject]) }}</small></span>
                <span class="row-status"><strong>{{ match ($board) { 'fastest' => $row->durationText(), 'score' => number_format($row->score), default => $row->correct } }}</strong><small>{{ match ($board) { 'fastest' => $row->correct.' '.__('right'), 'score' => __('pts'), 'blitz' => __('in 60 s'), default => $row->durationText() } }}</small></span>
            </a>
        @empty
            <x-empty icon="🏁">{{ __('Nobody yet this week. Play the weekly challenge and be first!') }}</x-empty>
        @endforelse
    </section>
@endsection
