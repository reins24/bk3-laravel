@extends('admin.layout')
@section('page-title', 'Edit Layanan')

@section('content')
<div class="max-w-2xl">
    <x-card>
        <form method="POST" action="{{ route('admin.services.update', $service) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf @method('PUT')
            <x-form-input name="title" label="Judul Layanan" :value="$service->title" :required="true" />
            <x-form-textarea name="description" label="Deskripsi" :value="$service->description" :required="true" rows="4" />
            <x-form-input name="icon" label="Nama Ikon" :value="$service->icon" :required="true" />

            <div class="flex flex-col gap-1">
                <label class="text-sm font-medium text-gray-700">Gambar Baru <span class="text-gray-400 text-xs">(kosongkan jika tidak diganti)</span></label>
                @if($service->image)
                    <img src="{{ Storage::url($service->image) }}" alt="" class="h-20 w-auto rounded mb-1 object-cover">
                @endif
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                       class="text-sm text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                @error('image') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <x-form-input name="order" label="Urutan Tampil" type="number" :value="$service->order" />
                <div class="flex flex-col gap-1">
                    <label class="text-sm font-medium text-gray-700">Status</label>
                    <label class="flex items-center gap-2 mt-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ $service->is_active ? 'checked' : '' }}
                               class="rounded border-gray-300 text-blue-600">
                        <span class="text-sm text-gray-700">Aktif</span>
                    </label>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <x-button type="submit">Perbarui</x-button>
                <x-button href="{{ route('admin.services.index') }}" variant="secondary">Batal</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
