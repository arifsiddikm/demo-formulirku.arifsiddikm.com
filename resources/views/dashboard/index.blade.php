@extends('layouts.dashboard')
@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Selamat datang, ' . auth()->user()->name . '!')

@section('dashboard_content')
<!-- Stats -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
    <div class="card p-6 flex items-center gap-4">
        <div class="w-12 h-12 bg-primary-50 rounded-2xl flex items-center justify-center flex-shrink-0">
            <svg class="w-6 h-6 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </div>
        <div>
            <p class="text-sm text-gray-500 font-medium">Total Form</p>
            <p class="font-display font-bold text-2xl text-gray-900">{{ $totalForms }}</p>
        </div>
    </div>
    <div class="card p-6 flex items-center gap-4">
        <div class="w-12 h-12 bg-green-50 rounded-2xl flex items-center justify-center flex-shrink-0">
            <svg class="w-6 h-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </div>
        <div>
            <p class="text-sm text-gray-500 font-medium">Total Responden</p>
            <p class="font-display font-bold text-2xl text-gray-900">{{ $totalResponses }}</p>
        </div>
    </div>
    <div class="card p-6 flex items-center gap-4">
        <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center flex-shrink-0">
            <svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div>
            <p class="text-sm text-gray-500 font-medium">Form Aktif</p>
            <p class="font-display font-bold text-2xl text-gray-900">{{ $activeForms }}</p>
        </div>
    </div>
</div>

<!-- Forms list -->
<div class="card overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <h2 class="font-display font-semibold text-gray-900">Form Saya</h2>
        <a href="{{ route('forms.create') }}" class="btn-primary text-sm">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Buat Form Baru
        </a>
    </div>

    @if($forms->isEmpty())
    <div class="py-16 text-center">
        <div class="w-16 h-16 bg-gray-100 rounded-3xl flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
            </svg>
        </div>
        <h3 class="font-display font-semibold text-gray-700 mb-2">Belum ada form</h3>
        <p class="text-gray-500 text-sm mb-6">Buat form pertama kamu sekarang!</p>
        <a href="{{ route('forms.create') }}" class="btn-primary">Buat Form Pertama</a>
    </div>
    @else
    <div class="divide-y divide-gray-50">
        @foreach($forms as $form)
        <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50/50 transition-colors">
            <div class="flex items-center gap-4 min-w-0">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0"
                     style="background-color: {{ $form->accent_color }}20;">
                    <svg class="w-5 h-5" style="color: {{ $form->accent_color }};" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="font-semibold text-gray-900 truncate">{{ $form->title }}</p>
                    <div class="flex items-center gap-3 mt-0.5">
                        <span class="badge {{ $form->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                            {{ $form->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                        <span class="text-xs text-gray-400">{{ $form->style === 'google' ? 'Google Style' : 'Typeform Style' }}</span>
                        <span class="text-xs text-gray-400">{{ $form->responses_count }} responden</span>
                        <span class="text-xs text-gray-400">{{ $form->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-2 flex-shrink-0 ml-4">
                <a href="{{ route('forms.show', $form->slug) }}" target="_blank"
                   class="btn-secondary text-xs px-3 py-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    Preview
                </a>
                <a href="{{ route('forms.responses', $form->id) }}" class="btn-secondary text-xs px-3 py-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    Jawaban
                </a>
                <a href="{{ route('forms.edit', $form->id) }}" class="btn-primary text-xs px-3 py-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit
                </a>
                <button onclick="deleteForm({{ $form->id }})" class="btn-danger text-xs px-3 py-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>

@push('scripts')
<script>
function deleteForm(id) {
    Swal.fire({
        title: 'Hapus Form?', text: 'Form dan semua jawaban akan dihapus permanen!',
        icon: 'warning', showCancelButton: true,
        confirmButtonColor: '#ef4444', cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus!', cancelButtonText: 'Batal',
    }).then((result) => {
        if (result.isConfirmed) {
            const f = document.createElement('form');
            f.method = 'POST'; f.action = '/forms/' + id;
            f.innerHTML = '<input type="hidden" name="_token" value="{{ csrf_token() }}"><input type="hidden" name="_method" value="DELETE">';
            document.body.appendChild(f);
            f.submit();
        }
    });
}
</script>
@endpush
@endsection
