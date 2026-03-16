@extends('admin.layout')
@section('page-title', 'Pesan Masuk')

@section('content')
<x-card :padding="false">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase w-4"></th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Pengirim</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Subjek</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($messages as $msg)
                <tr class="hover:bg-gray-50 {{ !$msg->is_read ? 'bg-blue-50/40' : '' }}">
                    <td class="px-4 py-3">
                        @if(!$msg->is_read)
                            <span class="w-2 h-2 rounded-full bg-blue-500 inline-block"></span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <p class="font-medium text-gray-800">{{ $msg->name }}</p>
                        <p class="text-xs text-gray-400">{{ $msg->email }}</p>
                    </td>
                    <td class="px-4 py-3 text-gray-600 max-w-xs truncate">{{ $msg->subject }}</td>
                    <td class="px-4 py-3 text-gray-400 text-xs">{{ $msg->created_at->format('d M Y H:i') }}</td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <x-button href="{{ route('admin.messages.show', $msg) }}" variant="secondary" size="sm">Baca</x-button>
                        <form method="POST" action="{{ route('admin.messages.destroy', $msg) }}" class="inline"
                              onsubmit="return confirm('Hapus pesan ini?')">
                            @csrf @method('DELETE')
                            <x-button type="submit" variant="danger" size="sm">Hapus</x-button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">Belum ada pesan masuk.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-4 py-3 border-t border-gray-100">{{ $messages->links() }}</div>
</x-card>
@endsection
