@extends('layouts.app')

@section('title', __('Play'))

@section('content')
    <x-heading :title="'🎮 '.__('Choose a subject')" />
    <p class="muted">{{ __('Questions for :band. Change your class in My account.', ['band' => __(config('akili.bands.'.$band))]) }}</p>
    <div class="ak-subjects">
        @foreach ($subjects as $key => [$label, $emoji, $color])
            @include('partials.subject-tile', ['key' => $key, 'label' => $label, 'emoji' => $emoji, 'color' => $color, 'extra' => trans_choice(':count question|:count questions', $counts[$key] ?? 0)])
        @endforeach
    </div>
@endsection
