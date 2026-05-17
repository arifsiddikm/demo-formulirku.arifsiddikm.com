@extends('layouts.admin')
@section('admin_page_title', 'Profil Admin')
@section('admin_page_subtitle', 'Kelola akun administrator')

@section('admin_content')
<div class="max-w-lg mx-auto">
    <div class="card p-8">
        @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm mb-5">{{ session('success') }}</div>
        @endif
        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm mb-5">
            @foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach
        </div>
        @endif

        <div class="flex items-center gap-4 mb-8">
            <div class="w-16 h-16 bg-primary-100 rounded-2xl flex items-center justify-center text-primary-700 font-bold text-2xl">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div>
                <p class="font-display font-bold text-gray-900">{{ auth()->user()->name }}</p>
                <p class="text-sm text-gray-500">Administrator</p>
            </div>
        </div>

        <form action="{{ route('admin.profile.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama</label>
                <input type="text" name="name" value="{{ auth()->user()->name }}" required class="input-field">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ auth()->user()->email }}" required class="input-field">
            </div>
            <div class="border-t border-gray-100 pt-4 mt-4">
                <p class="text-sm font-semibold text-gray-700 mb-3">Ganti Password (opsional)</p>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Password Baru</label>
                <input type="password" name="password" class="input-field" placeholder="Kosongkan jika tidak diganti" minlength="8">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="input-field" placeholder="Ulangi password baru">
            </div>
            <button type="submit" class="w-full btn-primary justify-center py-2.5 mt-2">Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection
