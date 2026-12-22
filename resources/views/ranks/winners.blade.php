@extends('layouts.app')

@section('title', __('Winners of last week'))

@section('content')
    <x-heading :title="'👑 '.__('Winners of last week')" :back="route('ranks')" :backText="__('Rankings')" />
    <p class="muted">{{ __('Week :week. Congratulations to everyone who played!', ['week' => $week]) }}</p>
    @forelse ($winners as $subject => $boards)
        <section class="card">
            <h2>{{ config('akili.subjects.'.$subject.'.1') }} {{ __(\App\Support\Akili::subjectNames()[$subject]) }}</h2>
            <div class="ak-winner-grid">
                @foreach ($boards as $board => $top)
                    <div><h3>{{ __(\App\Support\Akili::BOARDS[$board]) }}</h3>
                        @foreach ($top as $i => $row)
                            <a class="list-row" href="{{ route('profiles.show', $row->user) }}"><span>{{ ['🥇', '🥈', '🥉'][$i] }}</span><span class="row-text"><strong>{{ $row->user->avatar }} {{ $row->user->username }}</strong><small>{{ $row->user->school }}</small></span></a>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </section>
    @empty
        <div class="card"><x-empty icon="🏁">{{ __('No winners last week. This week it can be you!') }}</x-empty></div>
    @endforelse
@endsection
