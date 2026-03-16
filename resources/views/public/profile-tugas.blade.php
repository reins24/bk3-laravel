@extends('public.layout')
@section('title', 'Tugas & Fungsi')
@section('meta-description', 'Tugas dan Fungsi Balai K3 Medan — Kementerian Ketenagakerjaan RI.')

@section('content')

{{-- Page Header --}}
<div class="relative bg-slate-900 text-white pt-32 pb-16 overflow-hidden"
     @if($siteSettings['header_img_profil'] ?? null)
         style="background-image: url('{{ Storage::url($siteSettings['header_img_profil']) }}'); background-size: cover; background-position: center;"
     @endif>
    <div class="absolute inset-0 bg-gradient-to-br from-slate-900/90 via-blue-950/80 to-slate-900/90"></div>
    <div class="absolute top-0 right-0 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-blue-400 font-semibold text-sm uppercase tracking-widest mb-3">Peran Kami</p>
        <h1 class="text-4xl font-bold">Tugas &amp; Fungsi</h1>
        <p class="text-slate-400 mt-3 max-w-xl">Tugas pokok dan fungsi Balai K3 Medan.</p>
    </div>
</div>

<div class="bg-slate-50 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            @foreach(json_decode($sections['tugas_fungsi'] ?? '[]', true) ?: [] as $i => $item)
                <div data-aos="fade-up" data-aos-delay="{{ ($i % 2) * 100 }}"
                     class="bg-white rounded-xl shadow-md hover:shadow-xl p-8 flex flex-col hover:-translate-y-2 transition-all duration-300 border-t-4 border-blue-600 group">
                    <div class="p-4 bg-blue-50 rounded-xl text-blue-600 w-fit mb-5 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        @if(!empty($item['path']))
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['path'] }}"/></svg>
                        @else
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                        @endif
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2 group-hover:text-blue-700 transition-colors">{{ $item['title'] }}</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">{{ $item['desc'] }}</p>
                </div>
            @endforeach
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