@extends('layouts.app')
@section('title', 'Form Ditutup')
@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 p-6">
    <div class="card p-10 max-w-md w-full text-center">
        <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-5">
            <svg class="w-8 h-8 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
            </svg>
        </div>
        <h1 class="font-display font-bold text-xl text-gray-900 mb-2">Form Sudah Ditutup</h1>
        <p class="text-gray-500 text-sm mb-6">Form <strong>{{ $form->title }}</strong> sudah tidak menerima jawaban baru.</p>
        <a href="/" class="btn-primary">Kembali ke Beranda</a>
    </div>
</div>
@endsection
