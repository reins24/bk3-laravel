@extends('admin.layout')
@section('page-title', 'Unggah Dokumen')

@section('content')
<div class="max-w-2xl">
    <x-card>
        <form method="POST" action="{{ route('admin.documents.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <x-form-input name="title" label="Judul Dokumen" :required="true" />
            <x-form-input name="category" label="Kategori" :required="true"
                placeholder="contoh: DIPA, Laporan Tahunan, Peraturan" />
            <x-form-input name="year" label="Tahun" type="number" :value="date('Y')" :required="true" />

            <div class="flex flex-col gap-1">
                <label class="text-sm font-medium text-gray-700">File Dokumen <span class="text-red-500">*</span>
                    <span class="text-gray-400 text-xs">(PDF/DOC/XLS, maks 10MB)</span>
                </label>
                <input type="file" name="file" accept=".pdf,.doc,.docx,.xls,.xlsx" required
                       class="text-sm text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                @error('file') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-1">
                <label class="text-sm font-medium text-gray-700">Status</label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-gray-300 text-blue-600">
                    <span class="text-sm text-gray-700">Tampilkan di halaman publik</span>
                </label>
            </div>

            <div class="flex gap-3 pt-2">
                <x-button type="submit">Unggah</x-button>
                <x-button href="{{ route('admin.documents.index') }}" variant="secondary">Batal</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
