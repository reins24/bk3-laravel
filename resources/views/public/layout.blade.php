<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta-description', 'Balai K3 Medan - Balai Keselamatan dan Kesehatan Kerja Medan, Kementerian Ketenagakerjaan RI')">
    <title>@yield('title', 'Beranda') — {{ $siteSettings['nama_instansi'] ?? 'Balai K3 Medan' }}</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 font-sans antialiased">

{{-- ── Loading Screen ── --}}
<div id="page-loader" class="fixed inset-0 z-[9999] flex flex-col items-center justify-center bg-white">
    <div class="flex flex-col items-center gap-4">
        <img src="{{ asset('favicon.png') }}" alt="Logo" class="w-20 h-20 object-contain">
        <div class="flex gap-1.5">
            <span class="w-2 h-2 rounded-full bg-blue-700 animate-bounce" style="animation-delay:0ms"></span>
            <span class="w-2 h-2 rounded-full bg-blue-700 animate-bounce" style="animation-delay:150ms"></span>
            <span class="w-2 h-2 rounded-full bg-blue-700 animate-bounce" style="animation-delay:300ms"></span>
        </div>
        <p class="text-xs text-slate-400 tracking-widest uppercase">Memuat...</p>
    </div>
</div>
<script>
    window.addEventListener('load', function () {
        const loader = document.getElementById('page-loader');
        loader.style.transition = 'opacity 0.4s ease';
        loader.style.opacity = '0';
        setTimeout(() => loader.style.display = 'none', 400);
    });
</script>

{{-- ── Navbar ── --}}
<nav class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 text-white py-5"
     x-data="{ open: false, scrolled: false }"
     @scroll.window="scrolled = window.scrollY > 50"
     :class="(scrolled || open) ? 'nav-scrolled bg-white shadow-lg !py-3 text-slate-800' : 'nav-transparent bg-transparent text-white'">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center">
            <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                @if($siteSettings['logo'] ?? null)
                    <img src="{{ Storage::url($siteSettings['logo']) }}" alt="Logo" class="h-10 w-auto object-contain">
                @else
                    <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold text-sm">K3</div>
                @endif
                <div class="hidden md:block">
                    <p class="font-bold text-base leading-tight uppercase tracking-wide transition-colors" :class="(scrolled || open) ? 'text-black' : 'text-white'">{{ $siteSettings['nama_instansi'] ?? 'Balai K3 Medan' }}</p>
                </div>
            </a>

            <div class="hidden lg:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="nav-link text-sm font-medium {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                <div class="relative" x-data="{ show: false }" @click.outside="show=false" @mouseenter="show=true" @mouseleave="show=false">
                    <button @click="show=!show" class="nav-link text-sm font-medium flex items-center gap-1 {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                        Profil <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="show" x-cloak x-transition class="absolute top-full left-0 mt-2 w-56 bg-white rounded-xl shadow-xl border border-slate-100 py-2 z-50">
                        <a href="{{ route('profile.sejarah') }}" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-blue-50 hover:text-blue-700 transition-colors">Sejarah &amp; Visi Misi</a>
                        <a href="{{ route('profile.struktur') }}" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-blue-50 hover:text-blue-700 transition-colors">Struktur Organisasi</a>
                        <a href="{{ route('profile.tugas') }}" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-blue-50 hover:text-blue-700 transition-colors">Tugas &amp; Fungsi</a>
                    </div>
                </div>
                <a href="{{ route('services') }}" class="nav-link text-sm font-medium {{ request()->routeIs('services') ? 'active' : '' }}">Layanan K3</a>
                <a href="{{ route('documents') }}" class="nav-link text-sm font-medium {{ request()->routeIs('documents') ? 'active' : '' }}">Informasi Publik</a>
                <a href="{{ route('news') }}" class="nav-link text-sm font-medium {{ request()->routeIs('news*') ? 'active' : '' }}">Berita</a>
                <a href="{{ route('contact') }}" class="nav-link text-sm font-medium {{ request()->routeIs('contact') ? 'active' : '' }}">Hubungi Kami</a>
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="text-xs px-3 py-1.5 rounded-full bg-blue-600 hover:bg-blue-500 transition-colors font-semibold">Admin</a>
                @endauth
            </div>

            <button @click="open=!open" class="lg:hidden p-2 rounded-lg transition-colors" :class="(scrolled || open) ? 'hover:bg-slate-100 text-slate-800' : 'hover:bg-white/10 text-white'">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div x-show="open" x-transition class="lg:hidden mt-4 pb-4 border-t pt-4 space-y-1 border-slate-200">
            <a href="{{ route('home') }}" class="block px-3 py-2.5 rounded-lg text-sm transition-colors text-slate-700 hover:bg-slate-100">Beranda</a>
            <a href="{{ route('profile.sejarah') }}" class="block px-3 py-2.5 rounded-lg text-sm transition-colors text-slate-700 hover:bg-slate-100">Profil</a>
            <a href="{{ route('services') }}" class="block px-3 py-2.5 rounded-lg text-sm transition-colors text-slate-700 hover:bg-slate-100">Layanan K3</a>
            <a href="{{ route('documents') }}" class="block px-3 py-2.5 rounded-lg text-sm transition-colors text-slate-700 hover:bg-slate-100">Informasi Publik</a>
            <a href="{{ route('news') }}" class="block px-3 py-2.5 rounded-lg text-sm transition-colors text-slate-700 hover:bg-slate-100">Berita</a>
            <a href="{{ route('contact') }}" class="block px-3 py-2.5 rounded-lg text-sm transition-colors text-slate-700 hover:bg-slate-100">Hubungi Kami</a>
        </div>
    </div>
</nav>

{{-- ── Page Content ── --}}
<main>
    @yield('content')
</main>

{{-- ── Footer ── --}}
<footer class="bg-slate-900 text-white pt-16 pb-8 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12 mb-12">
            <div class="space-y-4">
                <div class="flex items-center space-x-3 mb-6">
                    @if($siteSettings['logo'] ?? null)
                        <img src="{{ Storage::url($siteSettings['logo']) }}" alt="Logo" class="h-10 w-auto object-contain">
                    @else
                        <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold text-sm">K3</div>
                    @endif
                    <div>
                        <p class="font-bold text-base leading-tight uppercase">{{ $siteSettings['nama_instansi'] ?? 'Balai K3 Medan' }}</p>
                    </div>
                </div>
                <p class="text-slate-400 text-sm leading-relaxed">{{ $siteSettings['footer_deskripsi'] ?? '' }}</p>
            </div>

            <div>
                <h3 class="text-base font-bold mb-6 border-b-2 border-blue-600 inline-block pb-1">Hubungi Kami</h3>
                <ul class="space-y-4 text-sm text-slate-400">
                    @if($siteSettings['footer_alamat'] ?? null)
                    <li class="flex items-start space-x-3">
                        <svg class="w-5 h-5 text-blue-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>{{ $siteSettings['footer_alamat'] }}</span>
                    </li>
                    @endif
                    @if($siteSettings['footer_telepon'] ?? null)
                    <li class="flex items-center space-x-3">
                        <svg class="w-5 h-5 text-blue-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <a href="tel:{{ $siteSettings['footer_telepon'] }}" class="hover:text-blue-400 transition-colors">{{ $siteSettings['footer_telepon'] }}</a>
                    </li>
                    @endif
                    @if($siteSettings['footer_email'] ?? null)
                    <li class="flex items-center space-x-3">
                        <svg class="w-5 h-5 text-blue-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <a href="mailto:{{ $siteSettings['footer_email'] }}" class="hover:text-blue-400 transition-colors">{{ $siteSettings['footer_email'] }}</a>
                    </li>
                    @endif
                    @if($siteSettings['footer_jam'] ?? null)
                    <li class="flex items-center space-x-3">
                        <svg class="w-5 h-5 text-blue-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ $siteSettings['footer_jam'] }}</span>
                    </li>
                    @endif
                </ul>
            </div>

            {{-- Google Maps kecil --}}
            @if($siteSettings['gmaps_embed_url'] ?? null)
            <div class="w-full h-48 rounded-xl overflow-hidden border border-slate-700">
                <iframe src="{{ $siteSettings['gmaps_embed_url'] }}"
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            @endif
        </div>

        <div class="border-t border-slate-800 pt-8 flex flex-col md:flex-row justify-between items-center text-xs text-slate-500">
            <p>&copy; {{ date('Y') }} {{ $siteSettings['footer_copyright'] ?? 'Balai K3 Medan — Kementerian Ketenagakerjaan RI. Hak cipta dilindungi.' }}</p>
            <div class="flex space-x-6 mt-4 md:mt-0">
                <a href="#" class="hover:text-blue-400 transition-colors">Kebijakan Privasi</a>
                <a href="#" class="hover:text-blue-400 transition-colors">Syarat Layanan</a>
                <a href="#" class="hover:text-blue-400 transition-colors">Peta Situs</a>
            </div>
        </div>
    </div>
</footer>
@stack('scripts')
</body>
</html>
