@props([
    'type' => 'success',
    'dismissible' => false,
])

@php
$styles = [
    'success' => 'bg-green-50 border-green-400 text-green-800',
    'error'   => 'bg-red-50 border-red-400 text-red-800',
    'warning' => 'bg-yellow-50 border-yellow-400 text-yellow-800',
    'info'    => 'bg-blue-50 border-blue-400 text-blue-800',
];

$icons = [
    'success' => '✓',
    'error'   => '✕',
    'warning' => '⚠',
    'info'    => 'ℹ',
];

$style = $styles[$type] ?? $styles['info'];
$icon  = $icons[$type] ?? $icons['info'];
@endphp

<div {{ $attributes->merge(['class' => "flex items-start gap-3 rounded-lg border px-4 py-3 text-sm $style"]) }}
     @if($dismissible) x-data x-show="true" @endif>
    <span class="font-bold mt-0.5">{{ $icon }}</span>
    <div class="flex-1">{{ $slot }}</div>
    @if($dismissible)
        <button @click="$el.closest('[x-data]').remove()" class="ml-auto font-bold opacity-60 hover:opacity-100">&times;</button>
    @endif
</div>
