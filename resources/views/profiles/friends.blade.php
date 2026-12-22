@extends('layouts.app')

@section('title', __('Friends'))

@section('content')
    <x-heading :title="'👥 '.__('Friends')" />
    <form class="filter-bar" method="get"><input class="search-inline" type="search" name="q" value="{{ $search }}" placeholder="{{ __('Search a username or name') }}"></form>
    @if ($search !== '')
        <section class="card">
            <h2>🔎 {{ __('Found') }}</h2>
            @forelse ($found as $person)
                @include('partials.person-row', ['person' => $person])
            @empty
                <x-empty icon="🔍">{{ __('Nobody found.') }}</x-empty>
            @endforelse
        </section>
    @endif
    <section class="card">
        <h2>{{ __('I follow') }} ({{ $following->count() }})</h2>
        @forelse ($following as $person)
            @include('partials.person-row', ['person' => $person])
        @empty
            <x-empty icon="👥">{{ __('Search friends by their username and follow them.') }}</x-empty>
        @endforelse
    </section>
    @if ($classmates->isNotEmpty())
        <section class="card"><h2>🏫 {{ __('From my school') }}</h2>@foreach ($classmates as $person)@include('partials.person-row', ['person' => $person])@endforeach</section>
    @endif
@endsection
