@extends('layouts.app')
@section('title', $form->title . ' — FormulirKu')
@section('meta_description', $form->description)

@push('styles')
<style>
    :root {
        --form-bg: {{ $form->bg_color }};
        --form-text: {{ $form->text_color }};
        --form-accent: {{ $form->accent_color }};
        --form-button: {{ $form->button_color }};
    }
</style>
@endpush

@section('content')

@if($form->style === 'typeform')
    @include('forms.partials.typeform-view')
@else
    @include('forms.partials.google-view')
@endif

@endsection
