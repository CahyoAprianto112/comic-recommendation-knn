@props([
    'title',
    'gradient' => 'from-indigo-500 to-purple-600',
    'borderColor' => 'border-gray-100'
])

<div class="bg-white rounded-2xl shadow-lg p-6 relative overflow-hidden">
    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r {{ $gradient }}"></div>
    <h3 class="font-semibold text-xl text-gray-800 mb-4 pb-2 border-b {{ $borderColor }}">{{ $title }}</h3>
    {{ $slot }}
</div>