@props(['type' => 'info'])

@php
$classes = match($type) {
    'success' => 'bg-green-100 border-green-400 text-green-700',
    'error' => 'bg-red-100 border-red-400 text-red-700',
    default => 'bg-blue-100 border-blue-400 text-blue-700',
};
@endphp

<div {{ $attributes->class(['border rounded px-4 py-3']) }} role="alert">
    <span class="block sm:inline">{{ $slot }}</span>
</div>
