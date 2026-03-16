@extends('admin.layout')
@section('page-title', 'Edit Dokumen')

@section('content')
<div class="max-w-2xl">
    <x-card>
        <form method="POST" action="{{ route('admin.documents.update', $document) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf @method('PUT')
            <x-form-input name="title" label="Judul Dokumen" :value="$document->title" :required="true" />
            <x-form-input name="category" label="Kategori" :value="$document->category" :required="true" />
            <x-form-input name="year" label="Tahun" type="number" :value="$document->year" :required="true" />

            <div class="flex flex-col gap-1">
                <label class="text-sm font-medium text-gray-700">File Baru <span class="text-gray-400 text-xs">(kosongkan jika tidak diganti)</span></label>
                <p class="text-xs text-gray-500">File saat ini: <span class="font-mono text-blue-600">{{ $document->file_type }}</span> — {{ $document->file_size_formatted }}</p>
                <input type="file" name="file" accept=".pdf,.doc,.docx,.xls,.xlsx"
                       class="text-sm text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                @error('file') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-1">
                <label class="text-sm font-medium text-gray-700">Status</label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ $document->is_active ? 'checked' : '' }}
                           class="rounded border-gray-300 text-blue-600">
                    <span class="text-sm text-gray-700">Tampilkan di halaman publik</span>
                </label>
            </div>

            <div class="flex gap-3 pt-2">
                <x-button type="submit">Perbarui</x-button>
                <x-button href="{{ route('admin.documents.index') }}" variant="secondary">Batal</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
