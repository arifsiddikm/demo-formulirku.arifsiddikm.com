@extends('layouts.admin')
@section('admin_page_title', 'Semua Form')
@section('admin_page_subtitle', 'Kelola semua form pengguna')

@section('admin_content')
<div class="card p-4 mb-5">
    <form method="GET" class="flex gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul form..."
            class="input-field flex-1">
        <button type="submit" class="btn-primary">Cari</button>
        @if(request('search'))
        <a href="{{ route('admin.forms') }}" class="btn-secondary">Reset</a>
        @endif
    </form>
</div>

<div class="card overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100">
        <p class="text-sm text-gray-500">{{ $forms->total() }} form</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-100">
                    <th class="text-left px-6 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Form</th>
                    <th class="text-left px-6 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Pemilik</th>
                    <th class="text-left px-6 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Style</th>
                    <th class="text-left px-6 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Responden</th>
                    <th class="text-left px-6 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="text-left px-6 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($forms as $form)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-6 py-4">
                        <p class="font-semibold text-sm text-gray-800">{{ $form->title }}</p>
                        <p class="text-xs text-gray-400">{{ $form->created_at->format('d M Y') }}</p>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $form->user->name ?? '—' }}</td>
                    <td class="px-6 py-4">
                        <span class="badge bg-gray-100 text-gray-600 text-xs">{{ $form->style === 'google' ? 'Google' : 'Typeform' }}</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $form->responses_count }}</td>
                    <td class="px-6 py-4">
                        <span class="badge {{ $form->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                            {{ $form->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('forms.show', $form->slug) }}" target="_blank" class="btn-secondary text-xs px-2.5 py-1.5">Lihat</a>
                            <button onclick="deleteForm({{ $form->id }}, '{{ $form->title }}')" class="btn-danger text-xs px-2.5 py-1.5">Hapus</button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $forms->withQueryString()->links() }}
    </div>
</div>

@push('scripts')
<script>
function deleteForm(id, title) {
    Swal.fire({ title: 'Hapus form ini?', text: '"' + title + '" akan dihapus permanen!', icon: 'warning',
        showCancelButton: true, confirmButtonColor: '#ef4444', cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus!', cancelButtonText: 'Batal' })
    .then(r => {
        if (r.isConfirmed) {
            let f = document.createElement('form'); f.method = 'POST'; f.action = '/admin/forms/' + id;
            f.innerHTML = `<input type="hidden" name="_token" value="{{ csrf_token() }}"><input type="hidden" name="_method" value="DELETE">`;
            document.body.appendChild(f); f.submit();
        }
    });
}
</script>
@endpush
@endsection
