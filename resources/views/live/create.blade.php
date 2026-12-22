@extends('layouts.app')

@section('title', __('Host a live game'))

@section('content')
    <x-heading :title="'🎤 '.__('Host a live game')" />
    <p class="muted">{{ __('Show this screen on a projector or TV. Players join on their phones with the PIN.') }}</p>
    @error('subject')<div class="notice notice-error">{{ $message }}</div>@enderror
    <form method="post" action="{{ route('live.store') }}" class="card form-card form-stack">
        @csrf
        <div class="form-row">
            <label>{{ __('Subject') }}<select name="subject" data-topic-subject required>@foreach ($subjects as $key => [$label, $emoji])<option value="{{ $key }}">{{ $emoji }} {{ __($label) }}</option>@endforeach</select></label>
            <label>{{ __('Level') }}<select name="band">@foreach (config('akili.bands') as $key => $label)<option value="{{ $key }}" @selected($band === $key)>{{ __($label) }}</option>@endforeach</select></label>
        </div>
        <label>{{ __('Topic') }}
            <select name="topic" data-topic-list>
                <option value="">{{ __('The whole subject') }}</option>
                @foreach ($topics as $subject => $rows)@foreach ($rows as $row)<option value="{{ $row->topic }}" data-subject="{{ $subject }}">{{ $row->topic }}</option>@endforeach @endforeach
            </select>
        </label>
        <div class="form-row">
            <label>{{ __('Questions') }}<select name="count">@foreach ([5, 10, 15, 20, 30] as $n)<option value="{{ $n }}" @selected($n === 10)>{{ $n }}</option>@endforeach</select></label>
            <label>{{ __('Seconds for each question') }}<select name="seconds">@foreach ([10, 15, 20, 30] as $n)<option value="{{ $n }}" @selected($n === 20)>{{ $n }}</option>@endforeach</select></label>
        </div>
        <button class="button button-primary button-big" type="submit">🎤 {{ __('Create the game') }}</button>
    </form>
@endsection
