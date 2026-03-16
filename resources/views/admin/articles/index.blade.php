@extends('admin.layout')
@section('page-title', 'Berita')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
    <p class="text-sm text-gray-500">Total: {{ $articles->total() }} berita</p>
    <x-button href="{{ route('admin.articles.create') }}">+ Tambah Berita</x-button>
</div>

<form method="GET" action="{{ route('admin.articles.index') }}" class="flex flex-wrap gap-2 mb-4">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul berita..."
           class="rounded-lg border-gray-300 text-sm px-3 py-2 w-64 focus:border-blue-500 focus:ring-blue-500">
    <select name="status" class="rounded-lg border-gray-300 text-sm px-3 py-2 focus:border-blue-500 focus:ring-blue-500">
        <option value="">Semua Status</option>
        <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Publik</option>
        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
    </select>
    <x-button type="submit" variant="secondary" size="sm">Cari</x-button>
    @if(request()->hasAny(['search', 'status']))
        <a href="{{ route('admin.articles.index') }}" class="text-sm text-gray-500 hover:text-gray-700 self-center">Reset</a>
    @endif
</form>

<x-card :padding="false">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Judul</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Kategori</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Penulis</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($articles as $article)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium text-gray-800 max-w-xs truncate">{{ $article->title }}</td>
                    <td class="px-4 py-3 text-gray-500 text-xs">{{ $article->category }}</td>
                    <td class="px-4 py-3 text-gray-600 text-xs">{{ $article->user?->name ?? '—' }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded-full text-xs {{ $article->is_published ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                            {{ $article->is_published ? 'Publik' : 'Draft' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-gray-400 text-xs">{{ $article->created_at->format('d M Y') }}</td>
                    <td class="px-4 py-3 text-right space-x-1 whitespace-nowrap">
                        @if($article->is_published)
                            <a href="{{ route('news.detail', $article) }}" target="_blank"
                               class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                Lihat
                            </a>
                        @endif
                        <x-button href="{{ route('admin.articles.edit', $article) }}" variant="secondary" size="sm">Edit</x-button>
                        <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" class="inline"
                              onsubmit="return confirm('Hapus berita ini?')">
                            @csrf @method('DELETE')
                            <x-button type="submit" variant="danger" size="sm">Hapus</x-button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">Belum ada berita.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-4 py-3 border-t border-gray-100">{{ $articles->links() }}</div>
</x-card>
@endsection
