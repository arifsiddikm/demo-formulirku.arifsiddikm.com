@extends('layouts.app')
@section('title', 'FormulirKu — Buat Formulir Online Dengan Mudah')

@section('content')
<div class="min-h-screen bg-white">

    <!-- Navbar -->
    <nav class="sticky top-0 z-50 bg-white/90 backdrop-blur border-b border-gray-100">
        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="/" class="flex items-center gap-2.5">
                <div class="w-8 h-8 bg-primary-600 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <span class="font-display font-bold text-gray-900 text-xl">FormulirKu</span>
            </a>
            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}" class="btn-secondary">Masuk</a>
                <a href="{{ route('register') }}" class="btn-primary">Mulai Gratis</a>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="max-w-6xl mx-auto px-6 py-24 text-center">
        <div class="inline-flex items-center gap-2 bg-primary-50 text-primary-700 px-4 py-1.5 rounded-full text-sm font-semibold mb-8">
            <span class="w-2 h-2 bg-primary-500 rounded-full animate-pulse"></span>
            Platform Formulir Online Terbaik di Indonesia
        </div>
        <h1 class="font-display font-extrabold text-5xl md:text-6xl text-gray-900 leading-tight mb-6">
            Buat Formulir<br>
            <span class="text-primary-600">Sekali Klik</span>, Hasil Instan
        </h1>
        <p class="text-xl text-gray-500 max-w-2xl mx-auto mb-10">
            FormulirKu memudahkan kamu membuat survei, kuis, dan formulir pendaftaran dengan tampilan modern. Mirip Google Forms, tapi lebih keren.
        </p>
        <div class="flex items-center justify-center gap-4">
            <a href="{{ route('register') }}" class="btn-primary text-base px-8 py-3 rounded-2xl">
                Mulai Gratis Sekarang
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
            <a href="#fitur" class="btn-secondary text-base px-8 py-3 rounded-2xl">Lihat Fitur</a>
        </div>
    </section>

    <!-- Preview mockup -->
    <section class="max-w-5xl mx-auto px-6 pb-20">
        <div class="bg-gradient-to-br from-primary-50 to-indigo-100 rounded-3xl p-8 shadow-2xl shadow-primary-100">
            <div class="bg-white rounded-2xl overflow-hidden shadow-lg">
                <div class="bg-gray-100 px-4 py-3 flex items-center gap-2">
                    <div class="w-3 h-3 bg-red-400 rounded-full"></div>
                    <div class="w-3 h-3 bg-yellow-400 rounded-full"></div>
                    <div class="w-3 h-3 bg-green-400 rounded-full"></div>
                    <div class="flex-1 bg-white rounded-lg px-4 py-1.5 text-xs text-gray-400 ml-4">formulirku.com/f/survei-kepuasan</div>
                </div>
                <div class="p-8">
                    <div class="max-w-lg mx-auto space-y-4">
                        <div class="h-3 bg-primary-100 rounded-full w-1/3"></div>
                        <div class="h-6 bg-gray-800 rounded-lg w-3/4"></div>
                        <div class="h-3 bg-gray-200 rounded-full w-2/3"></div>
                        <div class="mt-6 space-y-3">
                            <div class="border border-gray-200 rounded-xl p-4 space-y-2">
                                <div class="h-2.5 bg-gray-300 rounded w-1/2"></div>
                                <div class="h-9 bg-gray-100 rounded-lg border border-gray-200"></div>
                            </div>
                            <div class="border border-gray-200 rounded-xl p-4 space-y-2">
                                <div class="h-2.5 bg-gray-300 rounded w-1/3"></div>
                                <div class="space-y-2">
                                    <div class="flex items-center gap-2"><div class="w-4 h-4 rounded-full border-2 border-primary-500"></div><div class="h-2.5 bg-gray-200 rounded w-24"></div></div>
                                    <div class="flex items-center gap-2"><div class="w-4 h-4 rounded-full border-2 border-gray-300"></div><div class="h-2.5 bg-gray-200 rounded w-20"></div></div>
                                </div>
                            </div>
                        </div>
                        <div class="pt-2">
                            <div class="h-10 bg-primary-600 rounded-xl w-32"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section id="fitur" class="max-w-6xl mx-auto px-6 py-20">
        <div class="text-center mb-14">
            <h2 class="font-display font-bold text-4xl text-gray-900 mb-4">Semua Yang Kamu Butuhkan</h2>
            <p class="text-gray-500 text-lg">Fitur lengkap untuk membuat, menyebarkan, dan menganalisis formulir.</p>
        </div>
        <div class="grid md:grid-cols-3 gap-6">
            @php
            $features = [
                ['icon' => 'M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01', 'title' => 'Kustomisasi Penuh', 'desc' => 'Ganti warna, font, dan gambar untuk menyesuaikan tampilan form dengan brand kamu.'],
                ['icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', 'title' => 'Analitik Real-Time', 'desc' => 'Pantau jumlah responden dan jawaban secara langsung di dashboard kamu.'],
                ['icon' => 'M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'title' => 'Export PDF & Excel', 'desc' => 'Unduh semua jawaban dalam format PDF atau Excel untuk diolah lebih lanjut.'],
                ['icon' => 'M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z', 'title' => 'Drag & Drop Builder', 'desc' => 'Susun urutan pertanyaan dengan mudah menggunakan fitur seret dan lepas.'],
                ['icon' => 'M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'Berbagai Tipe Field', 'desc' => 'Teks, angka, email, pilihan ganda, kotak centang, upload file, dan banyak lagi.'],
                ['icon' => 'M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1', 'title' => 'Link Form Khusus', 'desc' => 'Setiap form punya link unik yang bisa langsung disebarkan ke siapa saja.'],
            ];
            @endphp
            @foreach($features as $f)
            <div class="card p-6 hover:shadow-md transition-shadow">
                <div class="w-10 h-10 bg-primary-50 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-5 h-5 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $f['icon'] }}"/>
                    </svg>
                </div>
                <h3 class="font-display font-semibold text-gray-900 mb-2">{{ $f['title'] }}</h3>
                <p class="text-gray-500 text-sm leading-relaxed">{{ $f['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </section>

    <!-- CTA -->
    <section class="max-w-6xl mx-auto px-6 py-16">
        <div class="bg-primary-600 rounded-3xl p-12 text-center">
            <h2 class="font-display font-bold text-4xl text-white mb-4">Siap Membuat Formulir Pertamamu?</h2>
            <p class="text-primary-100 text-lg mb-8">Gratis, tanpa perlu kartu kredit. Mulai dalam 30 detik.</p>
            <a href="{{ route('register') }}" class="inline-flex items-center gap-2 bg-white text-primary-700 font-bold text-base px-8 py-3 rounded-2xl hover:bg-primary-50 transition-colors">
                Daftar Sekarang — Gratis
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-gray-100 py-8">
        <div class="max-w-6xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <div class="w-6 h-6 bg-primary-600 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <span class="font-display font-bold text-gray-900">FormulirKu</span>
            </div>
            <p class="text-sm text-gray-400">&copy; {{ date('Y') }} FormulirKu. Platform Formulir Online Indonesia.</p>
        </div>
    </footer>
</div>
@endsection
