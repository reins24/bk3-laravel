@extends('public.layout')
@section('title', 'Layanan K3')

@section('content')

{{-- Page Header --}}
<div class="relative bg-slate-900 text-white pt-32 pb-16 overflow-hidden"
     @if($siteSettings['header_img_layanan'] ?? null)
         style="background-image: url('{{ Storage::url($siteSettings['header_img_layanan']) }}'); background-size: cover; background-position: center;"
     @endif>
    <div class="absolute inset-0 bg-gradient-to-br from-slate-900/90 via-blue-950/80 to-slate-900/90"></div>
    <div class="absolute top-0 right-0 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-blue-400 font-semibold text-sm uppercase tracking-widest mb-3">Layanan Kami</p>
        <h1 class="text-4xl font-bold">Layanan K3</h1>
        <p class="text-slate-400 mt-3 max-w-xl">Layanan keselamatan dan kesehatan kerja yang komprehensif dan terpercaya untuk industri Anda.</p>
    </div>
</div>

<div class="bg-slate-50 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($services->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($services as $i => $service)
                    <div data-aos="fade-up" data-aos-delay="{{ ($i % 2) * 100 }}"
                         class="bg-white rounded-xl shadow-md hover:shadow-xl p-8 flex flex-col hover:-translate-y-2 transition-all duration-300 border-t-4 border-blue-600 group">
                        <div class="p-4 bg-blue-50 rounded-xl text-blue-600 w-fit mb-5 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        @if($service->image)
                            <img src="{{ Storage::url($service->image) }}" alt="{{ $service->title }}"
                                 class="w-full h-40 object-cover rounded-lg mb-4">
                        @endif
                        <h3 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-blue-700 transition-colors">{{ $service->title }}</h3>
                        <p class="text-slate-600 text-sm leading-relaxed flex-1">{{ $service->description }}</p>
                        <div class="mt-6 pt-5 border-t border-slate-100">
                            <a href="{{ route('contact') }}"
                               class="text-blue-600 font-semibold text-sm hover:text-blue-700 transition-colors inline-flex items-center gap-1">
                                Ajukan Permohonan
                                <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-20 text-slate-400">
                <svg class="w-16 h-16 mx-auto mb-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                <p>Layanan akan segera tersedia.</p>
            </div>
        @endif
    </div>
</div>

{{-- CTA --}}
<div class="bg-blue-700 text-white py-12">
    <div class="max-w-3xl mx-auto px-4 text-center">
        <h2 class="text-2xl font-bold mb-3">Butuh Informasi Lebih Lanjut?</h2>
        <p class="text-blue-200 mb-6">Hubungi tim kami untuk konsultasi dan pengajuan permohonan layanan K3.</p>
        <a href="{{ route('contact') }}" class="px-8 py-3 bg-white text-blue-700 font-bold rounded-full hover:bg-blue-50 transition-all inline-block">
            Hubungi Kami
        </a>
    </div>
</div>
@endsection
