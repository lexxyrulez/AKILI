@extends('layouts.app')

@section('title', __('My account'))
@section('main-class', 'page-narrow')

@section('content')
    <x-heading :title="'👤 '.__('My account')"><a class="button button-quiet" href="{{ route('profiles.show', $user) }}">{{ __('My profile') }}</a></x-heading>
    <form method="post" action="{{ route('account.update') }}" class="card form-stack">
        @csrf @method('PUT')
        <p class="muted">@<strong>{{ $user->username }}</strong></p>
        <x-field name="name" :label="__('Your name')" :value="$user->name" required maxlength="100" />
        <fieldset class="field-group"><legend>{{ __('Picture') }}</legend>
            <div class="ak-avatars">@foreach (\App\Support\Akili::AVATARS as $avatar)<label><input type="radio" name="avatar" value="{{ $avatar }}" @checked(old('avatar', $user->avatar) === $avatar)><span>{{ $avatar }}</span></label>@endforeach</div>
        </fieldset>
        @include('partials.level-picker', ['user' => $user])
        <x-field name="school" :label="__('School')" :hint="__('optional')" :value="$user->school" maxlength="120" />
        <x-field name="phone" type="tel" :label="__('Phone number of a parent')" :hint="__('optional')" :value="$user->phone" />
        <button class="button button-primary" type="submit">{{ __('Save') }}</button>
    </form>
    <form method="post" action="{{ route('account.password') }}" class="card form-stack">
        @csrf @method('PUT')
        <h2>{{ __('Change password') }}</h2>
        <x-field name="current_password" type="password" :label="__('Current password')" required autocomplete="current-password" />
        <x-field name="password" type="password" :label="__('New password')" required minlength="6" autocomplete="new-password" />
        <x-field name="password_confirmation" type="password" :label="__('Confirm password')" required minlength="6" autocomplete="new-password" />
        <button class="button button-quiet" type="submit">{{ __('Change password') }}</button>
    </form>
    <form method="post" action="{{ route('logout') }}">@csrf<button class="button button-quiet button-wide" type="submit">🚪 {{ __('Sign out') }}</button></form>
    <details class="danger-zone">
        <summary>{{ __('Delete my account') }}</summary>
        <form method="post" action="{{ route('account.destroy') }}" class="form-stack" data-confirm="{{ __('Delete your account and all your games?') }}">
            @csrf @method('DELETE')
            <x-field name="delete_password" type="password" :label="__('Password')" required autocomplete="current-password" />
            <button class="button button-danger" type="submit">{{ __('Delete my account') }}</button>
        </form>
    </details>
@endsection
