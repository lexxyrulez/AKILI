<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $subjectName }}@if ($topic) · {{ $topic }}@endif · {{ config('site.name') }}</title>
    <style>
        body { font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; color: #111; margin: 0; background: #eef0f6; }
        .sheet { max-width: 780px; margin: 1.5rem auto; padding: 2.2rem 2.4rem; background: #fff; box-shadow: 0 6px 24px rgb(0 0 0 / 10%); }
        header { display: flex; justify-content: space-between; gap: 1rem; border-bottom: 3px solid #3730a3; padding-bottom: .8rem; margin-bottom: 1rem; }
        header h1 { margin: 0; font-size: 1.4rem; } header p { margin: .2rem 0 0; color: #555; }
        .brand { font-weight: 800; color: #3730a3; }
        .lines { display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 1rem; margin-bottom: 1.2rem; font-size: .9rem; }
        .lines span { border-bottom: 1px solid #999; padding-bottom: .2rem; }
        ol { padding-left: 1.4rem; margin: 0; } li { margin-bottom: 1rem; break-inside: avoid; }
        .opts { display: grid; grid-template-columns: 1fr 1fr; gap: .2rem 1rem; margin-top: .35rem; }
        .answers { break-before: page; } .answers ol { columns: 3; } .answers li { margin-bottom: .35rem; }
        .tools { max-width: 780px; margin: 1rem auto 0; display: flex; gap: .6rem; }
        .tools button, .tools a { font: inherit; font-weight: 700; padding: .6rem 1rem; border-radius: 10px; border: 0; background: #3730a3; color: #fff; cursor: pointer; text-decoration: none; }
        .tools a { background: #fff; color: #3730a3; border: 1px solid #c7c9e6; }
        footer { margin-top: 1.5rem; color: #777; font-size: .75rem; text-align: center; }
        @media print { body { background: #fff; } .sheet { box-shadow: none; margin: 0; padding: 0; max-width: none; } .tools { display: none; } }
    </style>
</head>
<body>
    <div class="tools"><button onclick="window.print()">🖨️ {{ __('Print or save as PDF') }}</button><a href="{{ request()->fullUrlWithQuery(['seed' => null]) }}">🔀 {{ __('Other questions') }}</a></div>
    <div class="sheet">
        <header>
            <div><h1>{{ $title ?: $subjectName }}</h1><p>{{ $subjectName }}@if ($topic) · {{ $topic }}@endif · {{ __(config('akili.bands.'.$band)) }}</p></div>
            <div class="brand">{{ config('site.name') }}</div>
        </header>
        <div class="lines"><span>{{ __('Name') }}:</span><span>{{ __('Class') }}:</span><span>{{ __('Date') }}:</span></div>
        <ol>
            @foreach ($questions as $question)
                <li>{{ $question->text }}
                    <div class="opts">@foreach ($question->options as $i => $option)<span>{{ 'ABCD'[$i] }}. {{ $option }}</span>@endforeach</div>
                </li>
            @endforeach
        </ol>
        <section class="answers">
            <h2>{{ __('Answers') }}</h2>
            <ol>@foreach ($questions as $question)<li>{{ 'ABCD'[$question->answer] }}</li>@endforeach</ol>
        </section>
        <footer>{{ config('site.name') }} · {{ route('home') }} · #{{ $seed }}</footer>
    </div>
</body>
</html>
