@extends('layouts.app')

@section('title', __('Sign in'))
@section('main-class', 'page-narrow')

@section('content')
    <div class="card auth-card">
        <h1>{{ __('Welcome back') }} 👋</h1>
        <form method="post" action="{{ route('login') }}" class="form-stack">
            @csrf
            <x-field name="login" :label="__('Username')" :hint="__('or phone number')" required autofocus autocomplete="username" autocapitalize="none" />
            <x-field name="password" type="password" :label="__('Password')" required autocomplete="current-password" />
            <button class="button button-primary button-wide" type="submit">{{ __('Sign in') }}</button>
        </form>
        <p class="auth-switch">{{ __('No account yet?') }} <a href="{{ route('register') }}">{{ __('Register for free') }}</a></p>
        <p class="auth-switch"><a href="{{ route('live.join') }}">📡 {{ __('Join a live game with a PIN') }}</a></p>
    </div>
@endsection
