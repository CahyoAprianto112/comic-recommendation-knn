<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-6 sm:py-8">
        <div class="w-full mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8 sm:mb-10 px-4 sm:px-0">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Koleksi Saya</h1>
                        <p class="text-gray-600 mt-1 sm:mt-2 text-sm sm:text-base">
                            {{ $bookmarks->total() }} komik dalam koleksi Anda
                        </p>
                    </div>
                    @include('components.bookmark-pdf-button', ['bookmarks' => $bookmarks])
                </div>
            </div>

            @if ($bookmarks->count() > 0)
                <!-- Grid Komik -->
                <div
                    class="px-8 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4 sm:gap-5 md:gap-6">
                    @foreach ($bookmarks as $bookmark)
                        <div
                            class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-300 overflow-hidden flex flex-col h-full">
                            <div class="relative aspect-[3/4] overflow-hidden group">
                                <!-- Bookmark Image with Lazy Loading -->
                                <a href="{{ route('komik.show', $bookmark->slug) }}" class="block h-full">
                                    <img src="{{ $bookmark->img }}" alt="{{ $bookmark->title }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300 ease-out"
                                        loading="lazy">

                                    <!-- Hover Overlay -->
                                    <div
                                        class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center p-3">
                                        <span class="bg-white text-gray-900 px-3 py-1 rounded-full text-xs font-medium">
                                            Lihat Detail
                                        </span>
                                    </div>
                                </a>

                                <!-- Remove Bookmark Button -->
                                <button onclick="removeBookmark({{ $bookmark->id }})"
                                    class="absolute top-2 right-2 bg-white/90 hover:bg-red-500 text-gray-800 hover:text-white p-1.5 rounded-full shadow-md opacity-0 group-hover:opacity-100 transition-all duration-300"
                                    aria-label="Hapus dari koleksi" title="Hapus dari koleksi">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </button>

                                <!-- Added Time Badge -->
                                <div class="absolute bottom-2 left-2 bg-black/70 text-white text-xs px-2 py-1 rounded">
                                    {{ $bookmark->pivot->created_at->diffForHumans() }}
                                </div>
                            </div>

                            <!-- Card Content -->
                            <div class="p-3 flex-grow flex flex-col">
                                <h3 class="font-semibold text-gray-900 text-sm leading-tight mb-2 line-clamp-2">
                                    <a href="{{ route('komik.show', $bookmark->slug) }}"
                                        class="hover:text-indigo-600 transition-colors line-clamp-1">
                                        {{ $bookmark->title }}
                                    </a>
                                </h3>

                                <div class="mt-auto flex justify-between items-center text-xs text-gray-500">
                                    <span class="bg-gray-100 px-2 py-1 rounded">Ch.
                                        {{ $bookmark->chapter ?? 'N/A' }}</span>
                                    <span class="text-xs text-gray-400">{{ $bookmark->jenis ?? 'Manga' }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8 sm:mt-10">
                    {{ $bookmarks->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-12 sm:py-16">
                    <div class="mx-auto h-20 w-20 text-gray-400 mb-4">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                        </svg>
                    </div>
                    <h3 class="text-lg sm:text-xl font-medium text-gray-900 mb-2">Koleksi masih kosong</h3>
                    <p class="text-gray-500 max-w-md mx-auto mb-6 text-sm sm:text-base">
                        Anda belum menambahkan komik favorit ke koleksi. Mulai jelajahi dan tambahkan komik sekarang!
                    </p>
                    <a href="{{ route('home') }}"
                        class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-colors text-sm sm:text-base">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        Jelajahi Komik
                    </a>
                </div>
            @endif
        </div>
    </div>

    <script>
        function removeBookmark(komikId) {
            if (confirm('Apakah Anda yakin ingin menghapus komik ini dari koleksi?')) {
                fetch(`/bookmark/${komikId}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        },
                    })
                    .then(response => {
                        if (!response.ok) throw new Error('Network response was not ok');
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            showToast(data.message);
                            setTimeout(() => location.reload(), 1000);
                        } else {
                            throw new Error(data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showToast('Gagal menghapus: ' + error.message);
                    });
            }
        }

        function showToast(message) {
            const toast = document.createElement('div');
            toast.className =
                'fixed top-4 right-4 bg-gray-800 text-white px-4 py-2 rounded-lg shadow-lg z-50 animate-fade-in';
            toast.innerHTML = `
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    ${message}
                </div>
            `;
            document.body.appendChild(toast);

            setTimeout(() => {
                toast.classList.add('animate-fade-out');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }
    </script>

    <style>
        .animate-fade-in {
            animation: fadeIn 0.3s ease-out forwards;
        }

        .animate-fade-out {
            animation: fadeOut 0.3s ease-in forwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeOut {
            from {
                opacity: 1;
                transform: translateY(0);
            }

            to {
                opacity: 0;
                transform: translateY(10px);
            }
        }
    </style>
</x-app-layout>
