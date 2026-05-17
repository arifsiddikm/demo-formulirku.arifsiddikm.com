@extends('layouts.dashboard')
@section('title', 'Profil Saya — FormulirKu')
@section('page_title', 'Profil Saya')
@section('page_subtitle', 'Kelola informasi akun kamu')

@section('dashboard_content')
<div class="max-w-2xl mx-auto space-y-6">

    <!-- Stats cards -->
    <div class="grid grid-cols-2 gap-4">
        <div class="card p-5 flex items-center gap-4">
            <div class="w-11 h-11 rounded-2xl flex items-center justify-center flex-shrink-0" style="background:#eef2ff;">
                <svg class="w-5 h-5" style="color:#4f46e5;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-medium">Total Form</p>
                <p style="font-family:'Plus Jakarta Sans',sans-serif; font-weight:700; font-size:1.5rem; color:#111827;">{{ $totalForms }}</p>
            </div>
        </div>
        <div class="card p-5 flex items-center gap-4">
            <div class="w-11 h-11 rounded-2xl flex items-center justify-center flex-shrink-0" style="background:#f0fdf4;">
                <svg class="w-5 h-5" style="color:#16a34a;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-medium">Total Responden</p>
                <p style="font-family:'Plus Jakarta Sans',sans-serif; font-weight:700; font-size:1.5rem; color:#111827;">{{ $totalResponses }}</p>
            </div>
        </div>
    </div>

    <!-- Profile form -->
    <div class="card p-8">
        @if(session('success'))
        <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:.875rem; padding:.875rem 1rem; margin-bottom:1.25rem; color:#15803d; font-size:.875rem;">
            ✓ {{ session('success') }}
        </div>
        @endif
        @if($errors->any())
        <div style="background:#fef2f2; border:1px solid #fecaca; border-radius:.875rem; padding:.875rem 1rem; margin-bottom:1.25rem; color:#dc2626; font-size:.875rem;">
            @foreach($errors->all() as $e)<p>• {{ $e }}</p>@endforeach
        </div>
        @endif

        <!-- Avatar -->
        <div class="flex items-center gap-5 mb-8 pb-8" style="border-bottom:1px solid #f3f4f6;">
            <div class="relative">
                @if($user->avatar)
                    <img src="{{ Storage::url($user->avatar) }}"
                         class="w-20 h-20 rounded-2xl object-cover"
                         style="border:3px solid #eef2ff;">
                @else
                    <div class="w-20 h-20 rounded-2xl flex items-center justify-center"
                         style="background:#eef2ff; border:3px solid #e0e7ff;">
                        <span style="font-family:'Plus Jakarta Sans',sans-serif; font-weight:700; font-size:2rem; color:#4f46e5;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </span>
                    </div>
                @endif
            </div>
            <div>
                <p style="font-family:'Plus Jakarta Sans',sans-serif; font-weight:700; font-size:1.125rem; color:#111827;">{{ $user->name }}</p>
                <p class="text-sm text-gray-500 mb-2">{{ $user->email }}</p>
                <span class="badge" style="background:#eef2ff; color:#4f46e5;">Pengguna</span>
            </div>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="input-field">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="input-field">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Foto Profil</label>
                <input type="file" name="avatar" accept="image/*" class="input-field" style="padding:.375rem .75rem;">
                <p class="text-xs text-gray-400 mt-1">Format JPG/PNG/GIF, maks 2MB</p>
            </div>

            <div style="border-top:1px solid #f3f4f6; padding-top:1.25rem; margin-top:.25rem;">
                <p class="text-sm font-semibold text-gray-700 mb-4">Ganti Password <span class="text-gray-400 font-normal">(kosongkan jika tidak ingin ganti)</span></p>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Password Baru</label>
                        <input type="password" name="password" class="input-field" placeholder="Minimal 8 karakter" minlength="8">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="input-field" placeholder="Ulangi password baru">
                    </div>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('dashboard') }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <!-- Danger zone -->
    <div class="card p-6" style="border-color:#fecaca;">
        <h3 style="font-family:'Plus Jakarta Sans',sans-serif; font-weight:600; color:#dc2626; margin-bottom:.5rem;">Zona Bahaya</h3>
        <p class="text-sm text-gray-500 mb-4">Logout dari semua sesi aktif akun kamu.</p>
        <button onclick="confirmLogout()" class="btn-danger text-sm">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
            Logout Sekarang
        </button>
    </div>

</div>
@endsection
