@extends('admin.layout')
@section('page-title', 'Dokumen Publik')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
    <p class="text-sm text-gray-500">Total: {{ $documents->total() }} dokumen</p>
    <x-button href="{{ route('admin.documents.create') }}">+ Unggah Dokumen</x-button>
</div>

<form method="GET" action="{{ route('admin.documents.index') }}" class="flex flex-wrap gap-2 mb-4">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul dokumen..."
           class="rounded-lg border-gray-300 text-sm px-3 py-2 w-64 focus:border-blue-500 focus:ring-blue-500">
    <select name="category" class="rounded-lg border-gray-300 text-sm px-3 py-2 focus:border-blue-500 focus:ring-blue-500">
        <option value="">Semua Kategori</option>
        @foreach(\App\Models\PublicDocument::distinct()->pluck('category')->filter() as $cat)
            <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
        @endforeach
    </select>
    <select name="year" class="rounded-lg border-gray-300 text-sm px-3 py-2 focus:border-blue-500 focus:ring-blue-500">
        <option value="">Semua Tahun</option>
        @foreach(\App\Models\PublicDocument::distinct()->orderByDesc('year')->pluck('year')->filter() as $yr)
            <option value="{{ $yr }}" {{ request('year') == $yr ? 'selected' : '' }}>{{ $yr }}</option>
        @endforeach
    </select>
    <x-button type="submit" variant="secondary" size="sm">Cari</x-button>
    @if(request()->hasAny(['search', 'category', 'year']))
        <a href="{{ route('admin.documents.index') }}" class="text-sm text-gray-500 hover:text-gray-700 self-center">Reset</a>
    @endif
</form>

<x-card :padding="false">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Judul</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Kategori</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tipe</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Ukuran</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tahun</th>
                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($documents as $doc)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium text-gray-800 max-w-xs truncate">{{ $doc->title }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $doc->category }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded text-xs bg-blue-50 text-blue-700 font-mono">{{ $doc->file_type }}</span>
                    </td>
                    <td class="px-4 py-3 text-gray-400 text-xs">{{ $doc->file_size_formatted }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $doc->year }}</td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <x-button href="{{ route('documents.view', $doc) }}" variant="outline" size="sm" target="_blank">Lihat</x-button>
                        <x-button href="{{ route('admin.documents.edit', $doc) }}" variant="secondary" size="sm">Edit</x-button>
                        <form method="POST" action="{{ route('admin.documents.destroy', $doc) }}" class="inline"
                              onsubmit="return confirm('Hapus dokumen ini?')">
                            @csrf @method('DELETE')
                            <x-button type="submit" variant="danger" size="sm">Hapus</x-button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">Belum ada dokumen.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-4 py-3 border-t border-gray-100">{{ $documents->links() }}</div>
</x-card>
@endsection
