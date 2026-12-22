@extends('layouts.app')

@section('title', __('Worksheets'))

@section('content')
    <x-heading :title="'📄 '.__('Worksheets')" />
    <p class="muted">{{ __('Choose the questions. The worksheet opens ready to print, or to save as PDF from the print window, with the answers on the last page.') }}</p>
    <form method="get" action="{{ route('worksheets.show') }}" class="card form-card form-stack" target="_blank">
        <div class="form-row">
            <label>{{ __('Subject') }}<select name="subject" data-topic-subject required>@foreach (\App\Support\Akili::subjectNames() as $key => $label)<option value="{{ $key }}">{{ config('akili.subjects.'.$key.'.1') }} {{ __($label) }}</option>@endforeach</select></label>
            <label>{{ __('Level') }}<select name="band" data-topic-band>@foreach (config('akili.bands') as $key => $label)<option value="{{ $key }}" @selected($band === $key)>{{ __($label) }}</option>@endforeach</select></label>
        </div>
        <label>{{ __('Topic') }}
            <select name="topic" data-topic-list>
                <option value="">{{ __('The whole subject') }}</option>
                @foreach ($topics as $group => $rows)@foreach ($rows as $row)<option value="{{ $row->topic }}" data-subject="{{ $row->subject }}" data-band="{{ $row->band }}">{{ $row->topic }}</option>@endforeach @endforeach
            </select>
        </label>
        <div class="form-row">
            <label>{{ __('Number of questions') }}<select name="count">@foreach ([10, 20, 30, 40, 50, 60] as $n)<option value="{{ $n }}" @selected($n === 20)>{{ $n }}</option>@endforeach</select></label>
            <x-field name="title" :label="__('Title on top')" :hint="__('optional, e.g. the school or class')" maxlength="120" />
        </div>
        <button class="button button-primary button-big" type="submit">📄 {{ __('Make the worksheet') }}</button>
    </form>
@endsection
