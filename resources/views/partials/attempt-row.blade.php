<a class="list-row" href="{{ route('play.result', $attempt) }}">
    <span class="row-icon">{{ config('akili.subjects.'.$attempt->subject.'.1') }}</span>
    <span class="row-text"><strong>{{ __(\App\Support\Akili::subjectNames()[$attempt->subject] ?? $attempt->subject) }}@if ($attempt->topic) · {{ $attempt->topic }}@endif</strong><small>{{ __(\App\Support\Akili::MODES[$attempt->mode]) }} · {{ $attempt->finished_at?->diffForHumans() }}</small></span>
    <span class="row-status"><strong>{{ $attempt->correct }}/{{ $attempt->answered }}</strong><small>{{ number_format($attempt->score) }} {{ __('pts') }}</small></span>
</a>
