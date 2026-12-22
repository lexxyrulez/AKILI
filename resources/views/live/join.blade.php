@extends('layouts.app')

@section('title', __('Join a live game'))
@section('main-class', 'page-narrow')

@section('content')
    <section class="ak-join">
        <p class="ak-result-emoji">📡</p>
        <h1>{{ __('Join a live game') }}</h1>
        <form method="post" action="{{ route('live.enter') }}" class="form-stack">
            @csrf
            <input class="ak-pin" name="pin" value="{{ old('pin', $pin) }}" inputmode="numeric" pattern="\d{6}" maxlength="6" placeholder="PIN" aria-label="PIN" required autocomplete="off">
            @error('pin')<p class="field-error">{{ $message }}</p>@enderror
            @guest
                <input class="ak-nick" name="nickname" value="{{ old('nickname') }}" maxlength="20" placeholder="{{ __('Your nickname') }}" aria-label="{{ __('Your nickname') }}" required>
                @error('nickname')<p class="field-error">{{ $message }}</p>@enderror
            @endguest
            <button class="button button-big ak-white" type="submit">{{ __('Join') }} 🚀</button>
        </form>
        @auth<p><a class="ak-light-link" href="{{ route('live.create') }}">🎤 {{ __('Or host your own game') }}</a></p>@endauth
    </section>
@endsection
