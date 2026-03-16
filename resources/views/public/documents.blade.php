@extends('public.layout')
@section('title', 'Informasi Publik')

@section('content')

{{-- Page Header --}}
<div class="relative bg-slate-900 text-white pt-32 pb-16 overflow-hidden"
     @if($siteSettings['header_img_dokumen'] ?? null)
         style="background-image: url('{{ Storage::url($siteSettings['header_img_dokumen']) }}'); background-size: cover; background-position: center;"
     @endif>
    <div class="absolute inset-0 bg-gradient-to-br from-slate-900/90 via-blue-950/80 to-slate-900/90"></div>
    <div class="absolute top-0 right-0 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-blue-400 font-semibold text-sm uppercase tracking-widest mb-3">Transparansi</p>
        <h1 class="text-4xl font-bold">Informasi Publik</h1>
        <p class="text-slate-400 mt-3">Dokumen dan informasi yang dapat diakses oleh masyarakat</p>
    </div>
</div>

<div class="bg-slate-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Filter --}}
        <form method="GET" class="flex flex-wrap gap-3 mb-8" data-aos="fade-up">
            <select name="category" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-700 focus:ring-2 focus:ring-blue-500 focus:outline-none shadow-sm">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
            <select name="year" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-700 focus:ring-2 focus:ring-blue-500 focus:outline-none shadow-sm">
                <option value="">Semua Tahun</option>
                @foreach($years as $year)
                    <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>{{ $year }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-500 text-white text-sm font-semibold rounded-lg transition-colors">Filter</button>
            @if(request()->hasAny(['category', 'year']))
                <a href="{{ route('documents') }}" class="px-5 py-2.5 bg-white border border-slate-300 text-slate-600 text-sm font-semibold rounded-lg hover:bg-slate-50 transition-colors">Reset</a>
            @endif
        </form>

        {{-- Table --}}
        <div data-aos="fade-up" data-aos-delay="100" class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Judul Dokumen</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide hidden sm:table-cell">Kategori</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide hidden md:table-cell">Tahun</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide hidden md:table-cell">Ukuran</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-slate-500 uppercase tracking-wide">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($documents as $doc)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-800">{{ $doc->title }}</p>
                                <p class="text-xs text-slate-400 sm:hidden mt-1">{{ $doc->category }} · {{ $doc->year }}</p>
                            </td>
                            <td class="px-6 py-4 text-slate-500 hidden sm:table-cell">{{ $doc->category }}</td>
                            <td class="px-6 py-4 text-slate-500 hidden md:table-cell">{{ $doc->year }}</td>
                            <td class="px-6 py-4 hidden md:table-cell">
                                <span class="text-xs text-slate-400">{{ $doc->file_size_formatted }}</span>
                                <span class="ml-2 px-2 py-0.5 rounded text-xs bg-blue-50 text-blue-600 font-mono font-semibold">{{ $doc->file_type }}</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('documents.view', $doc) }}" target="_blank"
                                       class="px-3 py-1.5 border border-blue-600 text-blue-600 hover:bg-blue-600 hover:text-white text-xs font-semibold rounded-lg transition-colors">
                                        Lihat
                                    </a>
                                    <a href="{{ route('documents.download', $doc) }}"
                                       class="px-3 py-1.5 bg-slate-100 text-slate-600 hover:bg-slate-200 text-xs font-semibold rounded-lg transition-colors">
                                        Unduh
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center text-slate-400">
                                <svg class="w-12 h-12 mx-auto mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                Tidak ada dokumen yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="px-6 py-4 border-t border-slate-100">{{ $documents->links() }}</div>
        </div>
    </div>
</div>
@endsection
