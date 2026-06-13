@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full rounded-xl px-4 py-3 text-base font-bold text-slate-900 bg-slate-100 border border-slate-200 transition duration-150 ease-in-out'
            : 'block w-full rounded-xl px-4 py-3 text-base font-bold text-slate-600 hover:text-blue-600 hover:bg-slate-50 border border-transparent transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
