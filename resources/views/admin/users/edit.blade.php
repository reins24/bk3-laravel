@extends('admin.layout')
@section('page-title', 'Edit User')

@section('content')
<div class="max-w-2xl">
    <x-card>
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-4">
            @csrf @method('PUT')
            <x-form-input name="name" label="Nama Lengkap" :value="$user->name" :required="true" />
            <x-form-input name="email" label="Email" type="email" :value="$user->email" :required="true" />

            <div class="flex flex-col gap-1">
                <label class="text-sm font-medium text-gray-700">Role <span class="text-red-500">*</span></label>
                <select name="role" required
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @foreach(\App\Models\User::ROLES as $value => $label)
                        <option value="{{ $value }}" {{ old('role', $user->role) === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @error('role') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <x-form-input name="password" label="Password Baru" type="password"
                placeholder="Kosongkan jika tidak ingin mengubah password" />
            <x-form-input name="password_confirmation" label="Konfirmasi Password Baru" type="password" />

            <div class="flex gap-3 pt-2">
                <x-button type="submit">Perbarui</x-button>
                <x-button href="{{ route('admin.users.index') }}" variant="secondary">Batal</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
