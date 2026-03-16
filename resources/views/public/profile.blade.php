@extends('public.layout')
@section('title', 'Profil')
@section('meta-description', 'Profil Balai K3 Medan — Sejarah, Visi Misi, Struktur Organisasi, dan Tugas Fungsi.')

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
        <h1 class="text-4xl font-bold">Profil Balai K3 Medan</h1>
        <p class="text-slate-400 mt-3 max-w-xl">Mengenal lebih dekat instansi kami — sejarah, visi misi, dan tugas fungsi.</p>
    </div>
</div>

<div class="bg-slate-50 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-20">

        {{-- Sejarah & Visi Misi --}}
        <section id="sejarah" class="scroll-mt-24">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
                <div>
                    <p class="text-blue-600 font-semibold text-sm uppercase tracking-widest mb-3">Latar Belakang</p>
                    <h2 class="text-3xl font-bold text-slate-900 mb-6">Sejarah Singkat</h2>
                    <div class="space-y-4 text-slate-600 leading-relaxed">
                        @foreach(array_filter(explode("\n", $sections['sejarah'] ?? '')) as $para)
                            <p>{{ trim($para) }}</p>
                        @endforeach
                    </div>
                </div>
                <div class="space-y-4">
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
        </section>

        {{-- Tugas & Fungsi --}}
        <section id="tugas" class="scroll-mt-24">
            <div class="text-center mb-10">
                <p class="text-blue-600 font-semibold text-sm uppercase tracking-widest mb-3">Peran Kami</p>
                <h2 class="text-3xl font-bold text-slate-900">Tugas &amp; Fungsi</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach(json_decode($sections['tugas_fungsi'] ?? '[]', true) ?: [] as $item)
                    <div class="bg-white rounded-xl shadow-md hover:shadow-xl p-8 flex flex-col hover:-translate-y-2 transition-all duration-300 border-t-4 border-blue-600 group">
                        <div class="p-4 bg-blue-50 rounded-xl text-blue-600 w-fit mb-5 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['path'] }}"/></svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2 group-hover:text-blue-700 transition-colors">{{ $item['title'] }}</h3>
                        <p class="text-slate-600 text-sm leading-relaxed">{{ $item['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Struktur Organisasi --}}
        <section id="struktur" class="scroll-mt-24">
            <div class="text-center mb-10">
                <p class="text-blue-600 font-semibold text-sm uppercase tracking-widest mb-3">Organisasi</p>
                <h2 class="text-3xl font-bold text-slate-900">Struktur Organisasi</h2>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-10">
                @php
                    $kepala = json_decode($sections['struktur_kepala'] ?? '{}', true) ?: [];
                    $units  = json_decode($sections['struktur_unit']   ?? '[]', true) ?: [];
                @endphp
                <div class="flex flex-col items-center space-y-4">
                    {{-- Kepala --}}
                    <div class="bg-blue-700 text-white px-10 py-4 rounded-xl shadow-md text-center">
                        <p class="font-bold text-base">{{ $kepala['jabatan'] ?? 'Kepala Balai K3 Medan' }}</p>
                        <p class="text-blue-200 text-sm mt-1">{{ $kepala['nama'] ?? '' }}</p>
                    </div>
                    <div class="w-px h-8 bg-slate-300"></div>
                    {{-- Units --}}
                    <div class="grid grid-cols-1 sm:grid-cols-{{ min(count($units), 3) }} gap-6 w-full max-w-4xl">
                        @foreach($units as $unit)
                            <div class="bg-blue-50 border border-blue-200 rounded-xl overflow-hidden">
                                {{-- Header unit --}}
                                <div class="bg-blue-600 text-white px-4 py-3 text-center">
                                    <p class="font-bold text-sm">{{ $unit['jabatan'] ?? '' }}</p>
                                    <p class="text-blue-200 text-xs mt-0.5">{{ $unit['nama'] ?? '' }}</p>
                                </div>
                                {{-- Anggota --}}
                                @if(!empty($unit['anggota']))
                                    <ul class="divide-y divide-blue-100">
                                        @foreach($unit['anggota'] as $anggota)
                                            <li class="px-4 py-2.5">
                                                <p class="text-blue-800 text-xs font-semibold">{{ $anggota['jabatan'] ?? '' }}</p>
                                                <p class="text-blue-600 text-xs">{{ $anggota['nama'] ?? '' }}</p>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

    </div>
</div>

{{-- CTA --}}
<div class="bg-blue-700 text-white py-12">
    <div class="max-w-3xl mx-auto px-4 text-center">
        <h2 class="text-2xl font-bold mb-3">Ingin Mengetahui Lebih Lanjut?</h2>
        <p class="text-blue-200 mb-6">Hubungi tim kami untuk informasi lebih lanjut tentang layanan dan program Balai K3 Medan.</p>
        <a href="{{ route('contact') }}" class="px-8 py-3 bg-white text-blue-700 font-bold rounded-full hover:bg-blue-50 transition-all inline-block">
            Hubungi Kami
        </a>
    </div>
</div>

@endsection
