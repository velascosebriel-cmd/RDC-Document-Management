@props(['href', 'active' => false])

@php
    $classes = $active
        ? 'block px-3 py-2 rounded bg-blue-600 text-white font-semibold'
        : 'block px-3 py-2 rounded hover:bg-gray-700';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>