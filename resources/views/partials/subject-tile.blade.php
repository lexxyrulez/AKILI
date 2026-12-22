<a class="ak-subject" style="--c: {{ $color }}" href="{{ route('play.subject', $key) }}">
    <b>{{ $emoji }}</b>
    <strong>{{ __($label) }}</strong>
    @isset($extra)<small>{{ $extra }}</small>@endisset
</a>
