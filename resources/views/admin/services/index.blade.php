@extends('admin.layout')
@section('page-title', 'Layanan K3')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
    <p class="text-sm text-gray-500">Total: {{ $services->total() }} layanan</p>
    <x-button href="{{ route('admin.services.create') }}">+ Tambah Layanan</x-button>
</div>

<form method="GET" action="{{ route('admin.services.index') }}" class="flex flex-wrap gap-2 mb-4">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul layanan..."
           class="rounded-lg border-gray-300 text-sm px-3 py-2 w-64 focus:border-blue-500 focus:ring-blue-500">
    <select name="status" class="rounded-lg border-gray-300 text-sm px-3 py-2 focus:border-blue-500 focus:ring-blue-500">
        <option value="">Semua Status</option>
        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
    </select>
    <x-button type="submit" variant="secondary" size="sm">Cari</x-button>
    @if(request()->hasAny(['search', 'status']))
        <a href="{{ route('admin.services.index') }}" class="text-sm text-gray-500 hover:text-gray-700 self-center">Reset</a>
    @endif
</form>

<x-card :padding="false">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Urutan</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Judul</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($services as $service)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-gray-500">{{ $service->order }}</td>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $service->title }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded-full text-xs {{ $service->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                            {{ $service->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <x-button href="{{ route('admin.services.edit', $service) }}" variant="secondary" size="sm">Edit</x-button>
                        <form method="POST" action="{{ route('admin.services.destroy', $service) }}" class="inline"
                              onsubmit="return confirm('Hapus layanan ini?')">
                            @csrf @method('DELETE')
                            <x-button type="submit" variant="danger" size="sm">Hapus</x-button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-8 text-center text-gray-400">Belum ada layanan.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-4 py-3 border-t border-gray-100">{{ $services->links() }}</div>
</x-card>
@endsection
