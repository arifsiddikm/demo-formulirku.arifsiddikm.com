<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FormulirKu') — FormulirKu</title>
    <meta name="description" content="@yield('meta_description', 'FormulirKu - Platform pembuatan formulir online modern dan mudah.')">
    <meta name="keywords" content="form online, formulir digital, google form alternatif, buat survei, FormulirKu">
    <meta property="og:title" content="@yield('title', 'FormulirKu')">
    <meta property="og:type" content="website">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['DM Sans', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        primary: { 50:'#eef2ff', 100:'#e0e7ff', 500:'#6366f1', 600:'#4f46e5', 700:'#4338ca', 900:'#312e81' }
                    }
                }
            }
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        * { font-family: 'DM Sans', sans-serif; }
        h1,h2,h3,h4,h5 { font-family: 'Plus Jakarta Sans', sans-serif; }

        /* ===== SIDEBAR ===== */
        .sidebar-link {
            display:flex; align-items:center; gap:.75rem;
            padding:.625rem 1rem; border-radius:.75rem;
            font-size:.875rem; font-weight:500; color:#4b5563;
            transition:all .2s; text-decoration:none;
        }
        .sidebar-link:hover { background:#eef2ff; color:#4f46e5; }
        .sidebar-link.active { background:#eef2ff; color:#4f46e5; font-weight:600; }

        /* ===== BUTTONS ===== */
        .btn-primary {
            display:inline-flex; align-items:center; gap:.5rem;
            padding:.5rem 1rem; background:#4f46e5; color:#fff;
            font-size:.875rem; font-weight:600; border-radius:.75rem;
            border:none; cursor:pointer; transition:all .2s;
            box-shadow:0 1px 3px rgba(0,0,0,.1); text-decoration:none;
            white-space:nowrap;
        }
        .btn-primary:hover { background:#4338ca; box-shadow:0 4px 12px rgba(79,70,229,.3); }
        .btn-primary:disabled { opacity:.6; cursor:not-allowed; }

        .btn-secondary {
            display:inline-flex; align-items:center; gap:.5rem;
            padding:.5rem 1rem; background:#fff; color:#374151;
            font-size:.875rem; font-weight:600; border-radius:.75rem;
            border:1px solid #e5e7eb; cursor:pointer; transition:all .2s;
            text-decoration:none; white-space:nowrap;
        }
        .btn-secondary:hover { background:#f9fafb; }

        .btn-danger {
            display:inline-flex; align-items:center; gap:.5rem;
            padding:.5rem 1rem; background:#ef4444; color:#fff;
            font-size:.875rem; font-weight:600; border-radius:.75rem;
            border:none; cursor:pointer; transition:all .2s; text-decoration:none;
            white-space:nowrap;
        }
        .btn-danger:hover { background:#dc2626; }

        /* ===== INPUTS ===== */
        .input-field {
            width:100%; padding:.625rem 1rem;
            background:#fff; border:1.5px solid #e5e7eb;
            border-radius:.75rem; font-size:.875rem; color:#1f2937;
            outline:none; transition:all .2s;
            font-family:'DM Sans',sans-serif; display:block;
        }
        .input-field::placeholder { color:#9ca3af; }
        .input-field:focus { border-color:#6366f1; box-shadow:0 0 0 3px rgba(99,102,241,.15); }
        textarea.input-field { resize:vertical; }
        select.input-field { cursor:pointer; appearance:auto; }

        /* ===== CARD ===== */
        .card { background:#fff; border-radius:1rem; border:1px solid #f3f4f6; box-shadow:0 1px 4px rgba(0,0,0,.06); }

        /* ===== BADGE ===== */
        .badge { display:inline-flex; align-items:center; padding:.125rem .625rem; border-radius:9999px; font-size:.75rem; font-weight:600; }

        /* ===== TABS ===== */
        .tab-btn {
            padding:.375rem .875rem; font-size:.875rem; font-weight:600;
            border-radius:.5rem; border:none; cursor:pointer; transition:all .2s;
            font-family:'DM Sans',sans-serif;
        }
        .tab-btn.active { background:#4f46e5; color:#fff; }
        .tab-btn:not(.active) { background:transparent; color:#6b7280; }
        .tab-btn:not(.active):hover { background:#f3f4f6; color:#374151; }

        /* ===== TOGGLE ===== */
        .toggle-wrap { position:relative; display:inline-block; width:2.5rem; height:1.375rem; }
        .toggle-wrap input { opacity:0; width:0; height:0; position:absolute; }
        .toggle-slider {
            position:absolute; inset:0; background:#d1d5db; border-radius:9999px;
            cursor:pointer; transition:background .2s;
        }
        .toggle-slider::before {
            content:''; position:absolute; height:1rem; width:1rem;
            left:3px; bottom:3px; background:#fff; border-radius:50%;
            transition:transform .2s; box-shadow:0 1px 3px rgba(0,0,0,.2);
        }
        .toggle-wrap input:checked ~ .toggle-slider { background:#4f46e5; }
        .toggle-wrap input:checked ~ .toggle-slider::before { transform:translateX(1.125rem); }

        /* ===== FILE INPUT ===== */
        input[type="file"] { font-size:.875rem; color:#374151; cursor:pointer; }
        input[type="file"]::file-selector-button {
            margin-right:.75rem; padding:.375rem .875rem;
            background:#eef2ff; color:#4f46e5; font-weight:600;
            font-size:.8125rem; border:none; border-radius:.5rem;
            cursor:pointer; transition:background .2s;
            font-family:'DM Sans',sans-serif;
        }
        input[type="file"]::file-selector-button:hover { background:#e0e7ff; }

        /* ===== CHECKBOX / RADIO ===== */
        input[type="checkbox"], input[type="radio"] { accent-color:#4f46e5; cursor:pointer; }

        /* ===== COLOR ===== */
        input[type="color"] { padding:.125rem; border-radius:.5rem; border:1.5px solid #e5e7eb; cursor:pointer; height:2.5rem; width:2.5rem; }

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar { width:5px; height:5px; }
        ::-webkit-scrollbar-track { background:#f9fafb; }
        ::-webkit-scrollbar-thumb { background:#d1d5db; border-radius:3px; }
        ::-webkit-scrollbar-thumb:hover { background:#9ca3af; }

        /* ===== DRAG & DROP FIELD CARDS ===== */
        .field-card:hover { box-shadow:0 4px 20px rgba(0,0,0,.08); }
        .sortable-ghost { opacity:.4; background:#eef2ff !important; border:2px dashed #6366f1 !important; }
        .sortable-chosen { box-shadow:0 8px 25px rgba(99,102,241,.2); }

        /* ===== TYPEFORM SLIDE ===== */
        .typeform-slide { position:fixed; inset:0; transition:transform .5s cubic-bezier(.4,0,.2,1), opacity .5s; }
        .active-slide { transform:translateY(0); opacity:1; pointer-events:all; }
        .hidden-slide { transform:translateY(100vh); opacity:0; pointer-events:none; }
        .slide-above { transform:translateY(-100vh); opacity:0; pointer-events:none; }
    </style>

    @stack('styles')
</head>
<body class="h-full bg-gray-50 text-gray-800">

@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({ icon:'success', title:'Berhasil!', text:'{{ addslashes(session("success")) }}', timer:2500, showConfirmButton:false, toast:true, position:'top-end' });
    });
</script>
@endif
@if(session('error'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({ icon:'error', title:'Oops!', text:'{{ addslashes(session("error")) }}', timer:3000, showConfirmButton:false, toast:true, position:'top-end' });
    });
</script>
@endif

@yield('content')

@stack('scripts')
</body>
</html>
