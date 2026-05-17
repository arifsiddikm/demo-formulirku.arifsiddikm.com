@extends('layouts.dashboard')
@section('title', 'Jawaban — ' . $form->title)
@section('page_title', 'Jawaban Form')
@section('page_subtitle', $form->title)

@section('header_actions')
<a href="{{ route('forms.export.excel', $form->id) }}" class="btn-secondary text-sm">
    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
    Export Excel
</a>
<a href="{{ route('forms.export.pdf', $form->id) }}" class="btn-secondary text-sm">
    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
    Export PDF
</a>
@endsection

@section('dashboard_content')
<div class="mb-4">
    <a href="{{ route('forms.edit', $form->id) }}" class="btn-secondary text-sm">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Kembali ke Editor
    </a>
</div>

@if($responses->isEmpty())
<div class="card py-16 text-center">
    <svg class="w-12 h-12 text-gray-300 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
    </svg>
    <p class="text-gray-500 font-medium">Belum ada jawaban</p>
    <p class="text-gray-400 text-sm mt-1">Bagikan link form kamu agar orang bisa mengisinya.</p>
</div>
@else
<div class="card overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100">
        <p class="text-sm text-gray-500">{{ $responses->total() }} responden total</p>
    </div>
    <div class="divide-y divide-gray-50">
        @foreach($responses as $i => $response)
        <div class="px-6 py-4">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center text-xs font-bold text-primary-700">
                        {{ $responses->firstItem() + $i }}
                    </div>
                    <div>
                        <p class="font-semibold text-sm text-gray-800">{{ $response->respondent_name ?? 'Anonim' }}</p>
                        <p class="text-xs text-gray-400">{{ $response->created_at->format('d M Y, H:i') }} · {{ $response->ip_address }}</p>
                    </div>
                </div>
                <button onclick="toggleResponse({{ $response->id }})" class="btn-secondary text-xs px-3 py-1.5">
                    Lihat Jawaban
                </button>
            </div>

            <!-- Answers (hidden by default) -->
            <div id="response-{{ $response->id }}" class="hidden mt-3 ml-11 space-y-3">
                @foreach($response->answers as $answer)
                @if($answer->field)
                <div class="bg-gray-50 rounded-xl p-3">
                    <p class="text-xs font-semibold text-gray-500 mb-1">{{ $answer->field->label }}</p>
                    @if($answer->file_path)
                        <a href="{{ Storage::url($answer->file_path) }}" target="_blank" class="text-primary-600 text-sm hover:underline font-medium">
                            📎 Lihat File
                        </a>
                    @else
                        <p class="text-sm text-gray-800">{{ $answer->value ?? '—' }}</p>
                    @endif
                </div>
                @endif
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $responses->links() }}
    </div>
</div>
@endif

@push('scripts')
<script>
function toggleResponse(id) {
    const el = document.getElementById('response-' + id);
    el.classList.toggle('hidden');
}
</script>
@endpush
@endsection
