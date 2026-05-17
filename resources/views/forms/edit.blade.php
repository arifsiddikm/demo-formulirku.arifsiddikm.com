@extends('layouts.app')
@section('title', 'Edit Form — ' . $form->title)

@push('styles')
<style>
.field-card { transition: all 0.2s; }
.field-card:hover { box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
.field-card.sortable-ghost { opacity: 0.4; background: #eef2ff; border: 2px dashed #6366f1; border-radius: 1rem; }
.field-card.sortable-chosen { box-shadow: 0 8px 25px rgba(99,102,241,0.2); }
</style>
@endpush

@section('content')
<div class="h-screen flex flex-col bg-gray-50">

    <!-- Top bar -->
    <header class="bg-white border-b border-gray-200 px-6 py-3 flex items-center justify-between flex-shrink-0 z-20">
        <div class="flex items-center gap-4">
            <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-gray-700 transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h1 class="font-display font-bold text-gray-900 text-base" id="form-title-display">{{ $form->title }}</h1>
                <p class="text-xs text-gray-500">
                    <span class="badge {{ $form->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $form->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                    &nbsp;·&nbsp; {{ $form->style === 'google' ? 'Google Style' : 'Typeform Style' }}
                </p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <!-- Tabs -->
            <div class="flex items-center gap-1 bg-gray-100 p-1 rounded-lg">
                <button onclick="switchTab('builder')" id="tab-builder" class="tab-btn active">Builder</button>
                <button onclick="switchTab('settings')" id="tab-settings" class="tab-btn">Pengaturan</button>
                <button onclick="switchTab('customize')" id="tab-customize" class="tab-btn">Tampilan</button>
            </div>
            <a href="{{ route('forms.show', $form->slug) }}" target="_blank" class="btn-secondary text-sm">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                Preview
            </a>
            <button onclick="saveFields()" id="save-btn" class="btn-primary text-sm">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Simpan
            </button>
        </div>
    </header>

    <div class="flex flex-1 overflow-hidden">

        <!-- ====== TAB: BUILDER ====== -->
        <div id="panel-builder" style="display:flex; flex:1; overflow:hidden;">
            <!-- Field palette (left) -->
            <aside class="w-56 bg-white border-r border-gray-100 flex flex-col overflow-y-auto flex-shrink-0">
                <div class="p-4 border-b border-gray-100">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Tambah Field</p>
                </div>
                <div class="p-3 space-y-1">
                    @php
                    $fieldTypes = [
                        ['type'=>'text','label'=>'Teks Singkat','icon'=>'M4 6h16M4 12h16M4 18h7'],
                        ['type'=>'textarea','label'=>'Teks Panjang','icon'=>'M4 6h16M4 10h16M4 14h16M4 18h16'],
                        ['type'=>'number','label'=>'Angka','icon'=>'M7 20l4-16m2 16l4-16M6 9h14M4 15h14'],
                        ['type'=>'email','label'=>'Email','icon'=>'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
                        ['type'=>'select','label'=>'Dropdown','icon'=>'M19 9l-7 7-7-7'],
                        ['type'=>'radio','label'=>'Pilihan Ganda','icon'=>'M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10zm0-6a4 4 0 100-8 4 4 0 000 8z'],
                        ['type'=>'checkbox','label'=>'Kotak Centang','icon'=>'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                        ['type'=>'file','label'=>'Upload File','icon'=>'M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12'],
                        ['type'=>'quote','label'=>'Kutipan','icon'=>'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z'],
                        ['type'=>'cover','label'=>'Sampul Form','icon'=>'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'],
                        ['type'=>'ending','label'=>'Halaman Akhir','icon'=>'M5 13l4 4L19 7'],
                    ];
                    @endphp
                    @foreach($fieldTypes as $ft)
                    <button onclick="addField('{{ $ft['type'] }}', '{{ $ft['label'] }}')"
                        class="w-full flex items-center gap-3 px-3 py-2.5 text-sm text-gray-700 hover:bg-primary-50 hover:text-primary-700 rounded-xl transition-all font-medium text-left">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $ft['icon'] }}"/>
                        </svg>
                        {{ $ft['label'] }}
                    </button>
                    @endforeach
                </div>
            </aside>

            <!-- Builder canvas (center) -->
            <main class="flex-1 overflow-y-auto p-6">
                <div class="max-w-2xl mx-auto">
                    <!-- Form header preview -->
                    <div class="card p-6 mb-4" id="form-header-card">
                        @if($form->cover_image)
                        <img src="{{ Storage::url($form->cover_image) }}" class="w-full h-32 object-cover rounded-xl mb-4">
                        @endif
                        <h2 class="font-display font-bold text-xl text-gray-900 mb-1">{{ $form->title }}</h2>
                        @if($form->description)
                        <p class="text-gray-500 text-sm">{{ $form->description }}</p>
                        @endif
                    </div>

                    <!-- Fields container -->
                    <div id="fields-container" class="space-y-3">
                        @foreach($fields as $field)
                        @include('forms.partials.field-card', ['field' => $field])
                        @endforeach
                    </div>

                    @if($fields->isEmpty())
                    <div id="empty-state" class="text-center py-16 border-2 border-dashed border-gray-200 rounded-2xl">
                        <svg class="w-12 h-12 text-gray-300 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <p class="text-gray-500 font-medium">Belum ada field</p>
                        <p class="text-gray-400 text-sm mt-1">Klik jenis field di kiri untuk menambahkan</p>
                    </div>
                    @endif
                </div>
            </main>
        </div>

        <!-- ====== TAB: SETTINGS ====== -->
        <div id="panel-settings" style="display:none; flex:1; overflow-y:auto; padding:1.5rem;">
            <div class="max-w-xl mx-auto">
                <div class="card p-6 space-y-5">
                    <h3 class="font-display font-semibold text-gray-900">Pengaturan Form</h3>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Judul Form</label>
                        <input type="text" id="setting-title" value="{{ $form->title }}" class="input-field">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Deskripsi</label>
                        <textarea id="setting-desc" rows="3" class="input-field resize-none">{{ $form->description }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Pesan Konfirmasi</label>
                        <input type="text" id="setting-confirm" value="{{ $form->confirmation_message }}" class="input-field">
                    </div>
                    <div class="flex items-center justify-between py-3 border-t border-gray-100">
                        <div>
                            <p class="font-semibold text-gray-800 text-sm">Terima Jawaban</p>
                            <p class="text-xs text-gray-500">Izinkan responden mengisi form</p>
                        </div>
                        <label class="toggle-wrap">
                            <input type="checkbox" id="setting-accept" {{ $form->accept_responses ? 'checked' : '' }}>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between py-3 border-t border-gray-100">
                        <div>
                            <p class="font-semibold text-gray-800 text-sm">Form Aktif</p>
                            <p class="text-xs text-gray-500">Form bisa diakses publik</p>
                        </div>
                        <label class="toggle-wrap">
                            <input type="checkbox" id="setting-active" {{ $form->is_active ? 'checked' : '' }}>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-700 mb-2">Link Form</p>
                        <div class="flex gap-2">
                            <input type="text" value="{{ route('forms.show', $form->slug) }}" readonly
                                id="form-link" class="input-field bg-gray-50 text-sm">
                            <button onclick="copyLink()" class="btn-secondary flex-shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                Salin
                            </button>
                        </div>
                    </div>
                    <button onclick="saveSettings()" class="btn-primary w-full justify-center py-2.5">Simpan Pengaturan</button>
                </div>
            </div>
        </div>

        <!-- ====== TAB: CUSTOMIZE ====== -->
        <div id="panel-customize" style="display:none; flex:1; overflow-y:auto; padding:1.5rem;">
            <div class="max-w-xl mx-auto">
                <div class="card p-6 space-y-5">
                    <h3 class="font-display font-semibold text-gray-900">Kustomisasi Tampilan</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Warna Latar</label>
                            <div class="flex gap-2">
                                <input type="color" id="color-bg" value="{{ $form->bg_color }}"
                                    class="w-10 h-10 rounded-lg border border-gray-200 cursor-pointer p-0.5">
                                <input type="text" id="color-bg-text" value="{{ $form->bg_color }}"
                                    class="input-field text-sm font-mono flex-1">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Warna Teks</label>
                            <div class="flex gap-2">
                                <input type="color" id="color-text" value="{{ $form->text_color }}"
                                    class="w-10 h-10 rounded-lg border border-gray-200 cursor-pointer p-0.5">
                                <input type="text" id="color-text-text" value="{{ $form->text_color }}"
                                    class="input-field text-sm font-mono flex-1">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Warna Aksen</label>
                            <div class="flex gap-2">
                                <input type="color" id="color-accent" value="{{ $form->accent_color }}"
                                    class="w-10 h-10 rounded-lg border border-gray-200 cursor-pointer p-0.5">
                                <input type="text" id="color-accent-text" value="{{ $form->accent_color }}"
                                    class="input-field text-sm font-mono flex-1">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Warna Tombol</label>
                            <div class="flex gap-2">
                                <input type="color" id="color-button" value="{{ $form->button_color }}"
                                    class="w-10 h-10 rounded-lg border border-gray-200 cursor-pointer p-0.5">
                                <input type="text" id="color-button-text" value="{{ $form->button_color }}"
                                    class="input-field text-sm font-mono flex-1">
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Gambar Sampul</label>
                        <input type="file" id="cover-image" accept="image/*"
                            class="block w-full text-sm text-gray-700 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100 cursor-pointer">
                    </div>
                    <button onclick="saveCustomize()" class="btn-primary w-full justify-center py-2.5">Simpan Tampilan</button>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Field edit modal -->
<div id="field-modal" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg max-h-screen overflow-y-auto">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-display font-semibold text-gray-900">Edit Field</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="p-6 space-y-4" id="modal-body">
            <!-- Filled dynamically -->
        </div>
        <div class="p-6 border-t border-gray-100 flex justify-end gap-3">
            <button onclick="closeModal()" class="btn-secondary">Batal</button>
            <button onclick="saveFieldEdit()" class="btn-primary">Simpan</button>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<script>
const FORM_ID = {{ $form->id }};
let fields = @json($fieldsData);
let editingUid = null; // Track by UID not index — drag-safe

// === Stable UID system ===
// DB fields already have _uid = 'db_{id}' from controller.
// New fields (not yet saved) get a random UID.
function genUid() {
    return 'f_' + Math.random().toString(36).slice(2, 10) + '_' + Date.now();
}
// Safety: ensure every field has a _uid (in case older data lacks it)
fields.forEach(f => {
    if (!f._uid) f._uid = f.id ? ('db_' + f.id) : genUid();
});

// === Lookup by UID (always reliable after drag) ===
function getFieldByUid(uid) { return fields.find(f => f._uid === uid); }
function getCardByUid(uid)  { return container.querySelector(`[data-field-uid="${uid}"]`); }

// Sync color pickers with text inputs
['bg','text','accent','button'].forEach(k => {
    const picker = document.getElementById('color-'+k);
    const text   = document.getElementById('color-'+k+'-text');
    if (picker && text) {
        picker.addEventListener('input', () => text.value = picker.value);
        text.addEventListener('change', () => picker.value = text.value);
    }
});

// === Sortable — sync fields[] order from DOM after drag ===
const container = document.getElementById('fields-container');
if (container) {
    Sortable.create(container, {
        animation: 150,
        handle: '.drag-handle',
        ghostClass: 'sortable-ghost',
        chosenClass: 'sortable-chosen',
        onEnd: function() {
            // Rebuild fields[] in DOM order using UID
            const cards = container.querySelectorAll('[data-field-uid]');
            const reordered = [];
            cards.forEach(c => {
                const f = getFieldByUid(c.dataset.fieldUid);
                if (f) reordered.push(f);
            });
            fields = reordered;
            // No need to rebuild cards — UIDs stay correct
        }
    });
}

function addField(type, label) {
    const newField = {
        id: null, _uid: genUid(),
        type, label,
        description: '', placeholder: '', required: false,
        options: ['radio','checkbox','select'].includes(type) ? ['Opsi 1','Opsi 2'] : null,
        settings: {}
    };
    fields.push(newField);
    container.insertAdjacentHTML('beforeend', buildFieldCard(newField));
    const emptyState = document.getElementById('empty-state');
    if (emptyState) emptyState.style.display = 'none';
    Swal.fire({ icon:'success', toast:true, position:'top-end', title: label + ' ditambahkan', timer:1200, showConfirmButton:false });
}

function buildFieldCard(field) {
    const uid = field._uid;
    const typeLabels = {text:'Teks Singkat',textarea:'Teks Panjang',number:'Angka',email:'Email',
        select:'Dropdown',radio:'Pilihan Ganda',checkbox:'Kotak Centang',file:'Upload File',
        quote:'Kutipan',cover:'Sampul',ending:'Halaman Akhir'};
    const optPreview = field.options
        ? `<p class="text-xs text-gray-400 mt-1">${field.options.slice(0,3).join(', ')}${field.options.length > 3 ? '...' : ''}</p>`
        : '';
    const descHtml = field.description
        ? `<p class="text-sm text-gray-500 truncate">${escHtml(field.description)}</p>`
        : '';
    return `
    <div class="field-card card p-4" data-field-uid="${uid}">
        <div class="flex items-start gap-3">
            <div class="drag-handle cursor-grab text-gray-300 hover:text-gray-500 mt-1 flex-shrink-0">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M7 2a2 2 0 110 4 2 2 0 010-4zM13 2a2 2 0 110 4 2 2 0 010-4zM7 8a2 2 0 110 4 2 2 0 010-4zM13 8a2 2 0 110 4 2 2 0 010-4zM7 14a2 2 0 110 4 2 2 0 010-4zM13 14a2 2 0 110 4 2 2 0 010-4z"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 mb-1">
                    <span class="badge" style="background:#eef2ff;color:#4f46e5;font-size:.75rem;">${typeLabels[field.type] || field.type}</span>
                    ${field.required ? '<span class="badge" style="background:#fef2f2;color:#ef4444;font-size:.75rem;">Wajib</span>' : ''}
                </div>
                <p class="font-semibold text-gray-800 truncate">${escHtml(field.label) || 'Pertanyaan'}</p>
                ${descHtml}
                ${optPreview}
            </div>
            <div class="flex items-center gap-1.5 flex-shrink-0">
                <button type="button" onclick="editField('${uid}')"
                    style="padding:.375rem; color:#9ca3af; background:transparent; border:none; border-radius:.5rem; cursor:pointer; transition:all .15s;"
                    onmouseover="this.style.color='#4f46e5';this.style.background='#eef2ff';"
                    onmouseout="this.style.color='#9ca3af';this.style.background='transparent';">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </button>
                <button type="button" onclick="removeField('${uid}')"
                    style="padding:.375rem; color:#9ca3af; background:transparent; border:none; border-radius:.5rem; cursor:pointer; transition:all .15s;"
                    onmouseover="this.style.color='#ef4444';this.style.background='#fef2f2';"
                    onmouseout="this.style.color='#9ca3af';this.style.background='transparent';">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
            </div>
        </div>
    </div>`;
}

// HTML escape helper
function escHtml(str) {
    if (!str) return '';
    return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// === Edit field by UID — never by index ===
function editField(uid) {
    const f = getFieldByUid(uid);
    if (!f) { console.warn('editField: UID not found', uid); return; }
    editingUid = uid;
    const hasOptions = ['radio','checkbox','select'].includes(f.type);
    let modalHTML = `
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Label / Pertanyaan</label>
            <input type="text" id="edit-label" value="${escHtml(f.label || '')}" class="input-field">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Deskripsi (opsional)</label>
            <input type="text" id="edit-desc" value="${escHtml(f.description || '')}" class="input-field">
        </div>`;
    if (!['quote','cover','ending'].includes(f.type)) {
        modalHTML += `
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Placeholder</label>
            <input type="text" id="edit-placeholder" value="${escHtml(f.placeholder || '')}" class="input-field">
        </div>
        <div style="display:flex; align-items:center; gap:.75rem;">
            <input type="checkbox" id="edit-required" ${f.required ? 'checked' : ''} style="width:1rem;height:1rem;accent-color:#4f46e5;cursor:pointer;">
            <label for="edit-required" class="text-sm font-semibold text-gray-700" style="cursor:pointer;">Wajib diisi</label>
        </div>`;
    }
    if (hasOptions) {
        const opts = (f.options || []).join('\n');
        modalHTML += `
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Opsi (satu per baris)</label>
            <textarea id="edit-options" rows="5" class="input-field" style="resize:vertical; font-family:monospace; font-size:.875rem;">${escHtml(opts)}</textarea>
        </div>`;
    }
    document.getElementById('modal-body').innerHTML = modalHTML;
    document.getElementById('field-modal').classList.remove('hidden');
    document.getElementById('field-modal').classList.add('flex');
    // Focus first input
    setTimeout(() => document.getElementById('edit-label')?.focus(), 50);
}

function saveFieldEdit() {
    if (!editingUid) return;
    const f = getFieldByUid(editingUid);
    if (!f) return;

    f.label       = document.getElementById('edit-label')?.value ?? f.label;
    f.description = document.getElementById('edit-desc')?.value ?? '';
    f.placeholder = document.getElementById('edit-placeholder')?.value ?? '';
    f.required    = document.getElementById('edit-required')?.checked ?? false;
    if (['radio','checkbox','select'].includes(f.type)) {
        f.options = document.getElementById('edit-options').value
            .split('\n').map(s => s.trim()).filter(Boolean);
    }

    // Re-render only this card (found by UID — drag-safe)
    const card = getCardByUid(editingUid);
    if (card) card.outerHTML = buildFieldCard(f);

    closeModal();
    Swal.fire({ icon:'success', toast:true, position:'top-end', title:'Field diperbarui', timer:1200, showConfirmButton:false });
}

// === Remove field by UID ===
function removeField(uid) {
    const f = getFieldByUid(uid);
    if (!f) return;
    Swal.fire({
        title: 'Hapus "' + (f.label || 'field') + '"?',
        icon: 'warning', showCancelButton: true,
        confirmButtonColor: '#ef4444', cancelButtonColor: '#6b7280',
        confirmButtonText: 'Hapus', cancelButtonText: 'Batal',
    }).then(r => {
        if (r.isConfirmed) {
            // Remove from fields[] by UID
            fields = fields.filter(x => x._uid !== uid);
            // Remove DOM card by UID
            const card = getCardByUid(uid);
            if (card) card.remove();
            if (fields.length === 0) {
                const emptyState = document.getElementById('empty-state');
                if (emptyState) emptyState.style.display = '';
            }
        }
    });
}

function closeModal() {
    document.getElementById('field-modal').classList.add('hidden');
    document.getElementById('field-modal').classList.remove('flex');
    editingUid = null;
}

async function saveFields() {
    const btn = document.getElementById('save-btn');
    btn.disabled = true;
    btn.innerHTML = '<svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg> Menyimpan...';

    // Collect order from DOM using UID (accurate after any drag)
    const cards = container.querySelectorAll('[data-field-uid]');
    let ordered = [];
    cards.forEach(c => {
        const f = getFieldByUid(c.dataset.fieldUid);
        if (f) ordered.push(f);
    });

    try {
        const resp = await fetch(`/forms/${FORM_ID}/fields`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            body: JSON.stringify({ fields: ordered })
        });
        const data = await resp.json();
        if (data.success) {
            Swal.fire({ icon:'success', toast:true, position:'top-end', title:'Form disimpan!', timer:1500, showConfirmButton:false });
        }
    } catch(e) {
        Swal.fire({ icon:'error', title:'Gagal menyimpan', text: e.message });
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Simpan';
    }
}

async function saveSettings() {
    const data = new FormData();
    data.append('_method','PUT');
    data.append('title', document.getElementById('setting-title').value);
    data.append('description', document.getElementById('setting-desc').value);
    data.append('confirmation_message', document.getElementById('setting-confirm').value);
    data.append('is_active', document.getElementById('setting-active').checked ? '1' : '0');
    data.append('accept_responses', document.getElementById('setting-accept').checked ? '1' : '0');
    try {
        const resp = await fetch(`/forms/${FORM_ID}`, { method:'POST', headers:{'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content}, body: data });
        const res = await resp.json();
        if (res.success) Swal.fire({icon:'success',toast:true,position:'top-end',title:'Pengaturan disimpan!',timer:1500,showConfirmButton:false});
    } catch(e) { Swal.fire({icon:'error',title:'Gagal'}); }
}

async function saveCustomize() {
    const data = new FormData();
    data.append('_method','PUT');
    data.append('bg_color', document.getElementById('color-bg').value);
    data.append('text_color', document.getElementById('color-text').value);
    data.append('accent_color', document.getElementById('color-accent').value);
    data.append('button_color', document.getElementById('color-button').value);
    const coverFile = document.getElementById('cover-image').files[0];
    if (coverFile) data.append('cover_image', coverFile);
    try {
        const resp = await fetch(`/forms/${FORM_ID}`, { method:'POST', headers:{'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content}, body: data });
        const res = await resp.json();
        if (res.success) Swal.fire({icon:'success',toast:true,position:'top-end',title:'Tampilan disimpan!',timer:1500,showConfirmButton:false});
    } catch(e) { Swal.fire({icon:'error',title:'Gagal'}); }
}

function copyLink() {
    const link = document.getElementById('form-link').value;
    navigator.clipboard.writeText(link);
    Swal.fire({ icon:'success', toast:true, position:'top-end', title:'Link disalin!', timer:1200, showConfirmButton:false });
}

function switchTab(tab) {
    ['builder','settings','customize'].forEach(t => {
        const p = document.getElementById('panel-'+t);
        if (p) p.style.display = 'none';
        document.getElementById('tab-'+t)?.classList.remove('active');
    });
    const panel = document.getElementById('panel-'+tab);
    if (panel) panel.style.display = (tab === 'builder') ? 'flex' : 'block';
    document.getElementById('tab-'+tab)?.classList.add('active');
}
</script>
@endpush
@endsection
