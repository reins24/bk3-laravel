@extends('admin.layout')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan data website Balai K3 Medan')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4 mb-6">
    @php
        $cards = [
            ['label' => 'Layanan K3',    'value' => $stats['services'],  'color' => 'blue',   'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>'],
            ['label' => 'Berita',         'value' => $stats['articles'],  'color' => 'green',  'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>'],
            ['label' => 'Dok. Publik',    'value' => $stats['documents'], 'color' => 'yellow', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>'],
            ['label' => 'Pesan Belum Dibaca', 'value' => $stats['unread'], 'color' => 'red',  'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>'],
            ['label' => 'Total User',     'value' => $stats['users'],    'color' => 'purple', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>'],
        ];
        $colorMap = [
            'blue'   => ['bg' => 'bg-blue-50',   'text' => 'text-blue-600',   'icon' => 'text-blue-400'],
            'green'  => ['bg' => 'bg-green-50',  'text' => 'text-green-600',  'icon' => 'text-green-400'],
            'yellow' => ['bg' => 'bg-amber-50',  'text' => 'text-amber-600',  'icon' => 'text-amber-400'],
            'red'    => ['bg' => 'bg-red-50',    'text' => 'text-red-600',    'icon' => 'text-red-400'],
            'purple' => ['bg' => 'bg-purple-50', 'text' => 'text-purple-600', 'icon' => 'text-purple-400'],
        ];
    @endphp

    @foreach($cards as $card)
        @php $c = $colorMap[$card['color']]; @endphp
        <div class="bg-white rounded-xl border border-gray-100 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-400 uppercase tracking-wide">{{ $card['label'] }}</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $card['value'] }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg {{ $c['bg'] }} flex items-center justify-center">
                    <svg class="w-5 h-5 {{ $c['icon'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $card['icon'] !!}</svg>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl border border-gray-100 p-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-700">Berita Terbaru</h3>
            <a href="{{ route('admin.articles.index') }}" class="text-xs text-blue-600 hover:text-blue-800 font-medium">Lihat Semua</a>
        </div>
        @forelse($latestArticles as $article)
            <div class="flex items-center justify-between py-2.5 border-b border-gray-50 last:border-0">
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-medium text-gray-800 truncate">{{ $article->title }}</p>
                    <p class="text-xs text-gray-400">{{ $article->created_at->diffForHumans() }}</p>
                </div>
                <span class="ml-3 text-xs px-2 py-0.5 rounded-full {{ $article->is_published ? 'bg-green-50 text-green-600' : 'bg-gray-100 text-gray-500' }}">
                    {{ $article->is_published ? 'Publik' : 'Draft' }}
                </span>
            </div>
        @empty
            <p class="text-sm text-gray-400 py-4 text-center">Belum ada berita.</p>
        @endforelse
    </div>

    <div class="bg-white rounded-xl border border-gray-100 p-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-700">Pesan Terbaru</h3>
            <a href="{{ route('admin.messages.index') }}" class="text-xs text-blue-600 hover:text-blue-800 font-medium">Lihat Semua</a>
        </div>
        @forelse($latestMessages as $msg)
            <div class="flex items-start justify-between py-2.5 border-b border-gray-50 last:border-0">
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-medium text-gray-800">{{ $msg->name }}</p>
                    <p class="text-xs text-gray-500 truncate">{{ $msg->subject }}</p>
                </div>
                @if(!$msg->is_read)
                    <span class="ml-3 w-2 h-2 rounded-full bg-blue-500 mt-1.5 flex-shrink-0"></span>
                @endif
            </div>
        @empty
            <p class="text-sm text-gray-400 py-4 text-center">Belum ada pesan.</p>
        @endforelse
    </div>
</div>
@endsection
