@extends('public.layout')
@section('title', $article->title)
@section('meta-description', $article->excerpt)

@php
    $wordCount = str_word_count(strip_tags($article->content));
    $readingTime = max(1, ceil($wordCount / 200));
@endphp

@section('content')

{{-- Hero Header --}}
<div class="relative bg-slate-900 text-white overflow-hidden"
     @if($siteSettings['header_img_berita'] ?? null)
         style="background-image: url('{{ Storage::url($siteSettings['header_img_berita']) }}'); background-size: cover; background-position: center;"
     @endif>
    <div class="absolute inset-0 bg-gradient-to-b from-slate-900/80 via-slate-900/70 to-slate-900/95"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-36 pb-14">
        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-xs text-slate-400 mb-5">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a>
            <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('news') }}" class="hover:text-white transition-colors">Berita</a>
            <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-slate-300 truncate">{{ Str::limit($article->title, 45) }}</span>
        </nav>

        {{-- Category --}}
        <span class="inline-block text-xs font-bold uppercase tracking-widest bg-blue-600 text-white px-3 py-1 rounded-full mb-5">
            {{ $article->category }}
        </span>

        {{-- Title --}}
        <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold leading-tight text-white mb-5 max-w-3xl">
            {{ $article->title }}
        </h1>

        {{-- Meta row --}}
        <div class="flex flex-wrap items-center gap-4 text-sm text-slate-400">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-full bg-blue-600 flex items-center justify-center text-white text-xs font-bold shrink-0">
                    {{ strtoupper(substr($article->user?->name ?? 'A', 0, 1)) }}
                </div>
                <span class="text-slate-300">{{ $article->user?->name ?? 'Admin' }}</span>
            </div>
            <span class="text-slate-600">·</span>
            <div class="flex items-center gap-1.5">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>{{ $article->published_at?->isoFormat('D MMMM Y') }}</span>
            </div>
            <span class="text-slate-600">·</span>
            <div class="flex items-center gap-1.5">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ $readingTime }} menit baca</span>
            </div>
        </div>
    </div>
</div>

{{-- Main Content --}}
<div class="bg-slate-50 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="lg:grid lg:grid-cols-3 lg:gap-8 xl:gap-10">

            {{-- ── Kolom Kiri: Artikel ── --}}
            <div class="lg:col-span-2" data-aos="fade-up">

                {{-- Featured Image --}}
                @if($article->image)
                    <div class="rounded-2xl overflow-hidden mb-8 shadow-xl -mt-6 ring-1 ring-slate-200">
                        <img src="{{ Storage::url($article->image) }}" alt="{{ $article->title }}"
                             class="w-full object-cover max-h-[480px]">
                    </div>
                @endif

                {{-- Article Body --}}
                <div class="bg-white rounded-2xl shadow-sm ring-1 ring-slate-100 overflow-hidden">

                    {{-- Excerpt / Lead --}}
                    @if($article->excerpt)
                        <div class="px-8 md:px-10 pt-8 pb-6 border-b border-slate-100 bg-blue-50/50">
                            <p class="text-base text-slate-600 leading-relaxed font-medium italic">{{ $article->excerpt }}</p>
                        </div>
                    @endif

                    {{-- Content --}}
                    <div class="px-8 md:px-10 py-8">
                        <div class="prose prose-slate prose-lg max-w-none
                            prose-headings:font-bold prose-headings:text-slate-800
                            prose-p:text-slate-700 prose-p:leading-relaxed
                            prose-a:text-blue-600 prose-a:no-underline hover:prose-a:underline
                            prose-strong:text-slate-800
                            prose-blockquote:border-blue-500 prose-blockquote:bg-blue-50 prose-blockquote:py-1 prose-blockquote:rounded-r-lg
                            [&_img]:w-full [&_img]:h-auto [&_img]:rounded-xl [&_img]:my-6 [&_img]:shadow-md">
                            {!! \Stevebauman\Purify\Facades\Purify::clean($article->content) !!}
                        </div>
                    </div>

                    {{-- Footer: kategori + share --}}
                    <div class="px-8 md:px-10 py-6 border-t border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="text-xs text-slate-400 font-medium uppercase tracking-wide">Kategori:</span>
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full">{{ $article->category }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs text-slate-400 font-medium uppercase tracking-wide mr-1">Bagikan:</span>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" rel="noopener"
                               class="w-8 h-8 flex items-center justify-center rounded-full bg-[#1877F2] text-white hover:opacity-90 transition-opacity">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($article->title) }}" target="_blank" rel="noopener"
                               class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-800 text-white hover:opacity-90 transition-opacity">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                            </a>
                            <a href="https://wa.me/?text={{ urlencode($article->title . ' ' . request()->url()) }}" target="_blank" rel="noopener"
                               class="w-8 h-8 flex items-center justify-center rounded-full bg-[#25D366] text-white hover:opacity-90 transition-opacity">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Author Card --}}
                <div class="mt-6 bg-white rounded-2xl shadow-sm ring-1 ring-slate-100 p-6 flex items-center gap-4">
                    <div class="w-14 h-14 rounded-full bg-gradient-to-br from-blue-600 to-blue-800 flex items-center justify-center text-white text-xl font-bold shrink-0">
                        {{ strtoupper(substr($article->user?->name ?? 'A', 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 uppercase tracking-wide font-semibold mb-0.5">Ditulis oleh</p>
                        <p class="font-bold text-slate-800">{{ $article->user?->name ?? 'Admin' }}</p>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $article->user?->role_label ?? 'Administrator' }} · Balai K3 Medan</p>
                    </div>
                    <div class="ml-auto hidden sm:block">
                        <a href="{{ route('news') }}"
                           class="inline-flex items-center gap-2 px-4 py-2 border border-slate-200 text-slate-600 hover:bg-slate-50 text-sm font-medium rounded-xl transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                            Kembali
                        </a>
                    </div>
                </div>

            </div>{{-- end kolom kiri --}}

            {{-- ── Kolom Kanan: Sidebar ── --}}
            <div class="lg:col-span-1 mt-8 lg:mt-0" data-aos="fade-left" data-aos-delay="150">
                <div class="sticky top-24">

                    <div class="bg-white rounded-2xl shadow-sm ring-1 ring-slate-100 overflow-hidden">
                        <div class="px-5 py-4 border-b border-slate-100 flex items-center gap-2">
                            <div class="w-1 h-5 bg-blue-600 rounded-full"></div>
                            <h2 class="font-bold text-slate-800">Berita Terkait</h2>
                        </div>
                        <div class="divide-y divide-slate-100">
                            @foreach($related as $rel)
                                <a href="{{ route('news.detail', $rel) }}" class="group flex gap-3 p-4 hover:bg-slate-50 transition-colors">
                                    <div class="shrink-0 w-24 h-20 rounded-lg overflow-hidden bg-gradient-to-br from-blue-100 to-slate-200">
                                        @if($rel->image)
                                            <img src="{{ Storage::url($rel->image) }}" alt="{{ $rel->title }}"
                                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <svg class="w-6 h-6 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-semibold text-slate-800 group-hover:text-blue-700 transition-colors leading-snug line-clamp-2 mb-1">
                                            {{ $rel->title }}
                                        </p>
                                        <p class="text-xs text-slate-500 line-clamp-2 mb-1.5">{{ $rel->excerpt }}</p>
                                        <p class="text-xs text-slate-400">{{ $rel->published_at?->isoFormat('D MMM Y') }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                        <div class="px-5 py-3 border-t border-slate-100">
                            <a href="{{ route('news') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium flex items-center gap-1">
                                Lihat semua berita
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>

                </div>
            </div>{{-- end sidebar --}}

        </div>{{-- end grid --}}

        {{-- Back button mobile --}}
        <div class="mt-6 lg:hidden">
            <a href="{{ route('news') }}"
               class="flex items-center justify-center gap-2 w-full py-3 border border-slate-200 text-slate-600 hover:bg-slate-50 text-sm font-medium rounded-xl transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Kembali ke Berita
            </a>
        </div>

    </div>
</div>

@endsection
