@props([
    'komik',
    'recommendations',
    'title' => 'Rekomendasi Komik Serupa',
    'subtitle' => '(Berdasarkan Algoritma KNN)',
    'showSkeleton' => false,
    'debug' => null
])

<div class="mt-12">
    <h3 class="font-semibold text-2xl text-gray-800 mb-6 flex items-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2 text-blue-500" fill="none"
            viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
        </svg>
        {{ $title }}
        <span class="text-sm font-normal text-gray-500 ml-2">{{ $subtitle }}</span>
    </h3>

    <!-- Loading Skeleton (shown by default) -->
    <div id="recommendations-skeleton" class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 lg:gap-6">
        @for ($i = 0; $i < 5; $i++)
            <div class="bg-white rounded-2xl shadow-md overflow-hidden h-full flex flex-col">
                <!-- Image placeholder -->
                <div class="relative h-48 sm:h-52 md:h-56 overflow-hidden flex-shrink-0 bg-gray-200 animate-pulse"></div>
                
                <!-- Content placeholder -->
                <div class="p-3 sm:p-4 flex-1 flex flex-col">
                    <!-- Title placeholder -->
                    <div class="h-5 bg-gray-200 rounded-full animate-pulse mb-2 w-3/4"></div>
                    <div class="h-5 bg-gray-200 rounded-full animate-pulse mb-2 w-1/2"></div>
                    
                    <!-- Author placeholder -->
                    <div class="h-4 bg-gray-200 rounded-full animate-pulse mb-3 w-2/3"></div>
                    
                    <!-- Bottom section -->
                    <div class="mt-auto space-y-2">
                        <!-- Similarity placeholder -->
                        <div class="h-3 bg-gray-200 rounded-full animate-pulse w-1/2"></div>
                        
                        <!-- Button placeholder -->
                        <div class="pt-2 border-t border-gray-100">
                            <div class="h-3 bg-gray-200 rounded-full animate-pulse w-3/4 mx-auto"></div>
                        </div>
                    </div>
                </div>
            </div>
        @endfor
    </div>

    <!-- Actual Recommendations (hidden by default) -->
    <div id="recommendations-content" class="hidden">
        @if ($recommendations->count() > 0)
            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 lg:gap-6">
                @foreach ($recommendations as $recommendation)
                    <a href="{{ route('komik.show', $recommendation->slug) }}" class="group block h-full">
                        <div class="bg-white rounded-2xl shadow-md overflow-hidden transition-all duration-300 group-hover:shadow-xl transform group-hover:-translate-y-1 h-full flex flex-col">
                            <!-- Image Container - Fixed Height -->
                            <div class="relative h-48 sm:h-52 md:h-56 overflow-hidden flex-shrink-0">
                                <img src="{{ $recommendation->img }}" alt="{{ $recommendation->title }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                    onerror="this.src='https://via.placeholder.com/300x400/6366f1/white?text=No+Image'"
                                    loading="lazy">

                                <!-- Hover overlay -->
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                </div>

                                <!-- Rating badge - Always visible -->
                                <div
                                    class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm px-2 py-1 rounded-lg shadow-sm">
                                    <div class="flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-yellow-400"
                                            viewBox="0 0 20 20" fill="currentColor">
                                            <path
                                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                        <span
                                            class="text-xs font-medium ml-1 text-gray-700">{{ $recommendation->rating ?? 'N/A' }}</span>
                                    </div>
                                </div>

                                <!-- Quick info on hover -->
                                <div
                                    class="absolute bottom-0 left-0 right-0 p-3 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                                    <div class="bg-white/95 backdrop-blur-sm rounded-lg p-2 shadow-lg">
                                        <div class="flex items-center justify-between text-xs">
                                            <span
                                                class="text-gray-600 font-medium">{{ $recommendation->chapter ?? '0' }}
                                                Chapter</span>
                                            <span
                                                class="bg-blue-100 text-blue-700 px-2 py-1 rounded-full font-medium">{{ $recommendation->jenis ?? 'Unknown' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Content Container - Flexible Height -->
                            <div class="p-3 sm:p-4 flex-1 flex flex-col">
                                <!-- Title -->
                                <h4 class="font-semibold text-gray-800 group-hover:text-blue-600 transition-colors duration-200 text-sm sm:text-base leading-tight mb-2 line-clamp-2 flex-shrink-0"
                                    title="{{ $recommendation->title }}">
                                    {{ $recommendation->title }}
                                </h4>

                                <!-- Author -->
                                <p class="text-xs sm:text-sm text-gray-500 mb-3 line-clamp-1 flex-shrink-0">
                                    {{ is_array($recommendation->author) ? implode(', ', $recommendation->author) : $recommendation->author }}
                                </p>

                                <!-- Bottom section - Push to bottom -->
                                <div class="mt-auto space-y-2">
                                    <!-- Genre similarity indicator -->
                                    @if (is_array($recommendation->genre) && is_array($komik->genre))
                                        @php
                                            $commonGenres = array_intersect($recommendation->genre, $komik->genre);
                                            $similarityPercentage =
                                                count($commonGenres) > 0
                                                    ? round(
                                                        (count($commonGenres) /
                                                            count(
                                                                array_unique(
                                                                    array_merge(
                                                                        $recommendation->genre,
                                                                        $komik->genre,
                                                                    ),
                                                                ),
                                                            )) *
                                                        100,
                                                    )
                                                    : 0;
                                        @endphp
                                        @if ($similarityPercentage > 0)
                                            <div class="flex items-center justify-between">
                                                <div
                                                    class="flex items-center text-xs text-green-600 bg-green-50 px-2 py-1 rounded-full">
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

                                    <!-- Action button -->
                                    <div class="pt-2 border-t border-gray-100">
                                        <div
                                            class="flex items-center justify-center text-xs text-blue-600 group-hover:text-blue-700 font-medium">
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
                @endforeach
            </div>

            <!-- Load More Button -->
            <div class="text-center mt-8">
                <button id="load-more-btn" onclick="loadMoreRecommendations()"
                    class="inline-flex items-center bg-blue-50 hover:bg-blue-100 text-blue-700 font-medium px-6 py-3 rounded-xl transition-all duration-200 hover:shadow-md transform hover:-translate-y-0.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    Muat Rekomendasi Lainnya
                </button>
            </div>

            <!-- Debug information -->
            @if ($debug)
                <div class="mt-8 bg-gray-50 rounded-xl p-6 border border-gray-200">
                    <h4 class="font-semibold text-gray-800 mb-4 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-gray-600" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Debug Information (KNN Stats)
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                        @foreach ($debug as $stat)
                            <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm">
                                <h5 class="font-medium text-gray-800 mb-3 text-sm">{{ $stat['title'] }}</h5>
                                <div class="space-y-2 text-xs text-gray-600">
                                    <div class="flex justify-between">
                                        <span>Distance:</span>
                                        <span class="font-medium">{{ round($stat['distance'], 4) }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>Genre Similarity:</span>
                                        <span class="font-medium text-green-600">{{ round($stat['genre_similarity'] * 100, 1) }}%</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>Author Similarity:</span>
                                        <span class="font-medium text-blue-600">{{ round($stat['author_similarity'] * 100, 1) }}%</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>Rating Diff:</span>
                                        <span class="font-medium">{{ round($stat['rating_diff'], 1) }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>Same Type:</span>
                                        <span class="font-medium {{ $stat['same_jenis'] ? 'text-green-600' : 'text-red-600' }}">
                                            {{ $stat['same_jenis'] ? 'Yes' : 'No' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @else
            <!-- Empty State -->
            <div class="text-center py-16 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200">
                <div class="max-w-sm mx-auto">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-gray-400 mb-4"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M9.172 16.172a4 4 0 015.656 0M9 12h6m-6-4h6m2 5.291A7.962 7.962 0 0112 15c-2.34 0-4.464-.881-6.08-2.33M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Belum Ada Rekomendasi</h3>
                    <p class="text-gray-500 mb-4">Sistem belum dapat menemukan komik serupa untuk saat ini.</p>
                    <button
                        class="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium text-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        Coba Lagi
                    </button>
                </div>
            </div>
        @endif
    </div>
</div>