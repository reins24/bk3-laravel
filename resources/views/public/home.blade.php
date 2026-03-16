@extends('public.layout')
@section('title', 'Beranda')

@section('content')

{{-- ── Hero Section ── --}}
@php
    $heroImages = collect([
        $siteSettings['header_img_home']   ?? null,
        $siteSettings['header_img_home_2'] ?? null,
        $siteSettings['header_img_home_3'] ?? null,
    ])->filter()->map(fn($p) => Storage::url($p))->values();
@endphp

<section class="relative min-h-screen bg-slate-900 text-white flex items-center overflow-hidden"
    x-data="{
        current: 0,
        total: {{ $heroImages->count() }},
        timer: null,
        init() {
            if (this.total > 1) this.startTimer();
        },
        startTimer() {
            clearInterval(this.timer);
            this.timer = setInterval(() => { this.next(); }, 4000);
        },
        prev() { this.current = (this.current - 1 + this.total) % this.total; this.startTimer(); },
        next() { this.current = (this.current + 1) % this.total; this.startTimer(); },
        go(i)  { this.current = i; this.startTimer(); }
    }" x-init="init()">

    {{-- Slideshow backgrounds --}}
    @foreach($heroImages as $i => $imgUrl)
    <div class="absolute inset-0 transition-opacity duration-1000"
         x-bind:class="{{ $i }} === current ? 'opacity-100' : 'opacity-0'">
        <img src="{{ $imgUrl }}" alt="" class="w-full h-full object-cover">
    </div>
    @endforeach

    {{-- Background gradient --}}
    <div class="absolute inset-0 bg-gradient-to-br from-slate-900/90 via-blue-950/80 to-slate-900/90"></div>
    {{-- Decorative orbs --}}
    <div class="absolute top-1/4 right-1/4 w-96 h-96 bg-blue-600/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-1/4 left-1/4 w-64 h-64 bg-cyan-500/10 rounded-full blur-3xl"></div>
    {{-- Pattern overlay --}}
    <div class="absolute inset-0 opacity-5" style="background-image: url('data:image/svg+xml,%3Csvg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;%3E%3Cg fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;%3E%3Cg fill=&quot;%23ffffff&quot; fill-opacity=&quot;1&quot;%3E%3Cpath d=&quot;M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z&quot;/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-28 pb-20 w-full">
        <div class="max-w-3xl">
            <span class="inline-flex items-center px-4 py-2 rounded-full bg-blue-500/20 border border-blue-400/30 text-blue-300 text-sm font-semibold mb-6">
                Kementerian Ketenagakerjaan RI
            </span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-6 drop-shadow-2xl">
                Selamat Datang di<br>
                <span class="bg-gradient-to-r from-blue-400 to-cyan-300 bg-clip-text text-transparent">Balai K3 Medan</span>
            </h1>
            <p class="text-lg md:text-xl text-slate-300 leading-relaxed mb-10 font-light max-w-2xl">
                Mewujudkan layanan K3 yang profesional, inovatif, dan terpercaya untuk melindungi tenaga kerja Indonesia di wilayah Sumatera Utara.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('services') }}"
                   class="px-8 py-4 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-full transition-all shadow-lg shadow-blue-600/30 hover:scale-105 transform inline-flex items-center gap-2">
                    Jelajahi Layanan
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('contact') }}"
                   class="px-8 py-4 bg-white/5 backdrop-blur-md hover:bg-white/10 text-white font-semibold rounded-full border border-white/20 hover:border-white/40 transition-all inline-flex items-center gap-2">
                    Hubungi Kami
                </a>
            </div>
        </div>
    </div>

    {{-- Scroll indicator --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 text-white/40 animate-bounce">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
    </div>
</section>

{{-- ── Service Cards ── --}}
<section class="bg-slate-50 pt-16 pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12" data-aos="fade-up">
            <h2 class="text-3xl font-bold text-slate-900">Layanan Unggulan</h2>
            <p class="text-slate-500 mt-3 max-w-xl mx-auto">Kami menyediakan berbagai layanan keselamatan dan kesehatan kerja yang komprehensif dan terpercaya.</p>
        </div>

        @if($services->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($services as $i => $service)
                    <div data-aos="fade-up" data-aos-delay="{{ $i * 100 }}"
                         class="bg-white rounded-xl shadow-md hover:shadow-xl p-8 flex items-start space-x-6 hover:-translate-y-2 transition-all duration-300 border-t-4 border-blue-600 group">
                        <div class="p-4 bg-blue-50 rounded-xl text-blue-600 shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-slate-900 mb-2 group-hover:text-blue-700 transition-colors">{{ $service->title }}</h3>
                            <p class="text-slate-600 text-sm leading-relaxed mb-4">{{ Str::limit($service->description, 110) }}</p>
                            <a href="{{ route('services') }}" class="text-blue-600 font-semibold text-sm hover:text-blue-700 transition-colors inline-flex items-center gap-1">
                                Selengkapnya
                                <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-10">
                <a href="{{ route('services') }}" class="px-8 py-3 border-2 border-blue-600 text-blue-600 hover:bg-blue-600 hover:text-white font-semibold rounded-full transition-all">
                    Lihat Semua Layanan
                </a>
            </div>
        @else
            <p class="text-center text-slate-400 py-12">Layanan akan segera tersedia.</p>
        @endif
    </div>
</section>

{{-- ── Berita Terbaru ── --}}
<section class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-12" data-aos="fade-up">
            <div>
                <p class="text-blue-600 font-semibold text-sm uppercase tracking-widest mb-2">Informasi Terkini</p>
                <h2 class="text-3xl font-bold text-slate-900">Berita &amp; Pengumuman</h2>
            </div>
            <a href="{{ route('news') }}" class="hidden sm:inline-flex items-center gap-2 text-blue-600 font-semibold text-sm hover:text-blue-700 transition-colors">
                Semua Berita
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        @if($latestArticles->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($latestArticles as $i => $article)
                    <a href="{{ route('news.detail', $article) }}" class="group" data-aos="fade-up" data-aos-delay="{{ $i * 100 }}">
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
                                <h3 class="font-bold text-slate-900 group-hover:text-blue-700 transition-colors leading-snug mb-3 text-base">
                                    {{ $article->title }}
                                </h3>
                                <p class="text-sm text-slate-500 leading-relaxed flex-1">{{ Str::limit($article->excerpt, 100) }}</p>
                                <p class="text-xs text-slate-400 mt-4 pt-4 border-t border-slate-100">{{ $article->published_at?->isoFormat('D MMMM Y') }}</p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <p class="text-center text-slate-400 py-12">Belum ada berita yang dipublikasikan.</p>
        @endif
    </div>
</section>

{{-- ── CTA Section ── --}}
<section class="bg-slate-900 text-white py-20">
    <div class="max-w-3xl mx-auto px-4 text-center" data-aos="zoom-in">
        <h2 class="text-3xl md:text-4xl font-bold mb-4">Butuh Konsultasi K3?</h2>
        <p class="text-slate-400 mb-10 text-lg leading-relaxed">Tim ahli kami siap membantu perusahaan Anda memenuhi standar keselamatan dan kesehatan kerja yang berlaku.</p>
        <a href="{{ route('contact') }}"
           class="px-10 py-4 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-full transition-all shadow-lg shadow-blue-600/30 hover:scale-105 transform inline-block">
            Hubungi Kami Sekarang
        </a>
    </div>
</section>

@endsection
