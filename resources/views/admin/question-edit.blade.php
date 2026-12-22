@extends('layouts.app')

@section('title', __('Edit'))

@section('content')
    <x-heading :title="'✏️ '.__('Edit the question')" :back="route('admin.questions.index', ['subject' => $question->subject])" :backText="__('Questions')" />
    <form method="post" action="{{ route('admin.questions.update', $question) }}" class="card form-card form-stack">@csrf @method('PUT') @include('admin.question-form', ['question' => $question])<button class="button button-primary" type="submit">💾 {{ __('Save') }}</button></form>
@endsection
