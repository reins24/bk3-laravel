@props([
    'padding' => true,
    'shadow' => true,
])

<div {{ $attributes->merge(['class' => 'bg-white rounded-xl ' . ($shadow ? 'shadow-sm border border-gray-100' : '') . ' ' . ($padding ? 'p-6' : '')]) }}>
    {{ $slot }}
</div>
