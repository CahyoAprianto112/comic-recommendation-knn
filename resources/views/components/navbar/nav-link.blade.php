@props(['active' => false])

<a {{ $attributes->class([
    'font-medium',
    'text-primary' => $active,
    'text-gray-600 hover:text-primary' => !$active
]) }}>
    {{ $slot }}
</a>