@extends('layouts.app')
@section('title', 'Masuk — FormulirKu')

@section('content')
<div class="min-h-screen bg-gray-50 flex">
    <!-- Left panel -->
    <div class="hidden lg:flex lg:w-1/2 bg-primary-600 items-center justify-center p-12">
        <div class="max-w-md text-white text-center">
            <div class="w-16 h-16 bg-white/20 rounded-3xl flex items-center justify-center mx-auto mb-6">
                <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <h2 class="font-display font-bold text-3xl mb-4">Selamat Datang<br>Kembali!</h2>
            <p class="text-primary-100 leading-relaxed">Masuk ke akun kamu dan kelola semua formulir onlinemu dengan mudah.</p>
        </div>
    </div>

    <!-- Right panel: form -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-8">
        <div class="w-full max-w-md">
            <div class="mb-8 text-center lg:text-left">
                <a href="/" class="inline-flex items-center gap-2 mb-6 lg:hidden">
                    <div class="w-8 h-8 bg-primary-600 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <span class="font-display font-bold text-gray-900 text-xl">FormulirKu</span>
                </a>
                <h1 class="font-display font-bold text-2xl text-gray-900">Masuk ke akun</h1>
                <p class="text-gray-500 mt-1">Belum punya akun? <a href="{{ route('register') }}" class="text-primary-600 font-semibold hover:underline">Daftar gratis</a></p>
            </div>

            @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm mb-4">
                {{ $errors->first() }}
            </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="input-field" placeholder="nama@email.com">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Password</label>
                    <input type="password" name="password" required
                        class="input-field" placeholder="••••••••">
                </div>
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500 accent-primary-600">
                        Ingat saya
                    </label>
                </div>
                <button type="submit" class="w-full btn-primary justify-center py-2.5 text-base rounded-xl">
                    Masuk
                </button>
            </form>

            <!-- Admin autofill hint -->
            <div class="mt-6 p-4 bg-gray-100 rounded-xl">
                <p class="text-xs text-gray-500 font-semibold mb-2 uppercase tracking-wide">🔧 Testing Autofill</p>
                <div class="flex gap-2">
                    <button onclick="autofill('admin@formulirku.com','admin123')" class="flex-1 text-xs bg-white border border-gray-200 px-3 py-2 rounded-lg font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
                        Admin
                    </button>
                    <button onclick="autofill('user@formulirku.com','user123')" class="flex-1 text-xs bg-white border border-gray-200 px-3 py-2 rounded-lg font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
                        Demo User
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function autofill(email, pass) {
    document.querySelector('input[name="email"]').value = email;
    document.querySelector('input[name="password"]').value = pass;
}
</script>
@endpush
@endsection
