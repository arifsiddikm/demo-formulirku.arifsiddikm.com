@extends('layouts.app')

@section('content')
<div class="flex h-screen overflow-hidden">
    <!-- Sidebar Admin -->
    <aside style="width:15rem; background:#111827; display:flex; flex-direction:column; flex-shrink:0; height:100%; overflow-y:auto;">
        <div style="padding:1.25rem; border-bottom:1px solid rgba(255,255,255,.08);">
            <a href="{{ route('admin.dashboard') }}" style="display:flex; align-items:center; gap:.625rem; text-decoration:none;">
                <div style="width:2rem; height:2rem; background:#4f46e5; border-radius:.75rem; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <svg style="width:1.25rem; height:1.25rem; color:#fff;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <p style="font-family:'Plus Jakarta Sans',sans-serif; font-weight:700; color:#fff; font-size:.9375rem; line-height:1.2;">FormulirKu</p>
                    <p style="font-size:.6875rem; color:#9ca3af;">Admin Panel</p>
                </div>
            </a>
        </div>

        <nav style="flex:1; padding:1rem; display:flex; flex-direction:column; gap:.25rem;">
            @php
            $adminLinks = [
                ['route'=>'admin.dashboard','label'=>'Dashboard','icon'=>'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                ['route'=>'admin.users','label'=>'Pengguna','icon'=>'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
                ['route'=>'admin.forms','label'=>'Semua Form','icon'=>'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                ['route'=>'admin.profile','label'=>'Profil Admin','icon'=>'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
            ];
            @endphp
            @foreach($adminLinks as $link)
            @php $isActive = request()->routeIs($link['route']); @endphp
            <a href="{{ route($link['route']) }}" style="display:flex; align-items:center; gap:.75rem; padding:.625rem .875rem; border-radius:.75rem; font-size:.875rem; font-weight:500; text-decoration:none; transition:all .2s; {{ $isActive ? 'background:#4f46e5; color:#fff;' : 'color:#9ca3af;' }}" onmouseover="{{ $isActive ? '' : "this.style.background='rgba(255,255,255,.07)'; this.style.color='#fff';" }}" onmouseout="{{ $isActive ? '' : "this.style.background='transparent'; this.style.color='#9ca3af';" }}">
                <svg style="width:1rem; height:1rem; flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $link['icon'] }}"/>
                </svg>
                {{ $link['label'] }}
            </a>
            @endforeach
        </nav>

        <div style="padding:1rem; border-top:1px solid rgba(255,255,255,.08);">
            <div style="display:flex; align-items:center; gap:.75rem; margin-bottom:.75rem;">
                <div style="width:2.25rem; height:2.25rem; background:#4f46e5; border-radius:9999px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <span style="color:#fff; font-weight:700; font-size:.875rem;">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</span>
                </div>
                <div style="min-width:0; flex:1;">
                    <p style="color:#fff; font-size:.875rem; font-weight:600; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ auth()->user()->name }}</p>
                    <p style="color:#6b7280; font-size:.75rem;">Administrator</p>
                </div>
            </div>
            <button onclick="confirmLogout()" style="width:100%; display:flex; align-items:center; gap:.5rem; padding:.5rem .75rem; background:transparent; border:none; border-radius:.75rem; color:#f87171; font-size:.875rem; font-weight:500; cursor:pointer; transition:background .2s;" onmouseover="this.style.background='rgba(239,68,68,.15)'" onmouseout="this.style.background='transparent'">
                <svg style="width:1rem; height:1rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                Logout
            </button>
        </div>
    </aside>

    <!-- Main -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="bg-white border-b border-gray-100 px-6 py-4 flex-shrink-0">
            <h1 style="font-family:'Plus Jakarta Sans',sans-serif; font-weight:700; font-size:1.25rem; color:#111827;">@yield('admin_page_title', 'Admin')</h1>
            <p class="text-sm text-gray-500">@yield('admin_page_subtitle', '')</p>
        </header>
        <main class="flex-1 overflow-y-auto p-6 bg-gray-50">
            @yield('admin_content')
        </main>
    </div>
</div>

<form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
<script>
function confirmLogout() {
    Swal.fire({ title:'Keluar?', text:'Yakin ingin logout?', icon:'question',
        showCancelButton:true, confirmButtonColor:'#ef4444', cancelButtonColor:'#6b7280',
        confirmButtonText:'Logout', cancelButtonText:'Batal' })
    .then(r => { if(r.isConfirmed) document.getElementById('logout-form').submit(); });
}
</script>
@stack('scripts')
@endsection
