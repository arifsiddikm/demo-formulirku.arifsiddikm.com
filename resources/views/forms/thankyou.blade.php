{{-- thankyou.blade.php --}}
@extends('layouts.app')
@section('title', 'Terima Kasih!')
@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-primary-50 to-indigo-100 p-6">
    <div class="card p-10 max-w-md w-full text-center">
        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <h1 class="font-display font-bold text-2xl text-gray-900 mb-3">
            {{ $form->confirmation_message ?? 'Terima kasih! Jawaban Anda telah diterima.' }}
        </h1>
        <p class="text-gray-500 text-sm mb-8">Respons kamu untuk form <strong>{{ $form->title }}</strong> berhasil disimpan.</p>
        <div class="flex gap-3 justify-center">
            <a href="{{ route('forms.show', $form->slug) }}" class="btn-secondary text-sm">Isi Lagi</a>
            <a href="/" class="btn-primary text-sm">Buat Form Sendiri</a>
        </div>
        <p class="text-xs text-gray-400 mt-6">Powered by <a href="/" class="text-primary-600 font-semibold">FormulirKu</a></p>
    </div>
</div>
@endsection
