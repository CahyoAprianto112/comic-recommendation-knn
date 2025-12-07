@props(['title', 'description', 'cover', 'badge' => null, 'height' => 'h-64 md:h-96'])

<section class="mb-12 rounded-xl overflow-hidden shadow-xl relative {{ $height }} group">
    <!-- Enhanced gradient overlay -->
    <div class="absolute inset-0 bg-gradient-to-r from-black via-black/70 to-transparent z-10"></div>

    <!-- Image with zoom effect on hover -->
    <img src="{{ !empty($cover) ? $cover : 'https://storage.shngm.id/low/unsafe/filters:format(webp):quality(70)/thumbnail/image/27994c6a-415a-41cf-8569-de7e9b6ae7d9.jpg' }}"
        alt="{{ $title }}"
        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">

    <!-- Content area with improved layout -->
    <div class="absolute inset-0 flex items-end z-20">
        <div class="p-5 md:p-8 text-white max-w-2xl">
            @if ($badge)
                <div
                    class="inline-flex items-center bg-gradient-to-r from-yellow-500 to-amber-600 px-3 py-1 rounded-full mb-3 text-xs font-medium">
                    <i class="fas fa-fire-alt mr-1.5"></i>
                    <span>{{ $badge }}</span>
                </div>
            @endif

            <h2 class="text-2xl md:text-4xl font-bold mb-2 drop-shadow-lg">{{ $title }}</h2>

            <p class="text-sm md:text-base mb-4 line-clamp-2 text-gray-200 max-w-lg drop-shadow-md">
                {{ $description }}
            </p>

            <!-- Button with improved design and animation -->
            <button
                class="flex items-center bg-primary hover:bg-secondary text-white px-5 py-2.5 rounded-lg font-medium transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg group">
                <a class="" href="#trending-section">Lihat Selengkapnya</a>
                <i class="fas fa-arrow-right ml-2 transition-transform duration-300 group-hover:translate-x-1"></i>
            </button>
        </div>
    </div>

    <!-- Decorative elements -->
    <div
        class="absolute top-0 right-0 h-16 w-16 md:h-24 md:w-24 bg-gradient-to-bl from-primary/30 to-transparent z-10 rounded-bl-3xl">
    </div>
</section>
