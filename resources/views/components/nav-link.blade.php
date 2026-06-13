@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-5 py-2 rounded-xl text-sm font-bold text-slate-900 bg-white shadow-sm border border-slate-200 transition duration-150 ease-in-out'
            : 'inline-flex items-center px-5 py-2 rounded-xl text-sm font-bold text-slate-600 hover:text-blue-600 hover:bg-white transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
