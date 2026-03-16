@extends('admin.layout')
@section('page-title', 'Detail Pesan')

@section('content')
<div class="max-w-2xl">
    <x-card>
        <div class="space-y-4">
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wide">Pengirim</p>
                    <p class="font-semibold text-gray-800 mt-0.5">{{ $message->name }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wide">Email</p>
                    <a href="mailto:{{ $message->email }}" class="text-blue-600 hover:underline mt-0.5 block">{{ $message->email }}</a>
                </div>
                @if($message->phone)
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wide">Telepon</p>
                    <p class="text-gray-700 mt-0.5">{{ $message->phone }}</p>
                </div>
                @endif
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wide">Diterima</p>
                    <p class="text-gray-700 mt-0.5">{{ $message->created_at->isoFormat('D MMMM Y, HH:mm') }}</p>
                </div>
            </div>

            <div class="border-t border-gray-100 pt-4">
                <p class="text-xs text-gray-400 uppercase tracking-wide mb-1">Subjek</p>
                <p class="font-semibold text-gray-800">{{ $message->subject }}</p>
            </div>

            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide mb-2">Pesan</p>
                <div class="bg-gray-50 rounded-lg p-4 text-sm text-gray-700 whitespace-pre-wrap leading-relaxed">{{ $message->message }}</div>
            </div>

            <div class="flex gap-3 pt-2">
                <x-button href="mailto:{{ $message->email }}" variant="primary">Balas via Email</x-button>
                <x-button href="{{ route('admin.messages.index') }}" variant="secondary">Kembali</x-button>
                <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" class="ml-auto"
                      onsubmit="return confirm('Hapus pesan ini?')">
                    @csrf @method('DELETE')
                    <x-button type="submit" variant="danger">Hapus</x-button>
                </form>
            </div>
        </div>
    </x-card>
</div>
@endsection
