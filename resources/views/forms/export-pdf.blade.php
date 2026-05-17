<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jawaban — {{ $form->title }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #111827; background: #fff; }
        .header { background: #6366f1; color: white; padding: 20px 24px; margin-bottom: 20px; }
        .header h1 { font-size: 18px; font-weight: bold; margin-bottom: 4px; }
        .header p { font-size: 11px; opacity: 0.8; }
        .meta { padding: 0 24px 16px; display: flex; gap: 20px; border-bottom: 1px solid #e5e7eb; margin-bottom: 16px; }
        .meta span { font-size: 11px; color: #6b7280; }
        .meta strong { color: #111827; }
        .response-block { margin: 0 24px 20px; border: 1px solid #e5e7eb; border-radius: 8px; overflow: hidden; }
        .response-header { background: #f9fafb; padding: 10px 14px; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; }
        .response-header .num { font-weight: bold; color: #6366f1; }
        .response-header .time { color: #9ca3af; font-size: 10px; }
        .answer-row { padding: 8px 14px; border-bottom: 1px solid #f3f4f6; }
        .answer-row:last-child { border-bottom: none; }
        .answer-label { font-size: 10px; color: #6b7280; margin-bottom: 2px; }
        .answer-value { color: #111827; }
        .footer { text-align: center; padding: 16px; font-size: 10px; color: #9ca3af; border-top: 1px solid #e5e7eb; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $form->title }}</h1>
        <p>Laporan Jawaban Formulir — FormulirKu</p>
    </div>

    <div class="meta">
        <span>Total Responden: <strong>{{ $responses->count() }}</strong></span>
        <span>Dicetak: <strong>{{ now()->format('d M Y, H:i') }}</strong></span>
        <span>Pemilik: <strong>{{ $form->user->name }}</strong></span>
    </div>

    @php $fields = $form->fields->filter(fn($f) => !in_array($f->type, ['quote','cover','ending'])); @endphp

    @foreach($responses as $i => $response)
    <div class="response-block">
        <div class="response-header">
            <span class="num">Responden #{{ $i + 1 }}</span>
            <span class="time">{{ $response->created_at->format('d M Y, H:i') }}</span>
        </div>
        @foreach($fields as $field)
            @php $answer = $response->answers->where('form_field_id', $field->id)->first(); @endphp
            <div class="answer-row">
                <div class="answer-label">{{ $field->label }}</div>
                <div class="answer-value">
                    @if($answer && $answer->file_path)
                        [File terlampir]
                    @elseif($answer && $answer->value)
                        {{ $answer->value }}
                    @else
                        <span style="color:#9ca3af">—</span>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
    @endforeach

    <div class="footer">
        Dibuat dengan FormulirKu — Platform Formulir Online Indonesia
    </div>
</body>
</html>
