@props([
    'label' => '',
    'name',
    'placeholder' => '',
    'required' => false,
    'rows' => 4,
    'value' => '',
])

<div class="flex flex-col gap-1">
    @if($label)
        <label for="{{ $name }}" class="text-sm font-medium text-gray-700">
            {{ $label }}
            @if($required) <span class="text-red-500">*</span> @endif
        </label>
    @endif

    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }}
        {{ $attributes->merge(['class' => 'w-full rounded-lg border px-3 py-2 text-sm text-gray-900 shadow-sm transition focus:outline-none focus:ring-2 focus:ring-blue-500 resize-y ' . ($errors->has($name) ? 'border-red-400 bg-red-50' : 'border-gray-300 bg-white')]) }}
    >{{ old($name, $value) }}</textarea>

    @error($name)
        <p class="text-xs text-red-500">{{ $message }}</p>
    @enderror
</div>
