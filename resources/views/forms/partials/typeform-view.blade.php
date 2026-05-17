@push('styles')
<style>
    :root {
        --tf-bg:     {{ $form->bg_color ?? '#0f0f1a' }};
        --tf-text:   {{ $form->text_color ?? '#ffffff' }};
        --tf-accent: {{ $form->accent_color ?? '#6366f1' }};
        --tf-btn:    {{ $form->button_color ?? '#6366f1' }};
    }

    html, body { height: 100%; overflow: hidden; }

    .tf-wrap {
        position: fixed; inset: 0;
        background: var(--tf-bg);
        color: var(--tf-text);
        font-family: 'DM Sans', sans-serif;
    }

    /* Progress */
    .tf-progress-track {
        position: fixed; top: 0; left: 0; right: 0; height: 3px;
        background: rgba(255,255,255,.12); z-index: 100;
    }
    .tf-progress-fill {
        height: 100%; transition: width .5s ease;
        background: var(--tf-accent);
    }

    /* Slides */
    .tf-slide {
        position: fixed; inset: 0;
        display: flex; align-items: center; justify-content: center;
        padding: 2rem;
        transition: transform .5s cubic-bezier(.4,0,.2,1), opacity .4s ease;
    }
    .tf-slide.state-active  { transform: translateY(0);     opacity: 1; pointer-events: all; }
    .tf-slide.state-above   { transform: translateY(-100vh); opacity: 0; pointer-events: none; }
    .tf-slide.state-below   { transform: translateY(100vh);  opacity: 0; pointer-events: none; }

    .tf-inner { width: 100%; max-width: 38rem; }

    /* Question header */
    .tf-q-num {
        font-size: .8125rem; font-weight: 700; margin-bottom: .875rem;
        display: flex; align-items: center; gap: .375rem;
        color: var(--tf-accent); opacity: .85;
    }
    .tf-q-num svg { width: .875rem; height: .875rem; }

    .tf-q-label {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: clamp(1.25rem, 4vw, 1.75rem);
        font-weight: 700; line-height: 1.35;
        margin-bottom: .5rem; color: var(--tf-text);
    }
    .tf-q-desc {
        font-size: .9375rem; line-height: 1.6; margin-bottom: 1.5rem;
        color: var(--tf-text); opacity: .6;
    }

    /* ===== TEXT / NUMBER / EMAIL INPUT ===== */
    .tf-input {
        width: 100%; background: transparent;
        border: none; border-bottom: 2px solid rgba(255,255,255,.25);
        padding: .875rem 0; font-size: 1.125rem; font-weight: 400;
        outline: none; color: var(--tf-text);
        font-family: 'DM Sans', sans-serif;
        transition: border-color .2s;
        caret-color: var(--tf-accent);
    }
    .tf-input::placeholder { color: var(--tf-text); opacity: .3; }
    .tf-input:focus { border-bottom-color: var(--tf-accent); }

    /* ===== TEXTAREA ===== */
    .tf-textarea {
        width: 100%; background: rgba(255,255,255,.06);
        border: 1.5px solid rgba(255,255,255,.2);
        border-radius: .875rem; padding: 1rem 1.125rem;
        font-size: 1rem; color: var(--tf-text);
        font-family: 'DM Sans', sans-serif;
        outline: none; resize: none; min-height: 7rem;
        transition: border-color .2s, background .2s;
        caret-color: var(--tf-accent);
    }
    .tf-textarea::placeholder { color: var(--tf-text); opacity: .3; }
    .tf-textarea:focus { border-color: var(--tf-accent); background: rgba(255,255,255,.09); }

    /* ===== SELECT ===== */
    .tf-select-wrap { position: relative; }
    .tf-select {
        width: 100%; background: rgba(255,255,255,.08);
        border: 1.5px solid rgba(255,255,255,.2);
        border-radius: .875rem; padding: .875rem 2.75rem .875rem 1.125rem;
        font-size: 1rem; color: var(--tf-text);
        font-family: 'DM Sans', sans-serif;
        outline: none; cursor: pointer; appearance: none;
        transition: border-color .2s, background .2s;
    }
    .tf-select option { background: #1a1a2e; color: #fff; padding: .5rem; }
    .tf-select:focus { border-color: var(--tf-accent); background: rgba(255,255,255,.12); }
    .tf-select-chevron {
        position: absolute; right: 1rem; top: 50%; transform: translateY(-50%);
        pointer-events: none; opacity: .6; color: var(--tf-text);
    }

    /* ===== RADIO OPTIONS ===== */
    .tf-radio-group { display: flex; flex-direction: column; gap: .625rem; }
    .tf-radio-label {
        display: flex; align-items: center; gap: .875rem;
        padding: .875rem 1.125rem; border-radius: .875rem;
        border: 1.5px solid rgba(255,255,255,.18);
        cursor: pointer; transition: all .15s; user-select: none;
        background: rgba(255,255,255,.04);
        color: var(--tf-text);
    }
    .tf-radio-label:hover { background: rgba(255,255,255,.10); border-color: rgba(255,255,255,.4); }
    .tf-radio-label.selected {
        border-color: var(--tf-accent);
        background: rgba(99,102,241,.18);
    }
    .tf-radio-label input[type="radio"] { position: absolute; opacity: 0; pointer-events: none; }
    .tf-radio-letter {
        width: 2rem; height: 2rem; border-radius: .5rem; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center;
        font-size: .8125rem; font-weight: 700;
        border: 1.5px solid rgba(255,255,255,.3);
        background: rgba(255,255,255,.05);
        transition: all .15s;
    }
    .tf-radio-label.selected .tf-radio-letter {
        background: var(--tf-accent);
        border-color: var(--tf-accent);
        color: #fff;
    }
    .tf-radio-label span { font-size: .9375rem; font-weight: 500; }

    /* ===== CHECKBOX OPTIONS ===== */
    .tf-check-group { display: flex; flex-direction: column; gap: .625rem; }
    .tf-check-label {
        display: flex; align-items: center; gap: .875rem;
        padding: .875rem 1.125rem; border-radius: .875rem;
        border: 1.5px solid rgba(255,255,255,.18);
        cursor: pointer; transition: all .15s; user-select: none;
        background: rgba(255,255,255,.04);
        color: var(--tf-text);
    }
    .tf-check-label:hover { background: rgba(255,255,255,.10); border-color: rgba(255,255,255,.4); }
    .tf-check-label.checked {
        border-color: var(--tf-accent);
        background: rgba(99,102,241,.18);
    }
    .tf-check-label input[type="checkbox"] { position: absolute; opacity: 0; pointer-events: none; }
    .tf-check-box {
        width: 1.375rem; height: 1.375rem; border-radius: .375rem; flex-shrink: 0;
        border: 1.5px solid rgba(255,255,255,.35);
        background: rgba(255,255,255,.05);
        display: flex; align-items: center; justify-content: center;
        transition: all .15s;
    }
    .tf-check-label.checked .tf-check-box {
        background: var(--tf-accent); border-color: var(--tf-accent);
    }
    .tf-check-box svg { width: .75rem; height: .75rem; color: #fff; display: none; }
    .tf-check-label.checked .tf-check-box svg { display: block; }
    .tf-check-label span { font-size: .9375rem; font-weight: 500; }

    /* ===== FILE UPLOAD ===== */
    .tf-file-zone {
        border: 2px dashed rgba(255,255,255,.25); border-radius: 1rem;
        padding: 2rem 1.5rem; text-align: center; cursor: pointer;
        transition: all .2s; background: rgba(255,255,255,.04);
    }
    .tf-file-zone:hover { border-color: var(--tf-accent); background: rgba(99,102,241,.1); }
    .tf-file-zone input { display: none; }
    .tf-file-zone p { font-size: .9375rem; opacity: .6; margin-top: .5rem; }

    /* ===== OK / NEXT BUTTON ===== */
    .tf-btn-ok {
        display: inline-flex; align-items: center; gap: .625rem;
        padding: .75rem 1.5rem; border-radius: .875rem; border: none;
        font-weight: 700; font-size: .9375rem; cursor: pointer;
        font-family: 'DM Sans', sans-serif;
        background: var(--tf-accent); color: #fff;
        transition: opacity .15s, transform .15s;
        margin-top: 1.5rem;
        box-shadow: 0 4px 20px rgba(0,0,0,.25);
    }
    .tf-btn-ok:hover { opacity: .88; transform: translateY(-1px); }
    .tf-btn-ok:active { transform: translateY(0); }
    .tf-btn-ok .ok-check {
        width: 1.25rem; height: 1.25rem; background: rgba(255,255,255,.25);
        border-radius: .375rem; display: flex; align-items: center; justify-content: center;
    }
    .tf-btn-ok .ok-check svg { width: .75rem; height: .75rem; }

    .tf-hint {
        display: inline-flex; align-items: center; gap: .375rem;
        font-size: .8rem; opacity: .4; margin-top: .75rem; margin-left: .25rem;
        vertical-align: middle;
    }
    .tf-hint kbd {
        background: rgba(255,255,255,.15); border: 1px solid rgba(255,255,255,.25);
        border-radius: .25rem; padding: .1rem .4rem; font-size: .75rem;
        font-family: monospace;
    }

    /* ===== NAVIGATION ARROWS ===== */
    .tf-nav {
        position: fixed; bottom: 1.5rem; right: 1.5rem;
        display: flex; flex-direction: column; gap: .5rem; z-index: 50;
    }
    .tf-nav-btn {
        width: 2.625rem; height: 2.625rem; border-radius: .75rem; border: none; cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        transition: all .15s; font-family: 'DM Sans', sans-serif;
        background: rgba(255,255,255,.12); color: var(--tf-text);
    }
    .tf-nav-btn:hover { background: rgba(255,255,255,.22); transform: scale(1.05); }
    .tf-nav-btn:disabled { opacity: .25; cursor: not-allowed; transform: none; }
    .tf-nav-btn svg { width: 1.125rem; height: 1.125rem; }

    /* ===== COVER / START ===== */
    .tf-cover-inner { text-align: center; }
    .tf-cover-title {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: clamp(2rem, 6vw, 3.5rem);
        font-weight: 800; line-height: 1.15; margin-bottom: 1rem;
        color: var(--tf-text);
    }
    .tf-cover-desc { font-size: 1.0625rem; opacity: .65; margin-bottom: 2.5rem; line-height: 1.6; }
    .tf-btn-start {
        display: inline-flex; align-items: center; gap: .75rem;
        padding: .9375rem 2rem; border-radius: 1rem; border: none;
        font-weight: 700; font-size: 1.0625rem; cursor: pointer;
        font-family: 'DM Sans', sans-serif;
        background: var(--tf-accent); color: #fff;
        transition: opacity .15s, transform .15s;
        box-shadow: 0 8px 32px rgba(0,0,0,.3);
    }
    .tf-btn-start:hover { opacity: .9; transform: translateY(-2px); }
    .tf-btn-start svg { width: 1.125rem; height: 1.125rem; }

    /* ===== SUBMIT SCREEN ===== */
    .tf-submit-screen { text-align: center; }
    .tf-submit-screen h2 {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 2rem; font-weight: 700; margin-bottom: .75rem;
        color: var(--tf-text);
    }
    .tf-submit-screen p { opacity: .6; margin-bottom: 2rem; font-size: 1rem; }
    .tf-btn-submit {
        display: inline-flex; align-items: center; gap: .75rem;
        padding: .9375rem 2.5rem; border-radius: 1rem; border: none;
        font-weight: 700; font-size: 1.0625rem; cursor: pointer;
        font-family: 'DM Sans', sans-serif;
        background: var(--tf-accent); color: #fff;
        transition: opacity .15s, transform .15s;
        box-shadow: 0 8px 32px rgba(0,0,0,.3);
    }
    .tf-btn-submit:hover { opacity: .9; transform: translateY(-2px); }

    /* ===== WATERMARK ===== */
    .tf-watermark {
        position: fixed; bottom: 1.25rem; left: 50%; transform: translateX(-50%);
        font-size: .75rem; opacity: .35; white-space: nowrap; z-index: 50;
        color: var(--tf-text);
    }
    .tf-watermark a { color: var(--tf-text); font-weight: 600; text-decoration: none; }
    .tf-watermark a:hover { opacity: .8; }

    /* Error box */
    .tf-errors {
        background: rgba(239,68,68,.15); border: 1px solid rgba(239,68,68,.4);
        border-radius: .875rem; padding: 1rem 1.25rem;
        color: #fca5a5; font-size: .875rem; margin-bottom: 1.5rem;
    }
</style>
@endpush

<div class="tf-wrap">

    <!-- Progress bar -->
    <div class="tf-progress-track">
        <div class="tf-progress-fill" id="tf-progress" style="width:0%"></div>
    </div>

    <form action="{{ route('forms.submit', $form->slug) }}" method="POST"
          enctype="multipart/form-data" id="tf-form">
        @csrf

        @php
            $visibleFields = $form->fields->filter(fn($f) => !in_array($f->type, ['cover','ending']));
            $totalSlides   = $visibleFields->count() + 1; // +1 for submit screen
            $fieldIndex    = 0;
        @endphp

        {{-- ===== SLIDE 0: COVER ===== --}}
        <div class="tf-slide state-active" data-slide="0">
            <div class="tf-inner tf-cover-inner">
                @if($form->cover_image)
                    <div style="margin-bottom:1.75rem;">
                        <img src="{{ Storage::url($form->cover_image) }}"
                             style="width:6rem; height:6rem; border-radius:1.25rem; object-fit:cover; margin:0 auto; box-shadow:0 8px 32px rgba(0,0,0,.35);">
                    </div>
                @endif
                <h1 class="tf-cover-title">{{ $form->title }}</h1>
                @if($form->description)
                    <p class="tf-cover-desc">{{ $form->description }}</p>
                @endif
                <div style="display:flex; align-items:center; justify-content:center; gap:1rem; flex-wrap:wrap;">
                    <button type="button" onclick="tfNext()" class="tf-btn-start">
                        Mulai Sekarang
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </button>
                    @if($visibleFields->count() > 0)
                    <span style="font-size:.875rem; opacity:.45;">{{ $visibleFields->count() }} pertanyaan</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- ===== QUESTION SLIDES ===== --}}
        @foreach($form->fields as $field)
        @if(in_array($field->type, ['cover','ending'])) @continue @endif
        @php $fieldIndex++; @endphp

        <div class="tf-slide state-below" data-slide="{{ $fieldIndex }}">
            <div class="tf-inner">

                @if($errors->any() && $fieldIndex === 1)
                <div class="tf-errors">
                    @foreach($errors->all() as $e)<p>• {{ $e }}</p>@endforeach
                </div>
                @endif

                {{-- Question number --}}
                <div class="tf-q-num">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/></svg>
                    {{ $fieldIndex }}
                    @if($field->required)<span style="color:#ef4444; margin-left:.25rem;">*</span>@endif
                </div>

                <h2 class="tf-q-label">{{ $field->label }}</h2>

                @if($field->description)
                <p class="tf-q-desc">{{ $field->description }}</p>
                @endif

                {{-- ===== TEXT / NUMBER / EMAIL ===== --}}
                @if(in_array($field->type, ['text','number','email']))
                <input type="{{ $field->type }}" name="field_{{ $field->id }}"
                       class="tf-input"
                       placeholder="{{ $field->placeholder ?: 'Ketik jawaban di sini...' }}"
                       {{ $field->required ? 'required' : '' }}
                       onkeydown="if(event.key==='Enter'){event.preventDefault(); tfNext();}">
                <div>
                    <button type="button" onclick="tfNext()" class="tf-btn-ok">
                        <span>OK</span>
                        <span class="ok-check">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </span>
                    </button>
                    <span class="tf-hint">tekan <kbd>Enter ↵</kbd></span>
                </div>

                {{-- ===== TEXTAREA ===== --}}
                @elseif($field->type === 'textarea')
                <textarea name="field_{{ $field->id }}" class="tf-textarea"
                          placeholder="{{ $field->placeholder ?: 'Tulis jawaban panjang di sini...' }}"
                          {{ $field->required ? 'required' : '' }}></textarea>
                <div>
                    <button type="button" onclick="tfNext()" class="tf-btn-ok">
                        <span>OK</span>
                        <span class="ok-check">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </span>
                    </button>
                    <span class="tf-hint"><kbd>Shift</kbd>+<kbd>Enter</kbd> untuk baris baru</span>
                </div>

                {{-- ===== SELECT ===== --}}
                @elseif($field->type === 'select')
                <div class="tf-select-wrap">
                    <select name="field_{{ $field->id }}" class="tf-select" {{ $field->required ? 'required' : '' }}>
                        <option value="">Pilih salah satu...</option>
                        @foreach($field->options ?? [] as $opt)
                        <option value="{{ $opt }}">{{ $opt }}</option>
                        @endforeach
                    </select>
                    <span class="tf-select-chevron">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width:1.125rem; height:1.125rem;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                    </span>
                </div>
                <button type="button" onclick="tfNext()" class="tf-btn-ok">
                    <span>OK</span>
                    <span class="ok-check">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                    </span>
                </button>

                {{-- ===== RADIO ===== --}}
                @elseif($field->type === 'radio')
                <div class="tf-radio-group" id="radio-group-{{ $field->id }}">
                    @foreach($field->options ?? [] as $i => $opt)
                    <label class="tf-radio-label" onclick="selectRadio({{ $field->id }}, '{{ addslashes($opt) }}', this)">
                        <input type="radio" name="field_{{ $field->id }}" value="{{ $opt }}" {{ $field->required ? 'required' : '' }}>
                        <span class="tf-radio-letter">{{ chr(65 + $i) }}</span>
                        <span>{{ $opt }}</span>
                    </label>
                    @endforeach
                </div>
                <button type="button" onclick="tfNext()" class="tf-btn-ok">
                    <span>Lanjut</span>
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width:1.125rem; height:1.125rem;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </button>

                {{-- ===== CHECKBOX ===== --}}
                @elseif($field->type === 'checkbox')
                <div class="tf-check-group">
                    @foreach($field->options ?? [] as $opt)
                    <label class="tf-check-label" onclick="toggleCheck(this)">
                        <input type="checkbox" name="field_{{ $field->id }}[]" value="{{ $opt }}">
                        <span class="tf-check-box">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <span>{{ $opt }}</span>
                    </label>
                    @endforeach
                </div>
                <button type="button" onclick="tfNext()" class="tf-btn-ok" style="margin-top:1.25rem;">
                    <span>OK</span>
                    <span class="ok-check">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                    </span>
                </button>

                {{-- ===== FILE ===== --}}
                @elseif($field->type === 'file')
                <div class="tf-file-zone" onclick="document.getElementById('file-{{ $field->id }}').click()">
                    <svg style="width:2.5rem; height:2.5rem; margin:0 auto .75rem; opacity:.5; color:var(--tf-text);" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                    </svg>
                    <p>Klik untuk upload file</p>
                    <p style="font-size:.8125rem; opacity:.4; margin-top:.25rem;">atau seret file ke sini</p>
                    <input type="file" id="file-{{ $field->id }}" name="field_{{ $field->id }}"
                           {{ $field->required ? 'required' : '' }}
                           onchange="updateFileLabel(this, '{{ $field->id }}')">
                </div>
                <p id="file-label-{{ $field->id }}" style="font-size:.875rem; opacity:.6; margin-top:.5rem; color:var(--tf-text);"></p>
                <button type="button" onclick="tfNext()" class="tf-btn-ok">
                    <span>Lanjut</span>
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width:1.125rem; height:1.125rem;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </button>
                @endif

            </div>
        </div>
        @endforeach

        {{-- ===== SUBMIT SLIDE ===== --}}
        <div class="tf-slide state-below" data-slide="{{ $fieldIndex + 1 }}">
            <div class="tf-inner tf-submit-screen">
                <div style="width:5rem; height:5rem; border-radius:9999px; background:rgba(99,102,241,.2); border:2px solid var(--tf-accent); display:flex; align-items:center; justify-content:center; margin:0 auto 1.5rem;">
                    <svg style="width:2.5rem; height:2.5rem; color:var(--tf-accent);" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h2>Hampir Selesai!</h2>
                <p>Periksa kembali jawabanmu, lalu klik kirim.</p>
                <button type="submit" class="tf-btn-submit">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width:1.25rem; height:1.25rem;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    Kirim Jawaban
                </button>
                <div style="margin-top:1rem;">
                    <button type="button" onclick="tfPrev()" style="background:transparent; border:none; cursor:pointer; font-size:.875rem; opacity:.5; color:var(--tf-text); font-family:'DM Sans',sans-serif;" onmouseover="this.style.opacity='.8'" onmouseout="this.style.opacity='.5'">← Kembali</button>
                </div>
            </div>
        </div>

    </form>

    <!-- Nav arrows -->
    <div class="tf-nav">
        <button class="tf-nav-btn" id="tf-btn-prev" onclick="tfPrev()" disabled title="Sebelumnya (↑)">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/></svg>
        </button>
        <button class="tf-nav-btn" id="tf-btn-next" onclick="tfNext()" title="Berikutnya (↓)">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
        </button>
    </div>

    <!-- Watermark -->
    <div class="tf-watermark">
        Dibuat dengan <a href="/">FormulirKu</a>
    </div>
</div>

@push('scripts')
<script>
let tfCurrent = 0;
const tfTotal  = {{ $fieldIndex + 1 }};

function tfShow(n) {
    document.querySelectorAll('.tf-slide').forEach((s, i) => {
        s.classList.remove('state-active','state-above','state-below');
        if      (i === n) s.classList.add('state-active');
        else if (i < n)   s.classList.add('state-above');
        else              s.classList.add('state-below');
    });
    tfCurrent = n;

    // Progress
    const pct = Math.round((n / tfTotal) * 100);
    document.getElementById('tf-progress').style.width = pct + '%';

    // Nav buttons
    document.getElementById('tf-btn-prev').disabled = (n === 0);
    document.getElementById('tf-btn-next').disabled = (n >= tfTotal);

    // Focus first input in current slide
    const slide = document.querySelector(`.tf-slide[data-slide="${n}"]`);
    if (slide) {
        setTimeout(() => {
            const inp = slide.querySelector('input:not([type="radio"]):not([type="checkbox"]):not([type="file"]), textarea, select');
            if (inp) inp.focus();
        }, 520);
    }
}

function tfNext() {
    if (tfCurrent < tfTotal) tfShow(tfCurrent + 1);
}
function tfPrev() {
    if (tfCurrent > 0) tfShow(tfCurrent - 1);
}

// Custom radio selection
function selectRadio(fieldId, val, labelEl) {
    document.querySelectorAll(`#radio-group-${fieldId} .tf-radio-label`).forEach(l => {
        l.classList.remove('selected');
    });
    labelEl.classList.add('selected');
    const inp = labelEl.querySelector('input[type="radio"]');
    if (inp) inp.checked = true;
    // Auto-advance after short delay
    setTimeout(tfNext, 380);
}

// Custom checkbox toggle
function toggleCheck(labelEl) {
    const inp = labelEl.querySelector('input[type="checkbox"]');
    if (!inp) return;
    inp.checked = !inp.checked;
    labelEl.classList.toggle('checked', inp.checked);
}

// File label update
function updateFileLabel(input, fieldId) {
    const lbl = document.getElementById('file-label-' + fieldId);
    if (lbl && input.files.length > 0) {
        lbl.textContent = '📎 ' + input.files[0].name;
    }
}

// Keyboard navigation
document.addEventListener('keydown', e => {
    const tag = document.activeElement?.tagName;
    if (e.key === 'ArrowDown' && tag !== 'SELECT') { e.preventDefault(); tfNext(); }
    if (e.key === 'ArrowUp'   && tag !== 'SELECT') { e.preventDefault(); tfPrev(); }
});
</script>
@endpush
