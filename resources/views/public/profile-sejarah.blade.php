@extends('public.layout')
@section('title', 'Sejarah & Visi Misi')
@section('meta-description', 'Sejarah, Visi dan Misi Balai K3 Medan — Kementerian Ketenagakerjaan RI.')

@section('content')

{{-- Page Header --}}
<div class="relative bg-slate-900 text-white pt-32 pb-16 overflow-hidden"
     @if($siteSettings['header_img_profil'] ?? null)
         style="background-image: url('{{ Storage::url($siteSettings['header_img_profil']) }}'); background-size: cover; background-position: center;"
     @endif>
    <div class="absolute inset-0 bg-gradient-to-br from-slate-900/90 via-blue-950/80 to-slate-900/90"></div>
    <div class="absolute top-0 right-0 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-blue-400 font-semibold text-sm uppercase tracking-widest mb-3">Tentang Kami</p>
        <h1 class="text-4xl font-bold">Sejarah &amp; Visi Misi</h1>
        <p class="text-slate-400 mt-3 max-w-xl">Latar belakang, visi, dan misi Balai K3 Medan.</p>
    </div>
</div>

<div class="bg-slate-50 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
            <div data-aos="fade-right">
                <p class="text-blue-600 font-semibold text-sm uppercase tracking-widest mb-3">Latar Belakang</p>
                <h2 class="text-3xl font-bold text-slate-900 mb-6">Sejarah Singkat</h2>
                <div class="space-y-4 text-slate-600 leading-relaxed">
                    @foreach(array_filter(explode("\n", $sections['sejarah'] ?? '')) as $para)
                        <p>{{ trim($para) }}</p>
                    @endforeach
                </div>
            </div>
            <div class="space-y-4" data-aos="fade-left" data-aos-delay="100">
                <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 border-l-4 border-l-blue-600">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="p-2 bg-blue-50 rounded-lg">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </div>
                        <h3 class="font-bold text-slate-900">Visi</h3>
                    </div>
                    <p class="text-slate-600 text-sm leading-relaxed">{{ $sections['visi'] ?? '' }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 border-l-4 border-l-cyan-500">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="p-2 bg-cyan-50 rounded-lg">
                            <svg class="w-5 h-5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                        </div>
                        <h3 class="font-bold text-slate-900">Misi</h3>
                    </div>
                    <ul class="text-slate-600 text-sm space-y-2 leading-relaxed">
                        @foreach(array_filter(explode("\n", $sections['misi'] ?? '')) as $poin)
                            <li class="flex items-start gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-cyan-500 mt-2 shrink-0"></span>
                                {{ trim($poin) }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- CTA --}}
<div class="bg-blue-700 text-white py-12">
    <div class="max-w-3xl mx-auto px-4 text-center" data-aos="zoom-in">
        <h2 class="text-2xl font-bold mb-3">Ingin Mengetahui Lebih Lanjut?</h2>
        <p class="text-blue-200 mb-6">Hubungi tim kami untuk informasi lebih lanjut tentang layanan dan program Balai K3 Medan.</p>
        <a href="{{ route('contact') }}" class="px-8 py-3 bg-white text-blue-700 font-bold rounded-full hover:bg-blue-50 transition-all inline-block">
            Hubungi Kami
        </a>
    </div>
</div>

@endsection