@extends('public.layout')
@section('title', 'Struktur Organisasi')
@section('meta-description', 'Struktur Organisasi Balai K3 Medan — Kementerian Ketenagakerjaan RI.')

@section('content')

{{-- Page Header --}}
<div class="relative bg-slate-900 text-white pt-32 pb-16 overflow-hidden"
     @if($siteSettings['header_img_profil'] ?? null)
         style="background-image: url('{{ Storage::url($siteSettings['header_img_profil']) }}'); background-size: cover; background-position: center;"
     @endif>
    <div class="absolute inset-0 bg-gradient-to-br from-slate-900/90 via-blue-950/80 to-slate-900/90"></div>
    <div class="absolute top-0 right-0 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-blue-400 font-semibold text-sm uppercase tracking-widest mb-3">Organisasi</p>
        <h1 class="text-4xl font-bold">Struktur Organisasi</h1>
        <p class="text-slate-400 mt-3 max-w-xl">Susunan organisasi Balai K3 Medan.</p>
    </div>
</div>

<div class="bg-slate-50 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-10">
            @php
                $kepala = json_decode($sections['struktur_kepala'] ?? '{}', true) ?: [];
                $units  = json_decode($sections['struktur_unit']   ?? '[]', true) ?: [];
            @endphp
            <div class="flex flex-col items-center space-y-4">
                {{-- Kepala --}}
                <div data-aos="fade-down" class="bg-blue-700 text-white px-10 py-4 rounded-xl shadow-md text-center">
                    <p class="font-bold text-base">{{ $kepala['jabatan'] ?? 'Kepala Balai K3 Medan' }}</p>
                    <p class="text-blue-200 text-sm mt-1">{{ $kepala['nama'] ?? '' }}</p>
                </div>
                <div class="w-px h-8 bg-slate-300"></div>
                {{-- Units --}}
                <div class="grid grid-cols-1 sm:grid-cols-{{ min(count($units), 3) }} gap-6 w-full max-w-4xl">
                    @foreach($units as $i => $unit)
                        <div data-aos="fade-up" data-aos-delay="{{ $i * 80 }}"
                             class="bg-blue-50 border border-blue-200 rounded-xl overflow-hidden">
                            <div class="bg-blue-600 text-white px-4 py-3 text-center">
                                <p class="font-bold text-sm">{{ $unit['jabatan'] ?? '' }}</p>
                                @if(!empty($unit['nama']))
                                    <p class="text-blue-200 text-xs mt-0.5">{{ $unit['nama'] }}</p>
                                @endif
                            </div>
                            @if(!empty($unit['jabatan_list']))
                                <div class="divide-y divide-blue-100">
                                    @foreach($unit['jabatan_list'] as $jabPos)
                                        <div class="px-4 py-2.5">
                                            <p class="text-blue-800 text-xs font-semibold mb-1">{{ $jabPos['jabatan'] ?? '' }}</p>
                                            @foreach($jabPos['orang'] ?? [] as $nama)
                                                <p class="text-blue-600 text-xs">{{ $nama }}</p>
                                            @endforeach
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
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
