<a class="list-row" href="{{ route('profiles.show', $person) }}">
    <span class="ak-avatar small">{{ $person->avatar }}</span>
    <span class="row-text"><strong>{{ $person->username }}</strong><small>{{ $person->name }} · {{ $person->levelLabel() }}@if ($person->school) · {{ $person->school }}@endif</small></span>
</a>
