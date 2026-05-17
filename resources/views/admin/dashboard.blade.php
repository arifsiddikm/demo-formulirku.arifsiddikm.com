@extends('layouts.admin')
@section('admin_page_title', 'Dashboard Admin')
@section('admin_page_subtitle', 'Ringkasan data platform FormulirKu')

@section('admin_content')
<!-- Stats -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
    <div class="card p-6 flex items-center gap-4">
        <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center">
            <svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </div>
        <div>
            <p class="text-sm text-gray-500">Total Pengguna</p>
            <p class="font-display font-bold text-2xl text-gray-900">{{ $totalUsers }}</p>
        </div>
    </div>
    <div class="card p-6 flex items-center gap-4">
        <div class="w-12 h-12 bg-primary-50 rounded-2xl flex items-center justify-center">
            <svg class="w-6 h-6 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        </div>
        <div>
            <p class="text-sm text-gray-500">Total Form</p>
            <p class="font-display font-bold text-2xl text-gray-900">{{ $totalForms }}</p>
        </div>
    </div>
    <div class="card p-6 flex items-center gap-4">
        <div class="w-12 h-12 bg-green-50 rounded-2xl flex items-center justify-center">
            <svg class="w-6 h-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        </div>
        <div>
            <p class="text-sm text-gray-500">Total Responden</p>
            <p class="font-display font-bold text-2xl text-gray-900">{{ $totalResponses }}</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Chart -->
    <div class="card p-6">
        <h3 class="font-display font-semibold text-gray-900 mb-4">Form Dibuat Per Bulan</h3>
        <canvas id="formsChart" height="200"></canvas>
    </div>

    <!-- Recent Users -->
    <div class="card p-6">
        <h3 class="font-display font-semibold text-gray-900 mb-4">Pengguna Terbaru</h3>
        <div class="space-y-3">
            @foreach($recentUsers as $user)
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-primary-100 rounded-full flex items-center justify-center text-primary-700 font-bold text-sm flex-shrink-0">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="font-semibold text-sm text-gray-800 truncate">{{ $user->name }}</p>
                    <p class="text-xs text-gray-500 truncate">{{ $user->email }}</p>
                </div>
                <p class="text-xs text-gray-400 flex-shrink-0">{{ $user->created_at->diffForHumans() }}</p>
            </div>
            @endforeach
        </div>
        <a href="{{ route('admin.users') }}" class="text-xs text-primary-600 font-semibold hover:underline mt-4 block">Lihat semua pengguna →</a>
    </div>
</div>

<!-- Recent Forms -->
<div class="card overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100">
        <h3 class="font-display font-semibold text-gray-900">Form Terbaru</h3>
    </div>
    <div class="divide-y divide-gray-50">
        @foreach($recentForms as $form)
        <div class="px-6 py-3 flex items-center justify-between">
            <div class="min-w-0">
                <p class="font-semibold text-sm text-gray-800 truncate">{{ $form->title }}</p>
                <p class="text-xs text-gray-500">oleh {{ $form->user->name }} · {{ $form->created_at->diffForHumans() }}</p>
            </div>
            <span class="badge {{ $form->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }} ml-4 flex-shrink-0">
                {{ $form->is_active ? 'Aktif' : 'Nonaktif' }}
            </span>
        </div>
        @endforeach
    </div>
    <div class="px-6 py-3 border-t border-gray-50">
        <a href="{{ route('admin.forms') }}" class="text-xs text-primary-600 font-semibold hover:underline">Lihat semua form →</a>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
const chartData = @json($formsChart);
const labels = chartData.map(d => months[d.month - 1]);
const data = chartData.map(d => d.count);

new Chart(document.getElementById('formsChart'), {
    type: 'bar',
    data: {
        labels: labels.length ? labels : months,
        datasets: [{
            label: 'Form Dibuat',
            data: data.length ? data : Array(12).fill(0),
            backgroundColor: '#6366f120',
            borderColor: '#6366f1',
            borderWidth: 2,
            borderRadius: 8,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f3f4f6' } },
            x: { grid: { display: false } }
        }
    }
});
</script>
@endpush
@endsection
