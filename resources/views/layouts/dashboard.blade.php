@extends('layouts.app')

@section('content')
<div class="flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-64 bg-white border-r border-gray-100 flex flex-col flex-shrink-0 h-full overflow-y-auto z-30">
        <!-- Logo -->
        <div class="p-5 border-b border-gray-100">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5" style="text-decoration:none;">
                <div class="w-8 h-8 bg-indigo-600 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <span style="font-family:'Plus Jakarta Sans',sans-serif; font-weight:700; color:#111827; font-size:1.125rem;">FormulirKu</span>
            </a>
        </div>

        <!-- Nav -->
        <nav class="flex-1 p-4 space-y-1">
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dashboard
            </a>
            <a href="{{ route('forms.create') }}" class="sidebar-link {{ request()->routeIs('forms.create') ? 'active' : '' }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Buat Form Baru
            </a>
            <a href="{{ route('profile') }}" class="sidebar-link {{ request()->routeIs('profile') ? 'active' : '' }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                Profil Saya
            </a>

            <div class="pt-4 pb-1.5">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider px-4">Form Saya</p>
            </div>
            @foreach(auth()->user()->forms()->latest()->take(6)->get() as $f)
            <a href="{{ route('forms.edit', $f->id) }}" class="sidebar-link {{ request()->is('forms/'.$f->id.'*') ? 'active' : '' }} truncate">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span class="truncate">{{ $f->title }}</span>
            </a>
            @endforeach
        </nav>

        <!-- User info -->
        <div class="p-4 border-t border-gray-100">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-9 h-9 rounded-full flex items-center justify-center flex-shrink-0" style="background:#eef2ff;">
                    <span style="color:#4f46e5; font-weight:700; font-size:.875rem;">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</span>
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-gray-900 truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
                </div>
            </div>
            <button onclick="confirmLogout()" style="width:100%; display:flex; align-items:center; gap:.5rem; padding:.5rem .75rem; font-size:.875rem; color:#ef4444; background:transparent; border:none; border-radius:.75rem; cursor:pointer; font-weight:500; transition:background .2s;" onmouseover="this.style.background='#fef2f2'" onmouseout="this.style.background='transparent'">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                Logout
            </button>
        </div>
    </aside>

    <!-- Main content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Top bar -->
        <header class="bg-white border-b border-gray-100 px-6 py-4 flex items-center justify-between flex-shrink-0">
            <div>
                <h1 style="font-family:'Plus Jakarta Sans',sans-serif; font-weight:700; font-size:1.25rem; color:#111827;">@yield('page_title', 'Dashboard')</h1>
                <p class="text-sm text-gray-500">@yield('page_subtitle', '')</p>
            </div>
            <div class="flex items-center gap-3">
                @yield('header_actions')
                <a href="{{ route('forms.create') }}" class="btn-primary">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Buat Form
                </a>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6">
            @yield('dashboard_content')
        </main>
    </div>
</div>

<form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>

<script>
function confirmLogout() {
    Swal.fire({ title:'Keluar?', text:'Kamu yakin ingin logout?', icon:'question',
        showCancelButton:true, confirmButtonColor:'#ef4444', cancelButtonColor:'#6b7280',
        confirmButtonText:'Ya, Logout', cancelButtonText:'Batal' })
    .then(r => { if(r.isConfirmed) document.getElementById('logout-form').submit(); });
}
</script>
@stack('scripts')
@endsection
