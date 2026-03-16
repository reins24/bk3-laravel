@extends('public.layout')
@section('title', 'Berita')

@section('content')

{{-- Page Header --}}
<div class="relative bg-slate-900 text-white pt-32 pb-16 overflow-hidden"
     @if($siteSettings['header_img_berita'] ?? null)
         style="background-image: url('{{ Storage::url($siteSettings['header_img_berita']) }}'); background-size: cover; background-position: center;"
     @endif>
    <div class="absolute inset-0 bg-gradient-to-br from-slate-900/90 via-blue-950/80 to-slate-900/90"></div>
    <div class="absolute top-0 right-0 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-blue-400 font-semibold text-sm uppercase tracking-widest mb-3">Informasi Terkini</p>
        <h1 class="text-4xl font-bold">Berita &amp; Pengumuman</h1>
        <p class="text-slate-400 mt-3">Informasi terkini dari Balai K3 Medan</p>
    </div>
</div>

<div class="bg-slate-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Filter kategori --}}
        @if($categories->isNotEmpty())
            <div class="flex flex-wrap gap-2 mb-10">
                <a href="{{ route('news') }}"
                   class="px-5 py-2 rounded-full text-sm font-medium border transition-colors {{ !request('category') ? 'bg-blue-600 text-white border-blue-600' : 'border-slate-300 text-slate-600 hover:border-blue-400 bg-white' }}">
                    Semua
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('news', ['category' => $cat]) }}"
                       class="px-5 py-2 rounded-full text-sm font-medium border transition-colors {{ request('category') === $cat ? 'bg-blue-600 text-white border-blue-600' : 'border-slate-300 text-slate-600 hover:border-blue-400 bg-white' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>
        @endif

        @if($articles->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($articles as $i => $article)
                    <a href="{{ route('news.detail', $article) }}" class="group" data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 100 }}">
                        <div class="bg-white border border-slate-100 rounded-xl overflow-hidden hover:shadow-xl transition-all duration-300 hover:border-blue-100 h-full flex flex-col">
                            @if($article->image)
                                <div class="overflow-hidden h-48">
                                    <img src="{{ Storage::url($article->image) }}" alt="{{ $article->title }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                </div>
                            @else
                                <div class="h-48 bg-gradient-to-br from-blue-100 to-slate-200 flex items-center justify-center">
                                    <svg class="w-16 h-16 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                                </div>
                            @endif
                            <div class="p-6 flex flex-col flex-1">
                                <span class="text-xs text-blue-600 font-semibold uppercase tracking-widest mb-3">{{ $article->category }}</span>
                                <h3 class="font-bold text-slate-900 group-hover:text-blue-700 transition-colors leading-snug mb-3">
                                    {{ $article->title }}
                                </h3>
                                <p class="text-sm text-slate-500 leading-relaxed flex-1">{{ Str::limit($article->excerpt, 110) }}</p>
                                <p class="text-xs text-slate-400 mt-4 pt-4 border-t border-slate-100">{{ $article->published_at?->isoFormat('D MMMM Y') }}</p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="mt-10">{{ $articles->links() }}</div>
        @else
            <div class="text-center py-20 text-slate-400">
                <svg class="w-16 h-16 mx-auto mb-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                <p>Belum ada berita yang dipublikasikan.</p>
            </div>
        @endif
    </div>
</div>
@endsection
