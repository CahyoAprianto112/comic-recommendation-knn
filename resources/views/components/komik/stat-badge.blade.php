@props([
    'color' => 'gray',
    'value' => null,
    'icon' => null
])

@php
    $colors = [
        'yellow' => 'bg-yellow-500/90 text-white',
        'blue' => 'bg-blue-500/90 text-white',
        'purple' => 'bg-purple-500/90 text-white',
        'gray' => 'bg-gray-100 text-gray-800'
    ];
    
    $iconColors = [
        'yellow' => 'text-yellow-200',
        'blue' => 'text-blue-200',
        'purple' => 'text-purple-200'
    ];
@endphp

<div {{ $attributes->merge(['class' => "{$colors[$color]} text-xs sm:text-sm px-2 sm:px-3 py-0.5 sm:py-1 rounded-full flex items-center"]) }}>
    @if($icon === 'star')
        <svg xmlns="http://www.w3.org/2000/svg"
            class="h-3 w-3 sm:h-4 sm:w-4 mr-0.5 sm:mr-1 {{ $iconColors[$color] }}" 
            viewBox="0 0 20 20"
            fill="currentColor">
            <path
                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
        </svg>
    @endif
    {{ $slot }}
</div>