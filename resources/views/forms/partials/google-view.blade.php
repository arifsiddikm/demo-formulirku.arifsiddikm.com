@push('styles')
<style>
    .gform-body { background: var(--form-bg, #f3f4f6); min-height: 100vh; padding: 2.5rem 1rem; }
    .gform-wrap { max-width: 42rem; margin: 0 auto; }
    .gform-header {
        background: #fff; border-radius: 1rem; padding: 1.5rem;
        margin-bottom: 1rem; border-top: 4px solid var(--form-accent, #6366f1);
        box-shadow: 0 1px 4px rgba(0,0,0,.06);
    }
    .gform-header h1 {
        font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700;
        font-size: 1.5rem; margin-bottom: .375rem;
        color: var(--form-text, #111827);
    }
    .gform-header p { font-size: .875rem; color: var(--form-text, #111827); opacity: .65; }
    .gform-card {
        background: #fff; border-radius: 1rem; padding: 1.5rem;
        margin-bottom: .75rem; box-shadow: 0 1px 4px rgba(0,0,0,.06);
        transition: box-shadow .2s;
    }
    .gform-card:hover { box-shadow: 0 4px 16px rgba(0,0,0,.1); }
    .gform-label {
        display: block; font-weight: 600; font-size: .9375rem; margin-bottom: .625rem;
        color: var(--form-text, #111827);
    }
    .gform-desc { font-size: .8125rem; margin-bottom: .625rem; color: var(--form-text, #6b7280); opacity: .7; }
    /* Underline inputs — Google style */
    .gform-input {
        width: 100%; background: transparent; border: none;
        border-bottom: 1.5px solid #d1d5db; padding: .5rem 0;
        font-size: .9375rem; outline: none; transition: border-color .2s;
        color: var(--form-text, #111827); font-family: 'DM Sans', sans-serif;
    }
    .gform-input::placeholder { color: #9ca3af; }
    .gform-input:focus { border-bottom-color: var(--form-accent, #6366f1); }
    .gform-textarea {
        width: 100%; background: transparent; border: none;
        border-bottom: 1.5px solid #d1d5db; padding: .5rem 0;
        font-size: .9375rem; outline: none; transition: border-color .2s;
        color: var(--form-text, #111827); font-family: 'DM Sans', sans-serif;
        resize: none; min-height: 5rem;
    }
    .gform-textarea:focus { border-bottom-color: var(--form-accent, #6366f1); }
    .gform-select {
        width: 100%; background: #fff;
        border: 1.5px solid #e5e7eb; border-radius: .875rem;
        padding: .75rem 2.5rem .75rem 1rem;
        font-size: .9375rem; outline: none; transition: all .2s;
        color: var(--form-text, #111827); font-family: 'DM Sans', sans-serif;
        cursor: pointer; appearance: none;
    }
    .gform-select:focus { border-color: var(--form-accent, #6366f1); box-shadow: 0 0 0 3px color-mix(in srgb, var(--form-accent, #6366f1) 15%, transparent); }
    /* Radio */
    .gform-radio-label {
        display: flex; align-items: center; gap: .875rem; cursor: pointer;
        padding: .75rem 1rem; font-size: .9375rem; color: var(--form-text, #111827);
        border: 1.5px solid #e5e7eb; border-radius: .875rem; transition: all .15s;
        background: #fff;
    }
    .gform-radio-label:hover { border-color: var(--form-accent, #6366f1); background: #f5f3ff; }
    .gform-radio-label input[type="radio"] { position: absolute; opacity: 0; width: 0; height: 0; }
    .gform-radio-dot {
        width: 1.25rem; height: 1.25rem; border-radius: 9999px; flex-shrink: 0;
        border: 2px solid #d1d5db; background: #fff; transition: all .15s;
        display: flex; align-items: center; justify-content: center;
    }
    .gform-radio-label input[type="radio"]:checked ~ .gform-radio-dot,
    .gform-radio-label:has(input:checked) .gform-radio-dot {
        border-color: var(--form-accent, #6366f1);
        background: var(--form-accent, #6366f1);
        box-shadow: inset 0 0 0 3px #fff;
    }
    .gform-radio-label:has(input:checked) {
        border-color: var(--form-accent, #6366f1);
        background: color-mix(in srgb, var(--form-accent, #6366f1) 8%, white);
    }
    /* Checkbox */
    .gform-check-label {
        display: flex; align-items: center; gap: .875rem; cursor: pointer;
        padding: .75rem 1rem; font-size: .9375rem; color: var(--form-text, #111827);
        border: 1.5px solid #e5e7eb; border-radius: .875rem; transition: all .15s;
        background: #fff;
    }
    .gform-check-label:hover { border-color: var(--form-accent, #6366f1); background: #f5f3ff; }
    .gform-check-label input[type="checkbox"] { position: absolute; opacity: 0; width: 0; height: 0; }
    .gform-check-box {
        width: 1.25rem; height: 1.25rem; border-radius: .375rem; flex-shrink: 0;
        border: 2px solid #d1d5db; background: #fff; transition: all .15s;
        display: flex; align-items: center; justify-content: center;
    }
    .gform-check-box svg { width: .75rem; height: .75rem; color: #fff; display: none; stroke-width: 3; }
    .gform-check-label:has(input:checked) .gform-check-box {
        background: var(--form-accent, #6366f1);
        border-color: var(--form-accent, #6366f1);
    }
    .gform-check-label:has(input:checked) .gform-check-box svg { display: block; }
    .gform-check-label:has(input:checked) {
        border-color: var(--form-accent, #6366f1);
        background: color-mix(in srgb, var(--form-accent, #6366f1) 8%, white);
    }
    .gform-file {
        display: block; width: 100%; font-size: .875rem; color: #374151; cursor: pointer; margin-top: .25rem;
    }
    .gform-file::file-selector-button {
        margin-right: .75rem; padding: .375rem .875rem;
        border: none; border-radius: .5rem; font-weight: 600;
        font-size: .8125rem; cursor: pointer; transition: opacity .2s;
        font-family: 'DM Sans', sans-serif;
        background: var(--form-accent, #6366f1); color: #fff;
    }
    .gform-file::file-selector-button:hover { opacity: .85; }
    .gform-submit-btn {
        padding: .625rem 2rem; font-weight: 700; font-size: .9375rem;
        border: none; border-radius: .875rem; cursor: pointer; transition: opacity .2s;
        font-family: 'DM Sans', sans-serif;
        background: var(--form-button, #4f46e5); color: #fff;
    }
    .gform-submit-btn:hover { opacity: .9; }
    .gform-quote {
        background: #fff; border-radius: 1rem; padding: 1.5rem;
        margin-bottom: .75rem; border-left: 4px solid var(--form-accent, #6366f1);
        box-shadow: 0 1px 4px rgba(0,0,0,.06);
    }
    .gform-quote p { font-size: 1.125rem; font-style: italic; font-weight: 600; color: var(--form-text, #111827); }
    .required-star { color: #ef4444; margin-left: .125rem; }
</style>
@endpush

<div class="gform-body">
    <div class="gform-wrap">

        @if($form->cover_image)
        <div style="border-radius: 1rem; overflow: hidden; margin-bottom: 1rem; height: 11rem;">
            <img src="{{ Storage::url($form->cover_image) }}" style="width:100%; height:100%; object-fit:cover;">
        </div>
        @endif

        <!-- Header -->
        <div class="gform-header">
            <h1>{{ $form->title }}</h1>
            @if($form->description)
            <p>{{ $form->description }}</p>
            @endif
            <p style="font-size:.8125rem; color:#ef4444; margin-top:.75rem;">* Wajib diisi</p>
        </div>

        <form action="{{ route('forms.submit', $form->slug) }}" method="POST" enctype="multipart/form-data">
            @csrf

            @if($errors->any())
            <div style="background:#fef2f2; border:1px solid #fecaca; border-radius:.875rem; padding:1rem; margin-bottom:1rem;">
                <ul style="font-size:.875rem; color:#dc2626; space-y:.25rem; list-style:none; padding:0; margin:0;">
                    @foreach($errors->all() as $error)
                    <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            @foreach($form->fields as $field)

            @if($field->type === 'cover') @continue @endif
            @if($field->type === 'ending') @continue @endif

            @if($field->type === 'quote')
            <div class="gform-quote">
                <p>{{ $field->label }}</p>
                @if($field->description)<p style="font-size:.875rem; margin-top:.5rem; font-style:normal; opacity:.7; color: var(--form-text,#374151);">{{ $field->description }}</p>@endif
            </div>

            @else
            <div class="gform-card">
                <label class="gform-label">
                    {{ $field->label }}
                    @if($field->required)<span class="required-star">*</span>@endif
                </label>
                @if($field->description)
                <p class="gform-desc">{{ $field->description }}</p>
                @endif

                @if($field->type === 'text')
                    <input type="text" name="field_{{ $field->id }}" value="{{ old('field_'.$field->id) }}"
                        placeholder="{{ $field->placeholder ?: 'Jawaban singkat' }}"
                        class="gform-input" {{ $field->required ? 'required' : '' }}>

                @elseif($field->type === 'number')
                    <input type="number" name="field_{{ $field->id }}" value="{{ old('field_'.$field->id) }}"
                        placeholder="{{ $field->placeholder ?: '0' }}"
                        class="gform-input" {{ $field->required ? 'required' : '' }}>

                @elseif($field->type === 'email')
                    <input type="email" name="field_{{ $field->id }}" value="{{ old('field_'.$field->id) }}"
                        placeholder="{{ $field->placeholder ?: 'email@contoh.com' }}"
                        class="gform-input" {{ $field->required ? 'required' : '' }}>

                @elseif($field->type === 'textarea')
                    <textarea name="field_{{ $field->id }}"
                        placeholder="{{ $field->placeholder ?: 'Jawaban panjang' }}"
                        class="gform-textarea" {{ $field->required ? 'required' : '' }}>{{ old('field_'.$field->id) }}</textarea>

                @elseif($field->type === 'select')
                    <select name="field_{{ $field->id }}" class="gform-select" {{ $field->required ? 'required' : '' }}>
                        <option value="">-- Pilih salah satu --</option>
                        @foreach($field->options ?? [] as $opt)
                        <option value="{{ $opt }}" {{ old('field_'.$field->id) === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                        @endforeach
                    </select>

                @elseif($field->type === 'radio')
                    <div style="margin-top:.375rem; display:flex; flex-direction:column; gap:.25rem;">
                        @foreach($field->options ?? [] as $opt)
                        <label class="gform-radio-label">
                            <input type="radio" name="field_{{ $field->id }}" value="{{ $opt }}"
                                {{ old('field_'.$field->id) === $opt ? 'checked' : '' }}
                                {{ $field->required ? 'required' : '' }}>
                            <span>{{ $opt }}</span>
                        </label>
                        @endforeach
                    </div>

                @elseif($field->type === 'checkbox')
                    <div style="margin-top:.375rem; display:flex; flex-direction:column; gap:.25rem;">
                        @foreach($field->options ?? [] as $opt)
                        <label class="gform-check-label">
                            <input type="checkbox" name="field_{{ $field->id }}[]" value="{{ $opt }}"
                                {{ in_array($opt, (array)(old('field_'.$field->id) ?? [])) ? 'checked' : '' }}>
                            <span>{{ $opt }}</span>
                        </label>
                        @endforeach
                    </div>

                @elseif($field->type === 'file')
                    <input type="file" name="field_{{ $field->id }}"
                        class="gform-file" {{ $field->required ? 'required' : '' }}>
                @endif

            </div>
            @endif

            @endforeach

            <!-- Submit -->
            <div style="padding:.5rem 0 1.5rem; display:flex; align-items:center; gap:1rem;">
                <button type="submit" class="gform-submit-btn">Kirim Jawaban</button>
                <button type="reset" style="background:transparent; border:none; font-size:.875rem; color:#6b7280; cursor:pointer; font-family:'DM Sans',sans-serif;">Reset</button>
            </div>
        </form>

        <p style="text-align:center; font-size:.75rem; color:#9ca3af; padding-bottom:2rem;">
            Dibuat dengan <a href="/" style="color:#4f46e5; font-weight:600; text-decoration:none;">FormulirKu</a>
        </p>
    </div>
</div>
