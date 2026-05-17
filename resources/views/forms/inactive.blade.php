{{-- inactive.blade.php --}}
@extends('layouts.app')
@section('title', 'Form Tidak Tersedia')
@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 p-6">
    <div class="card p-10 max-w-md w-full text-center">
        <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-5">
            <svg class="w-8 h-8 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.999L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16.001c-.77 1.332.192 2.999 1.732 2.999z"/>
            </svg>
        </div>
        <h1 class="font-display font-bold text-xl text-gray-900 mb-2">Form Tidak Aktif</h1>
        <p class="text-gray-500 text-sm mb-6">Form <strong>{{ $form->title }}</strong> saat ini tidak tersedia untuk diisi.</p>
        <a href="/" class="btn-primary">Kembali ke Beranda</a>
    </div>
</div>
@endsection
