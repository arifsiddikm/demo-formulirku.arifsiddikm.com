<?php

namespace App\Http\Controllers\Form;

use App\Http\Controllers\Controller;
use App\Models\Form;
use App\Models\FormAnswer;
use App\Models\FormField;
use App\Models\FormResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\FormResponsesExport;

class FormController extends Controller
{
    use AuthorizesRequests;
    public function create()
    {
        return view('forms.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'style' => 'required|in:google,typeform',
        ]);

        $form = Form::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'style' => $request->style,
            'bg_color' => $request->bg_color ?? '#ffffff',
            'text_color' => $request->text_color ?? '#111827',
            'accent_color' => $request->accent_color ?? '#6366f1',
            'button_color' => $request->button_color ?? '#6366f1',
        ]);

        return redirect()->route('forms.edit', $form->id)->with('success', 'Form berhasil dibuat!');
    }

    public function edit(Form $form)
    {
        $this->authorize('update', $form);
        $fields = $form->fields;

        // Pre-map for JS — avoids Blade ParseError with arrow functions inside @json()
        // _uid uses 'db_{id}' to match the field-card.blade.php data-field-uid attribute
        $fieldsData = $fields->map(function ($f) {
            return [
                'id'          => $f->id,
                '_uid'        => 'db_' . $f->id,   // stable UID matching DOM data-field-uid
                'type'        => $f->type,
                'label'       => $f->label,
                'description' => $f->description,
                'placeholder' => $f->placeholder,
                'required'    => (bool) $f->required,
                'order'       => $f->order,
                'options'     => $f->options,
                'settings'    => $f->settings,
            ];
        })->values()->toArray();

        return view('forms.edit', compact('form', 'fields', 'fieldsData'));
    }

    public function update(Request $request, Form $form)
    {
        $this->authorize('update', $form);

        $form->update($request->only([
            'title', 'description', 'style', 'bg_color', 'text_color',
            'accent_color', 'button_color', 'is_active', 'accept_responses', 'confirmation_message'
        ]));

        // Handle cover image
        if ($request->hasFile('cover_image')) {
            if ($form->cover_image) {
                Storage::delete('public/' . $form->cover_image);
            }
            $path = $request->file('cover_image')->store('forms/covers', 'public');
            $form->update(['cover_image' => $path]);
        }

        return response()->json(['success' => true, 'message' => 'Form berhasil diperbarui!']);
    }

    public function destroy(Form $form)
    {
        $this->authorize('delete', $form);
        $form->delete();
        return redirect()->route('dashboard')->with('success', 'Form berhasil dihapus!');
    }

    // ---- FIELDS ----
    public function saveFields(Request $request, Form $form)
    {
        $this->authorize('update', $form);

        $fields = $request->input('fields', []);

        // Delete removed fields
        $keepIds = collect($fields)->pluck('id')->filter()->values()->toArray();
        $form->fields()->whereNotIn('id', $keepIds)->delete();

        foreach ($fields as $index => $fieldData) {
            $data = [
                'form_id' => $form->id,
                'type' => $fieldData['type'],
                'label' => $fieldData['label'] ?? 'Pertanyaan',
                'description' => $fieldData['description'] ?? null,
                'placeholder' => $fieldData['placeholder'] ?? null,
                'required' => !empty($fieldData['required']),
                'order' => $index,
                'options' => isset($fieldData['options']) ? $fieldData['options'] : null,
                'settings' => isset($fieldData['settings']) ? $fieldData['settings'] : null,
            ];

            if (!empty($fieldData['id'])) {
                FormField::where('id', $fieldData['id'])->update($data);
            } else {
                FormField::create($data);
            }
        }

        return response()->json(['success' => true]);
    }

    // ---- PUBLIC FORM ----
    public function show($slug)
    {
        $form = Form::where('slug', $slug)->with('fields')->firstOrFail();

        if (!$form->is_active) {
            return view('forms.inactive', compact('form'));
        }
        if (!$form->accept_responses) {
            return view('forms.closed', compact('form'));
        }

        return view('forms.show', compact('form'));
    }

    public function submit(Request $request, $slug)
    {
        $form = Form::where('slug', $slug)->with('fields')->firstOrFail();

        if (!$form->accept_responses) {
            return back()->with('error', 'Form ini sudah ditutup.');
        }

        // Validate required fields
        $rules = [];
        foreach ($form->fields as $field) {
            if ($field->required && !in_array($field->type, ['quote', 'cover', 'ending'])) {
                if ($field->type === 'file') {
                    $rules["field_{$field->id}"] = 'required|file|max:10240';
                } elseif ($field->type === 'checkbox') {
                    $rules["field_{$field->id}"] = 'required|array|min:1';
                } else {
                    $rules["field_{$field->id}"] = 'required';
                }
            }
        }
        $request->validate($rules);

        $response = FormResponse::create([
            'form_id' => $form->id,
            'respondent_name' => $request->input('respondent_name'),
            'respondent_email' => $request->input('respondent_email'),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        foreach ($form->fields as $field) {
            if (in_array($field->type, ['quote', 'cover', 'ending'])) continue;

            $value = null;
            $filePath = null;

            if ($field->type === 'file' && $request->hasFile("field_{$field->id}")) {
                $filePath = $request->file("field_{$field->id}")->store('forms/uploads', 'public');
            } elseif ($field->type === 'checkbox') {
                $value = implode(', ', $request->input("field_{$field->id}", []));
            } else {
                $value = $request->input("field_{$field->id}");
            }

            FormAnswer::create([
                'form_response_id' => $response->id,
                'form_field_id' => $field->id,
                'value' => $value,
                'file_path' => $filePath,
            ]);
        }

        return redirect()->route('forms.thankyou', $slug);
    }

    public function thankyou($slug)
    {
        $form = Form::where('slug', $slug)->firstOrFail();
        return view('forms.thankyou', compact('form'));
    }

    // ---- RESPONSES ----
    public function responses(Form $form)
    {
        $this->authorize('update', $form);
        $responses = $form->responses()->with('answers.field')->latest()->paginate(20);
        return view('forms.responses', compact('form', 'responses'));
    }

    public function exportExcel(Form $form)
    {
        $this->authorize('update', $form);
        return Excel::download(new FormResponsesExport($form), 'responses-' . $form->slug . '.xlsx');
    }

    public function exportPdf(Form $form)
    {
        $this->authorize('update', $form);
        $responses = $form->responses()->with('answers.field')->get();
        $pdf = Pdf::loadView('forms.export-pdf', compact('form', 'responses'));
        return $pdf->download('responses-' . $form->slug . '.pdf');
    }
}
