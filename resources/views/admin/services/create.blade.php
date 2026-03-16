@extends('admin.layout')
@section('page-title', 'Tambah Layanan')

@section('content')
<div class="max-w-2xl">
    <x-card>
        <form method="POST" action="{{ route('admin.services.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <x-form-input name="title" label="Judul Layanan" :required="true" />
            <x-form-textarea name="description" label="Deskripsi" :required="true" rows="4" />
            <x-form-input name="icon" label="Nama Ikon" value="shield-check" :required="true"
                placeholder="contoh: shield-check, hard-hat" />

            <div class="flex flex-col gap-1">
                <label class="text-sm font-medium text-gray-700">Gambar <span class="text-gray-400 text-xs">(opsional, maks 2MB)</span></label>
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                       class="text-sm text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                @error('image') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <x-form-input name="order" label="Urutan Tampil" type="number" value="0" />
                <div class="flex flex-col gap-1">
                    <label class="text-sm font-medium text-gray-700">Status</label>
                    <label class="flex items-center gap-2 mt-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded border-gray-300 text-blue-600">
                        <span class="text-sm text-gray-700">Aktif</span>
                    </label>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <x-button type="submit">Simpan</x-button>
                <x-button href="{{ route('admin.services.index') }}" variant="secondary">Batal</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
