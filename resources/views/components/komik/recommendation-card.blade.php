@props(['komik', 'currentKomik'])

<a href="{{ route('komik.show', $komik->slug) }}" class="group block h-full">
    <div class="bg-white rounded-2xl shadow-md overflow-hidden transition-all duration-300 group-hover:shadow-xl transform group-hover:-translate-y-1 h-full flex flex-col">
        <!-- Image Container -->
        <div class="relative h-48 sm:h-52 md:h-56 overflow-hidden flex-shrink-0">
            <img src="{{ $komik->img }}" alt="{{ $komik->title }}"
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                onerror="this.src='https://via.placeholder.com/300x400/6366f1/white?text=No+Image'"
                loading="lazy">

            <!-- Hover overlay -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            </div>

            <!-- Rating badge -->
            <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm px-2 py-1 rounded-lg shadow-sm">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-yellow-400"
                        viewBox="0 0 20 20" fill="currentColor">
                        <path
                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                    <span class="text-xs font-medium ml-1 text-gray-700">{{ $komik->rating ?? 'N/A' }}</span>
                </div>
            </div>

            <!-- Quick info on hover -->
            <div class="absolute bottom-0 left-0 right-0 p-3 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                <div class="bg-white/95 backdrop-blur-sm rounded-lg p-2 shadow-lg">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-gray-600 font-medium">{{ $komik->chapter ?? '0' }} Chapter</span>
                        <span class="bg-indigo-100 text-indigo-700 px-2 py-1 rounded-full font-medium">{{ $komik->jenis ?? 'Unknown' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="p-3 sm:p-4 flex-1 flex flex-col">
            <h4 class="font-semibold text-gray-800 group-hover:text-indigo-600 transition-colors duration-200 text-sm sm:text-base leading-tight mb-2 line-clamp-2 flex-shrink-0"
                title="{{ $komik->title }}">
                {{ $komik->title }}
            </h4>

            <p class="text-xs sm:text-sm text-gray-500 mb-3 line-clamp-1 flex-shrink-0">
                {{ is_array($komik->author) ? implode(', ', $komik->author) : $komik->author }}
            </p>

            <div class="mt-auto space-y-2">
                @if (is_array($komik->genre) && is_array($currentKomik->genre))
                    @php
                        $commonGenres = array_intersect($komik->genre, $currentKomik->genre);
                        $similarityPercentage = count($commonGenres) > 0 ? 
                            round((count($commonGenres) / count(array_unique(array_merge($komik->genre, $currentKomik->genre))) * 100)) : 0;
                    @endphp
                    @if ($similarityPercentage > 0)
                        <div class="flex items-center justify-between">
                            <div class="flex items-center text-xs text-green-600 bg-green-50 px-2 py-1 rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                                {{ $similarityPercentage }}% serupa
                            </div>
                        </div>
                    @endif
                @endif

                <div class="pt-2 border-t border-gray-100">
                    <div class="flex items-center justify-center text-xs text-indigo-600 group-hover:text-indigo-700 font-medium">
                        <span>Lihat Detail</span>
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-3 w-3 ml-1 transition-transform group-hover:translate-x-1"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>
</a>