@props(['komik', 'sticky' => true])

@php
    $isBookmarked = Auth::check() ? Auth::user()->hasBookmarked($komik->id) : false;
@endphp

<div class="bg-white rounded-2xl overflow-hidden shadow-lg {{ $sticky ? 'sticky top-8' : '' }}">
    <div class="relative">
        <img src="{{ $komik->img }}" alt="{{ $komik->title }}" class="w-full h-96 object-cover">
        <div
            class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent opacity-0 hover:opacity-100 transition-opacity">
        </div>
    </div>

    <div class="p-6 space-y-4">
        @auth
            <button onclick="toggleBookmark({{ $komik->id }})" id="bookmark-btn-{{ $komik->id }}"
                class="w-full py-3 px-4 rounded-xl font-medium transition duration-200 flex items-center justify-center shadow-md hover:shadow-lg transform hover:-translate-y-0.5 cursor-pointer {{ $isBookmarked ? 'bg-red-600 hover:bg-red-700 text-white' : 'bg-indigo-600 hover:bg-indigo-700 text-white cursor-pointer' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2"
                    fill="{{ $isBookmarked ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                </svg>
                <span id="bookmark-text-{{ $komik->id }}">
                    {{ $isBookmarked ? 'Hapus dari Koleksi' : 'Tambah ke Koleksi' }}
                </span>
            </button>
        @else
            <a href="{{ route('login') }}"
                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 px-4 rounded-xl font-medium transition duration-200 flex items-center justify-center shadow-md hover:shadow-lg transform hover:-translate-y-0.5 cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                </svg>
                Bookmark
            </a>
            <p class="text-center text-sm text-red-500 font-medium">Silahkan login terlebih dahulu</p>
        @endauth
    </div>

    <!-- Mobile Info -->
    <div class="md:hidden border-t border-gray-100 p-6">
        <h3 class="font-semibold text-gray-800 pb-2 border-b">Informasi</h3>
        <div class="mt-3 space-y-3">
            <div class="flex justify-between">
                <span class="text-gray-600">Status</span>
                <span class="font-medium text-green-600">Ongoing</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Terakhir Update</span>
                <span class="font-medium">{{ now()->subDays(rand(1, 7))->format('d M Y') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Pembaca</span>
                <span class="font-medium">{{ $komik->pengunjung }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Chapter</span>
                <span class="font-medium">{{ $komik->chapter }}</span>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleBookmark(komikId) {
        const btn = document.getElementById(`bookmark-btn-${komikId}`);
        const text = document.getElementById(`bookmark-text-${komikId}`);
        const svg = btn.querySelector('svg');

        // Disable button sementara
        btn.disabled = true;
        btn.classList.add('opacity-50');

        fetch(`/bookmark/${komikId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (data.is_bookmarked) {
                        // Sudah di-bookmark
                        btn.classList.remove('bg-indigo-600', 'hover:bg-indigo-700');
                        btn.classList.add('bg-red-600', 'hover:bg-red-700');
                        svg.setAttribute('fill', 'currentColor');
                        text.textContent = 'Hapus dari Koleksi';
                    } else {
                        // Belum di-bookmark
                        btn.classList.remove('bg-red-600', 'hover:bg-red-700');
                        btn.classList.add('bg-indigo-600', 'hover:bg-indigo-700');
                        svg.setAttribute('fill', 'none');
                        text.textContent = 'Tambah ke Koleksi';
                    }

                    // Show toast notification
                    showToast(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Terjadi kesalahan. Silakan coba lagi.');
            })
            .finally(() => {
                // Enable button kembali
                btn.disabled = false;
                btn.classList.remove('opacity-50');
            });
    }

    function showToast(message) {
        // Simple toast notification
        const toast = document.createElement('div');
        toast.className =
            'fixed top-4 right-4 bg-gray-800 text-white px-4 py-2 rounded-lg shadow-lg z-50 transition-all duration-300';
        toast.textContent = message;
        document.body.appendChild(toast);

        setTimeout(() => {
            toast.classList.add('opacity-0');
            setTimeout(() => {
                document.body.removeChild(toast);
            }, 300);
        }, 3000);
    }
</script>
