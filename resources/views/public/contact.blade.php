@extends('public.layout')
@section('title', 'Hubungi Kami')

@section('content')

{{-- Page Header --}}
<div class="relative bg-slate-900 text-white pt-32 pb-16 overflow-hidden"
     @if($siteSettings['header_img_kontak'] ?? null)
         style="background-image: url('{{ Storage::url($siteSettings['header_img_kontak']) }}'); background-size: cover; background-position: center;"
     @endif>
    <div class="absolute inset-0 bg-gradient-to-br from-slate-900/90 via-blue-950/80 to-slate-900/90"></div>
    <div class="absolute top-0 right-0 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-blue-400 font-semibold text-sm uppercase tracking-widest mb-3">Kontak</p>
        <h1 class="text-4xl font-bold">Hubungi Kami</h1>
        <p class="text-slate-400 mt-3 max-w-xl">Kami siap membantu pertanyaan dan kebutuhan Anda seputar layanan K3.</p>
    </div>
</div>

<div class="bg-slate-50 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

            {{-- Info kontak --}}
            <div class="space-y-4">
                <h2 class="text-xl font-bold text-slate-900 mb-6">Informasi Kontak</h2>

                @foreach([
                    ['svg' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z', 'title' => 'Alamat', 'content' => $siteSettings['footer_alamat'] ?? ''],
                    ['svg' => 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z', 'title' => 'Telepon', 'content' => $siteSettings['footer_telepon'] ?? ''],
                    ['svg' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', 'title' => 'Email', 'content' => $siteSettings['footer_email'] ?? ''],
                    ['svg' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'Jam Operasional', 'content' => $siteSettings['footer_jam'] ?? ''],
                ] as $info)
                    @if($info['content'])
                    <div class="bg-white rounded-xl p-5 flex items-start space-x-4 shadow-sm border border-slate-100">
                        <div class="p-3 bg-blue-50 rounded-xl shrink-0">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $info['svg'] }}"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400 uppercase tracking-wide font-semibold mb-1">{{ $info['title'] }}</p>
                            <p class="text-slate-700 text-sm whitespace-pre-line">{{ $info['content'] }}</p>
                        </div>
                    </div>
                    @endif
                @endforeach
            </div>

            {{-- Form kontak --}}
            <div class="lg:col-span-2">
                <h2 class="text-xl font-bold text-slate-900 mb-6">Kirim Pesan</h2>

                @if(session('success'))
                    <div class="flex items-start gap-3 rounded-xl border border-green-400 bg-green-50 px-4 py-3 text-sm text-green-800 mb-6">
                        <span class="font-bold mt-0.5">✓</span>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-8">
                    <form method="POST" action="{{ route('contact.store') }}" class="space-y-5">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <x-form-input name="name" label="Nama Lengkap" :required="true" placeholder="Nama Anda" />
                            <x-form-input name="email" label="Alamat Email" type="email" :required="true" placeholder="email@contoh.com" />
                        </div>
                        <x-form-input name="phone" label="Nomor Telepon" placeholder="08xx-xxxx-xxxx (opsional)" />
                        <x-form-input name="subject" label="Subjek" :required="true" placeholder="Topik pesan Anda" />
                        <x-form-textarea name="message" label="Pesan" :required="true" rows="5"
                            placeholder="Tuliskan pesan, pertanyaan, atau kebutuhan Anda di sini..." />
                        <div class="pt-2">
                            <button type="submit"
                                class="px-8 py-3.5 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-full transition-all shadow-lg shadow-blue-600/20 hover:scale-105 transform">
                                Kirim Pesan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Google Maps --}}
        @if($siteSettings['gmaps_embed_url'] ?? null)
        <div class="mt-12 rounded-2xl overflow-hidden shadow-sm border border-slate-200">
            <iframe src="{{ $siteSettings['gmaps_embed_url'] }}"
                    width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        @endif
    </div>
</div>
@endsection
