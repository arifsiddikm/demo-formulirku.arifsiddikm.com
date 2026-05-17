@extends('layouts.dashboard')
@section('title', 'Buat Form Baru')
@section('page_title', 'Buat Form Baru')
@section('page_subtitle', 'Pilih gaya tampilan form kamu')

@section('dashboard_content')
<div class="max-w-2xl mx-auto">
    <div class="card p-8">
        <form action="{{ route('forms.store') }}" method="POST" class="space-y-6">
            @csrf

            @if($errors->any())
            <div style="background:#fef2f2; border:1px solid #fecaca; border-radius:.875rem; padding:1rem;">
                <ul style="font-size:.875rem; color:#dc2626; list-style:none; padding:0; margin:0;">
                    @foreach($errors->all() as $e)<li>• {{ $e }}</li>@endforeach
                </ul>
            </div>
            @endif

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Judul Form <span style="color:#ef4444;">*</span>
                </label>
                <input type="text" name="title" value="{{ old('title') }}" required
                    class="input-field" placeholder="Contoh: Survei Kepuasan Pelanggan">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Deskripsi (Opsional)</label>
                <textarea name="description" rows="3" class="input-field"
                    placeholder="Deskripsi singkat tentang form ini...">{{ old('description') }}</textarea>
            </div>

            <!-- Hidden radio input -->
            <input type="hidden" name="style" id="style-input" value="google">

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-3">
                    Pilih Gaya Tampilan <span style="color:#ef4444;">*</span>
                </label>
                <div class="grid grid-cols-2 gap-4">
                    <!-- Google style -->
                    <div id="card-google" onclick="selectStyle('google')" style="border:2px solid #4f46e5; background:#eef2ff; border-radius:1rem; padding:1.25rem; cursor:pointer; transition:all .2s;">
                        <div style="background:#fff; border-radius:.75rem; padding:1rem; margin-bottom:.75rem; box-shadow:0 1px 4px rgba(0,0,0,.06);">
                            <div style="height:.5rem; background:#c7d2fe; border-radius:9999px; width:66%; margin-bottom:.5rem;"></div>
                            <div style="height:.375rem; background:#e5e7eb; border-radius:9999px; width:100%; margin-bottom:.75rem;"></div>
                            <div style="display:flex; flex-direction:column; gap:.375rem;">
                                <div style="height:1.75rem; background:#f9fafb; border-radius:.375rem; border:1px solid #e5e7eb;"></div>
                                <div style="height:1.75rem; background:#f9fafb; border-radius:.375rem; border:1px solid #e5e7eb;"></div>
                            </div>
                        </div>
                        <p style="font-family:'Plus Jakarta Sans',sans-serif; font-weight:600; font-size:.875rem; color:#111827; margin-bottom:.25rem;">Google Form Style</p>
                        <p style="font-size:.75rem; color:#6b7280;">Semua pertanyaan sekaligus, familiar.</p>
                    </div>

                    <!-- Typeform style -->
                    <div id="card-typeform" onclick="selectStyle('typeform')" style="border:2px solid #e5e7eb; background:#fff; border-radius:1rem; padding:1.25rem; cursor:pointer; transition:all .2s;">
                        <div style="background:#111827; border-radius:.75rem; padding:1rem; margin-bottom:.75rem;">
                            <div style="height:.5rem; background:rgba(255,255,255,.25); border-radius:9999px; width:33%; margin-bottom:.75rem;"></div>
                            <div style="height:1rem; background:#fff; border-radius:.375rem; width:80%; margin-bottom:.5rem;"></div>
                            <div style="height:.75rem; background:rgba(255,255,255,.4); border-radius:9999px; width:60%; margin-bottom:1rem;"></div>
                            <div style="height:1.75rem; border-bottom:1px solid rgba(255,255,255,.3);"></div>
                            <div style="margin-top:.75rem; height:1.75rem; background:#fff; width:4rem; border-radius:.375rem;"></div>
                        </div>
                        <p style="font-family:'Plus Jakarta Sans',sans-serif; font-weight:600; font-size:.875rem; color:#111827; margin-bottom:.25rem;">Typeform Style</p>
                        <p style="font-size:.75rem; color:#6b7280;">Satu pertanyaan per layar, modern.</p>
                    </div>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('dashboard') }}" class="btn-secondary flex-1 justify-center" style="justify-content:center; padding:.625rem 1rem;">Batal</a>
                <button type="submit" class="btn-primary flex-1" style="justify-content:center; padding:.625rem 1rem;">
                    Lanjut ke Editor
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function selectStyle(val) {
    document.getElementById('style-input').value = val;
    const google = document.getElementById('card-google');
    const typeform = document.getElementById('card-typeform');
    if (val === 'google') {
        google.style.border = '2px solid #4f46e5';
        google.style.background = '#eef2ff';
        typeform.style.border = '2px solid #e5e7eb';
        typeform.style.background = '#fff';
    } else {
        typeform.style.border = '2px solid #4f46e5';
        typeform.style.background = '#eef2ff';
        google.style.border = '2px solid #e5e7eb';
        google.style.background = '#fff';
    }
}
</script>
@endpush
@endsection
