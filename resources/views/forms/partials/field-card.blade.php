@php
$typeLabels = [
    'text'     => 'Teks Singkat',
    'textarea' => 'Teks Panjang',
    'number'   => 'Angka',
    'email'    => 'Email',
    'select'   => 'Dropdown',
    'radio'    => 'Pilihan Ganda',
    'checkbox' => 'Kotak Centang',
    'file'     => 'Upload File',
    'quote'    => 'Kutipan',
    'cover'    => 'Sampul Form',
    'ending'   => 'Halaman Akhir',
];
// UID must match what JS assigns: db_{id} for existing DB fields
$uid = 'db_' . $field->id;
@endphp
<div class="field-card card p-4" data-field-uid="{{ $uid }}">
    <div class="flex items-start gap-3">
        <div class="drag-handle cursor-grab text-gray-300 hover:text-gray-500 mt-1 flex-shrink-0">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path d="M7 2a2 2 0 110 4 2 2 0 010-4zM13 2a2 2 0 110 4 2 2 0 010-4zM7 8a2 2 0 110 4 2 2 0 010-4zM13 8a2 2 0 110 4 2 2 0 010-4zM7 14a2 2 0 110 4 2 2 0 010-4zM13 14a2 2 0 110 4 2 2 0 010-4z"/>
            </svg>
        </div>
        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2 mb-1">
                <span class="badge" style="background:#eef2ff; color:#4f46e5; font-size:.75rem;">
                    {{ $typeLabels[$field->type] ?? $field->type }}
                </span>
                @if($field->required)
                    <span class="badge" style="background:#fef2f2; color:#ef4444; font-size:.75rem;">Wajib</span>
                @endif
            </div>
            <p class="font-semibold text-gray-800 truncate">{{ $field->label ?: 'Pertanyaan' }}</p>
            @if($field->description)
                <p class="text-sm text-gray-500 truncate">{{ $field->description }}</p>
            @endif
            @if($field->options)
                <p class="text-xs text-gray-400 mt-1">
                    {{ implode(', ', array_slice($field->options, 0, 3)) }}{{ count($field->options) > 3 ? '...' : '' }}
                </p>
            @endif
        </div>
        <div class="flex items-center gap-1.5 flex-shrink-0">
            <button type="button" onclick="editField('{{ $uid }}')"
                style="padding:.375rem; color:#9ca3af; background:transparent; border:none; border-radius:.5rem; cursor:pointer; transition:all .15s;"
                onmouseover="this.style.color='#4f46e5';this.style.background='#eef2ff';"
                onmouseout="this.style.color='#9ca3af';this.style.background='transparent';"
                title="Edit field">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </button>
            <button type="button" onclick="removeField('{{ $uid }}')"
                style="padding:.375rem; color:#9ca3af; background:transparent; border:none; border-radius:.5rem; cursor:pointer; transition:all .15s;"
                onmouseover="this.style.color='#ef4444';this.style.background='#fef2f2';"
                onmouseout="this.style.color='#9ca3af';this.style.background='transparent';"
                title="Hapus field">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </button>
        </div>
    </div>
</div>
