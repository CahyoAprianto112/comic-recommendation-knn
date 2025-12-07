@props(['href' => '#', 'active' => false])

@php
$classes = ($active ?? false)
    ? 'block pl-3 pr-4 py-2 border-l-4 border-primary text-base font-medium text-primary bg-indigo-50 focus:outline-none focus:text-primary focus:bg-indigo-100 focus:border-primary transition'
    : 'block pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:text-gray-800 focus:bg-gray-50 focus:border-gray-300 transition';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>