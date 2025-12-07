@props(['active' => 'home'])

@unless (request()->routeIs('komik.show', 'login', 'register', 'pdf.download', 'pdf.preview'))
    <header class="bg-white shadow-lg sticky top-0 z-50" x-data="searchModal()">
        <div class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <!-- Logo -->
                <x-logo>
                    <i class="fas fa-book-open text-2xl text-primary"></i>
                    <h1 class="text-2xl font-bold text-gray-800">RecKomik</h1>
                </x-logo>

                <!-- Search Input Desktop -->
                <div class="hidden lg:block flex-1 mx-4 max-w-xl" x-data="searchBox()">
                    <div class="relative w-full">
                        <form @submit.prevent="handleSearch">
                            <input type="text" placeholder="Cari Komik..." x-model="query"
                                @input.debounce.300ms="searchComics" @focus="showResults = true"
                                @blur="setTimeout(() => showResults = false, 200)" @keydown.escape="hideResults()"
                                class="w-full pl-4 pr-10 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">

                            <button type="submit"
                                class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-primary">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>

                        <!-- Search Results Dropdown -->
                        <div x-show="showResults && query.length > 0" x-cloak style="display: none;"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 transform scale-95"
                            x-transition:enter-end="opacity-100 transform scale-100"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 transform scale-100"
                            x-transition:leave-end="opacity-0 transform scale-95"
                            class="absolute top-full left-0 right-0 bg-white shadow-lg rounded-lg mt-1 border border-gray-200 max-h-96 overflow-y-auto z-50">

                            <!-- Loading State -->
                            <div x-show="loading" class="p-4 text-center">
                                <i class="fas fa-spinner fa-spin text-primary"></i>
                                <span class="ml-2 text-gray-600">Mencari...</span>
                            </div>

                            <!-- Search Results -->
                            <template x-if="!loading && results.length > 0">
                                <div class="py-2">
                                    <template x-for="komik in results" :key="komik.id">
                                        <a :href="komik.url"
                                            class="flex items-center p-3 hover:bg-gray-50 transition-colors duration-150">
                                            <img :src="komik.gambar" :alt="komik.judul"
                                                class="w-12 h-16 object-cover rounded shadow-sm flex-shrink-0">
                                            <div class="ml-3 flex-1 min-w-0">
                                                <h4 class="font-medium text-gray-900 truncate" x-text="komik.judul"></h4>
                                                <p class="text-sm text-gray-500 truncate" x-text="komik.pengarang"></p>
                                                <div class="flex items-center mt-1">
                                                    <span class="text-xs bg-primary/10 text-primary px-2 py-1 rounded-full"
                                                        x-text="komik.genre"></span>
                                                    <div class="ml-2 flex items-center">
                                                        <i class="fas fa-crown text-yellow-400 text-xs"></i>
                                                        <span class="ml-1 text-xs text-gray-600"
                                                            x-text="komik.peringkat"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </template>
                                </div>
                            </template>

                            <!-- No Results -->
                            <div x-show="!loading && query.length > 0 && results.length === 0"
                                class="p-4 text-center text-gray-500">
                                <i class="fas fa-search text-2xl mb-2"></i>
                                <p>Tidak ada komik yang ditemukan</p>
                                <p class="text-sm">Coba gunakan kata kunci yang berbeda</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side Group -->
                <div class="flex items-center space-x-4">
                    <!-- Navigation Desktop/Tablet -->
                    <nav class="hidden md:flex items-center space-x-4 lg:space-x-6">
                        <x-navbar.nav-link :href="route('home')" :active="$active === 'home'">Beranda</x-navbar.nav-link>
                        <x-navbar.nav-link :href="route('tentang-kami')" :active="$active === 'tentang-kami'">Tentang
                            Kami</x-navbar.nav-link>
                        <x-navbar.nav-link :href="route('daftar.komik')" :active="$active === 'daftarkomik'">Daftar
                            Komik</x-navbar.nav-link>
                    </nav>

                    <!-- Search Icon Tablet -->
                    <button @click="openModal" class="hidden md:block lg:hidden text-gray-600 focus:outline-none">
                        <i class="fas fa-search text-xl"></i>
                    </button>

                    <!-- Auth -->
                    @auth
                        <!-- Dropdown User -->
                        <x-dropdown-user />
                    @else
                        <!-- Tombol Masuk -->
                        <button
                            class="hidden md:block bg-primary text-white px-4 py-2 rounded-md hover:bg-secondary transition">
                            <a href="{{ route('login') }}">Masuk</a>
                        </button>
                    @endauth

                    <!-- Mobile Group -->
                    <div class="flex items-center space-x-4 md:hidden">
                        <button @click="openModal" class="text-gray-600 focus:outline-none">
                            <i class="fas fa-search text-xl"></i>
                        </button>
                        <button id="mobile-menu-button" class="text-gray-600 focus:outline-none">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Navigation Mobile -->
            <div id="mobile-menu" class="hidden md:hidden mt-4 transition-all duration-300 ease-in-out">
                <nav class="flex flex-col space-y-3">
                    <x-navbar.nav-link :href="route('home')" :active="$active === 'home'">Beranda</x-navbar.nav-link>
                    <x-navbar.nav-link :href="route('tentang-kami')" :active="$active === 'tentang-kami'">Tentang Kami</x-navbar.nav-link>
                    <x-navbar.nav-link :href="route('daftar.komik')" :active="$active === 'daftarkomik'">Daftar Komik</x-navbar.nav-link>

                    @auth
                        <div class="pt-2 pb-1 border-t border-gray-200">
                            <div class="flex items-center px-2">
                                <div class="flex-shrink-0">
                                    <img src="{{ Auth::user()->profile_photo_url ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) }}"
                                        alt="{{ Auth::user()->name }}" class="h-10 w-10 rounded-full">
                                </div>
                                <div class="ml-3">
                                    <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                                </div>
                            </div>

                            <div class="mt-3 space-y-1">
                                {{-- <x-navbar.responsive-nav-link href="#">
                                    <i class="fas fa-user mr-2 text-gray-500"></i>Profil
                                </x-navbar.responsive-nav-link>
                                <x-navbar.responsive-nav-link href="#">
                                    <i class="fas fa-cog mr-2 text-gray-500"></i>Pengaturan
                                </x-navbar.responsive-nav-link> --}}
                                <x-navbar.responsive-nav-link href="{{ route('bookmarks.index') }}">
                                    <i class="fas fa-bookmark mr-2 text-gray-500"></i>Koleksi Saya
                                </x-navbar.responsive-nav-link>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-navbar.responsive-nav-link href="{{ route('logout') }}"
                                        onclick="event.preventDefault(); this.closest('form').submit();">
                                        <i class="fas fa-sign-out-alt mr-2 text-red-500"></i>Keluar
                                    </x-navbar.responsive-nav-link>
                                </form>
                            </div>
                        </div>
                    @else
                        <button class="w-full bg-primary text-white px-4 py-2 rounded-md hover:bg-secondary transition">
                            <a href="{{ route('login') }}">Masuk</a>
                        </button>
                    @endauth
                </nav>
            </div>
        </div>

        <!-- Search Modal (Mobile & Tablet) -->
        <div x-show="isOpen" x-cloak style="display: none;" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" class="fixed inset-0 bg-black bg-opacity-50 z-50"
            @close-modal.window="closeModal()" @click.self="closeModal">
            <div class="absolute top-0 left-0 right-0 bg-white shadow-lg"
                x-transition:enter="transition ease-out duration-300 transform"
                x-transition:enter-start="-translate-y-full" x-transition:enter-end="translate-y-0"
                x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-y-0"
                x-transition:leave-end="-translate-y-full" x-data="mobileSearch()" @click.stop>
                <div class="p-4">
                    <div class="flex items-center mb-4">
                        <button @click="closeModal()" class="mr-4 text-gray-600 hover:text-gray-800 focus:outline-none"
                            type="button">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                        <div class="relative w-full">
                            <form @submit.prevent="handleSearch">
                                <input type="text" placeholder="Cari Komik..." x-model="query"
                                    @input.debounce.300ms="searchComics" x-ref="mobileSearchInput"
                                    class="w-full pl-4 pr-10 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                <button type="submit"
                                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-primary">
                                    <i class="fas fa-search"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Mobile Search Results -->
                    <div class="max-h-96 overflow-y-auto">
                        <!-- Loading State -->
                        <div x-show="loading" class="p-4 text-center">
                            <i class="fas fa-spinner fa-spin text-primary"></i>
                            <span class="ml-2 text-gray-600">Mencari...</span>
                        </div>

                        <!-- Search Results -->
                        <template x-if="!loading && results.length > 0">
                            <div class="space-y-2">
                                <template x-for="komik in results" :key="komik.id">
                                    <a :href="komik.url" @click="closeModal()"
                                        class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors duration-150">
                                        <img :src="komik.gambar" :alt="komik.judul"
                                            class="w-16 h-20 object-cover rounded shadow-sm flex-shrink-0">
                                        <div class="ml-3 flex-1 min-w-0">
                                            <h4 class="font-medium text-gray-900 truncate" x-text="komik.judul"></h4>
                                            <p class="text-sm text-gray-500 truncate" x-text="komik.pengarang"></p>
                                            <div class="flex items-center mt-2">
                                                <span class="text-xs bg-primary/10 text-primary px-2 py-1 rounded-full"
                                                    x-text="komik.genre"></span>
                                                <div class="ml-2 flex items-center">
                                                    <i class="fas fa-crown text-yellow-400 text-xs"></i>
                                                    <span class="ml-1 text-xs text-gray-600"
                                                        x-text="komik.peringkat"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </template>
                            </div>
                        </template>

                        <!-- No Results -->
                        <div x-show="!loading && query.length > 0 && results.length === 0"
                            class="p-8 text-center text-gray-500">
                            <i class="fas fa-search text-3xl mb-3"></i>
                            <p class="font-medium">Tidak ada komik yang ditemukan</p>
                            <p class="text-sm mt-1">Coba gunakan kata kunci yang berbeda</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
@endunless

<script>
    // Alpine.js Components
    function searchModal() {
        return {
            isOpen: false,

            openModal() {
                this.isOpen = true;
                this.$nextTick(() => {
                    const input = document.querySelector('[x-ref="mobileSearchInput"]');
                    if (input) {
                        input.focus();
                    }
                });
            },

            closeModal() {
                this.isOpen = false;
            }
        }
    }

    function searchBox() {
        return {
            query: '',
            results: [],
            loading: false,
            showResults: false,

            init() {
                // Ensure initial state is correct
                this.showResults = false;
                this.query = '';
                this.results = [];
                this.loading = false;
            },

            async searchComics() {
                if (this.query.length < 2) {
                    this.results = [];
                    this.showResults = false;
                    return;
                }

                this.loading = true;

                try {
                    const response = await fetch(`/search?q=${encodeURIComponent(this.query)}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const data = await response.json();

                    if (data.status === 'success') {
                        this.results = data.data;
                    } else {
                        this.results = [];
                        console.error('Search error:', data.message);
                    }
                } catch (error) {
                    console.error('Search error:', error);
                    this.results = [];
                } finally {
                    this.loading = false;
                }
            },

            handleSearch() {
                if (this.query.trim()) {
                    this.showResults = false; // Hide results when submitting
                    window.location.href = `/search?q=${encodeURIComponent(this.query.trim())}`;
                }
            },

            hideResults() {
                this.showResults = false;
            }
        }
    }

    function mobileSearch() {
        return {
            query: '',
            results: [],
            loading: false,

            async searchComics() {
                if (this.query.length < 2) {
                    this.results = [];
                    return;
                }

                this.loading = true;

                try {
                    const response = await fetch(`/search?q=${encodeURIComponent(this.query)}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const data = await response.json();

                    if (data.status === 'success') {
                        this.results = data.data;
                    } else {
                        this.results = [];
                        console.error('Search error:', data.message);
                    }
                } catch (error) {
                    console.error('Search error:', error);
                    this.results = [];
                } finally {
                    this.loading = false;
                }
            },

            handleSearch() {
                if (this.query.trim()) {
                    window.location.href = `/search?q=${encodeURIComponent(this.query.trim())}`;
                }
            },

            closeModal() {
                // Trigger close modal di parent component
                this.$dispatch('close-modal');
            }
        }
    }
</script>

<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script src="{{ asset('js/navigation.js') }}"></script>
