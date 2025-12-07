@props(['komik', 'backUrl' => '/'])

<div
    class="relative rounded-xl sm:rounded-2xl overflow-hidden mb-6 sm:mb-8 shadow-xl bg-gradient-to-r from-purple-500 to-purple-600">
    <div class="h-48 sm:h-56 md:h-72">
        <img src="{{ $komik->img }}" alt="{{ $komik->title }}" class="w-full h-full object-cover opacity-40">
        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/60 to-transparent"></div>
    </div>

    <!-- Back Button -->
    <div class="absolute top-3 sm:top-4 left-3 sm:left-4 z-10">
        <a href="{{ $backUrl }}"
            class="bg-white/90 hover:bg-white text-gray-700 px-3 sm:px-4 py-1.5 sm:py-2 rounded-full transition flex items-center text-xs sm:text-sm shadow-md group">
            <svg xmlns="http://www.w3.org/2000/svg"
                class="h-3 w-3 sm:h-4 sm:w-4 mr-1 group-hover:-translate-x-0.5 transition-transform" fill="none"
                viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali
        </a>
    </div>

    <!-- Content -->
    <div class="absolute bottom-0 left-0 right-0 p-3 sm:p-4 md:p-6 text-white z-10">
        <h1 class="text-xl sm:text-2xl md:text-4xl font-bold text-white drop-shadow-md line-clamp-2">
            {{ $komik->title }}</h1>
        <p class="text-gray-200 mt-1 text-sm sm:text-base md:text-lg line-clamp-1">
            {{ implode(', ', $komik->author) }}</p>

        <!-- Badges -->
        <div class="flex mt-2 sm:mt-4 flex-wrap gap-1.5 sm:gap-2">
            <x-komik.stat-badge color="yellow" :value="$komik->rating" icon="star">
                {{ $komik->rating }}
            </x-komik.stat-badge>

            <x-komik.stat-badge color="blue">
                {{ $komik->jenis }}
            </x-komik.stat-badge>

            @foreach ($komik->genre as $genre)
                <x-komik.stat-badge color="purple">
                    {{ $genre }}
                </x-komik.stat-badge>
            @endforeach
        </div>
    </div>
</div>
