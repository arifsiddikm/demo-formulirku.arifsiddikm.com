<?php

namespace App\Exports;

use App\Models\Form;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FormResponsesExport implements FromCollection, WithHeadings, WithStyles
{
    protected Form $form;

    public function __construct(Form $form)
    {
        $this->form = $form;
    }

    public function headings(): array
    {
        $headers = ['#', 'Waktu'];
        foreach ($this->form->fields as $field) {
            if (!in_array($field->type, ['quote', 'cover', 'ending'])) {
                $headers[] = $field->label;
            }
        }
        return $headers;
    }

    public function collection()
    {
        $rows = collect();
        $responses = $this->form->responses()->with('answers.field')->get();
        $fields = $this->form->fields->filter(fn($f) => !in_array($f->type, ['quote','cover','ending']));

        foreach ($responses as $i => $response) {
            $row = [$i + 1, $response->created_at->format('d/m/Y H:i')];
            foreach ($fields as $field) {
                $answer = $response->answers->where('form_field_id', $field->id)->first();
                $row[] = $answer ? ($answer->file_path ? '[File]' : $answer->value) : '';
            }
            $rows->push($row);
        }
        return $rows;
    }

    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['argb' => 'FF6366F1']]]];
    }
}
