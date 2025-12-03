@props(['active'])

@php
$classes = $active
            ? 'flex items-center px-4 py-1 w-full bg-white shadow-sm rounded-xl text-stone-800 font-medium transition'
            : 'flex items-center px-4 py-1 w-full text-gray-600 hover:bg-gray-100 rounded-xl transition';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
