<x-app-layout hideNavbar="true">
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detail Komik') }}
            </h2>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Poster Banner -->
        <x-komik.poster :komik="$komik" />

        <x-pdf-button :komik="$komik" />

        <!-- Main Content Section -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
            <!-- Comic Cover -->
            <div class="md:col-span-4 lg:col-span-3">
                <x-komik.cover-card :komik="$komik" />
            </div>

            <!-- Comic Info -->
            <div class="md:col-span-8 lg:col-span-9 space-y-6">
                <!-- Sinopsis -->
                <x-komik.info-section title="Sinopsis" gradient="from-blue-500 to-blue-600">
                    <p class="text-gray-700 leading-relaxed">{{ $komik->sinopsis }}</p>
                </x-komik.info-section>

                <!-- Tags & Details -->
                <x-komik.info-section title="Detail Komik" gradient="from-blue-500 to-blue-600">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <div class="space-y-6">
                            <div>
                                <h4 class="text-sm font-medium text-gray-500  tracking-wider mb-3">Genre</h4>
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($komik->genre as $genre)
                                        <x-komik.stat-badge>
                                            {{ $genre }}
                                        </x-komik.stat-badge>
                                    @endforeach
                                </div>
                            </div>

                            <div>
                                <h4 class="text-sm font-medium text-gray-500  tracking-wider mb-3">Author</h4>
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($komik->author as $author)
                                        <x-komik.stat-badge color="blue">
                                            {{ $author }}
                                        </x-komik.stat-badge>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <div>
                                <h4 class="text-sm font-medium text-gray-500  tracking-wider mb-3">Artist</h4>
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($komik->artist as $artist)
                                        <x-komik.stat-badge color="blue">
                                            {{ $artist }}
                                        </x-komik.stat-badge>
                                    @endforeach
                                </div>
                            </div>

                            <div>
                                <h4 class="text-sm font-medium text-gray-500  tracking-wider mb-3">Tipe</h4>
                                <div class="flex flex-wrap gap-2">
                                    <x-komik.stat-badge color="blue">
                                        {{ $komik->jenis }}
                                    </x-komik.stat-badge>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Desktop Info -->
                    <div class="hidden md:block mt-8 pt-6 border-t border-gray-100">
                        <h3 class="font-semibold text-lg text-gray-800 mb-4">Informasi Publikasi</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                            <div class="bg-gray-50 p-4 rounded-xl">
                                <span class="text-gray-500 text-sm block mb-1">Status</span>
                                <span class="font-medium text-green-600 flex items-center">
                                    <span class="h-2 w-2 rounded-full bg-green-500 mr-2"></span>
                                    Ongoing
                                </span>
                            </div>

                            <div class="bg-gray-50 p-4 rounded-xl">
                                <span class="text-gray-500 text-sm block mb-1">Terakhir Update</span>
                                <span class="font-medium">{{ now()->subDays(rand(1, 7))->format('d M Y') }}</span>
                            </div>

                            <div class="bg-gray-50 p-4 rounded-xl">
                                <span class="text-gray-500 text-sm block mb-1">Pembaca</span>
                                <span class="font-medium flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-gray-400"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    {{ $komik->pengunjung }}
                                </span>
                            </div>

                            <div class="bg-gray-50 p-4 rounded-xl">
                                <span class="text-gray-500 text-sm block mb-1">Chapter</span>
                                <span class="font-medium flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-gray-400"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                    </svg>
                                    {{ $komik->chapter }}
                                </span>
                            </div>
                        </div>
                    </div>
                </x-komik.info-section>
            </div>
        </div>

        <!-- Recommendation Section -->
        <x-komik.recommendations-grid :komik="$komik" :recommendations="$recommendations" :debug="$debug ?? null" />
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Show skeleton first
            document.getElementById('recommendations-skeleton').classList.remove('hidden');
            document.getElementById('recommendations-content').classList.add('hidden');

            // Simulate loading delay (replace with actual API call in production)
            setTimeout(function() {
                // Hide skeleton and show content after data is loaded
                document.getElementById('recommendations-skeleton').classList.add('hidden');
                document.getElementById('recommendations-content').classList.remove('hidden');
            }, 2000); // 2 second delay for demo, adjust as needed
        });

        // JavaScript untuk load more recommendations
        async function loadMoreRecommendations() {
            try {
                // Show loading state
                document.getElementById('load-more-btn').innerHTML = 'Memuat...';

                const response = await fetch(`/api/komik/{{ $komik->slug }}/recommendations?limit=10`);
                const data = await response.json();

                if (data.status === 'success') {
                    // Update recommendations section with more data
                    console.log('Loaded more recommendations:', data.data.recommendations);
                    document.getElementById('load-more-btn').innerHTML = `
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        Muat Rekomendasi Lainnya
                    `;
                }
            } catch (error) {
                console.error('Error loading recommendations:', error);
                // Restore button text with error state
                document.getElementById('load-more-btn').innerHTML = 'Coba Lagi';
            }
        }
    </script>
</x-app-layout>
