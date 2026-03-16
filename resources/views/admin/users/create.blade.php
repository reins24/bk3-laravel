@extends('admin.layout')
@section('page-title', 'Tambah User')

@section('content')
<div class="max-w-2xl">
    <x-card>
        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
            @csrf
            <x-form-input name="name" label="Nama Lengkap" :required="true" />
            <x-form-input name="email" label="Email" type="email" :required="true" />

            <div class="flex flex-col gap-1">
                <label class="text-sm font-medium text-gray-700">Role <span class="text-red-500">*</span></label>
                <select name="role" required
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @foreach(\App\Models\User::ROLES as $value => $label)
                        <option value="{{ $value }}" {{ old('role') === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @error('role') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <x-form-input name="password" label="Password" type="password" :required="true" />
            <x-form-input name="password_confirmation" label="Konfirmasi Password" type="password" :required="true" />

            <div class="flex gap-3 pt-2">
                <x-button type="submit">Simpan</x-button>
                <x-button href="{{ route('admin.users.index') }}" variant="secondary">Batal</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
