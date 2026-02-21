@props(['disabled' => false])

<div class="relative">
    @isset($icon)
        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
            {{ $icon }}
        </div>
    @endisset

    <input @disabled($disabled) {{ $attributes->merge(['class' => trim('border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm ' . (isset($icon) ? 'pl-10' : ''))]) }}>
</div>
