<div class="hidden md:block relative" x-data="{ open: false }">
    <button @click="open = !open" class="flex items-center space-x-2 text-gray-700 hover:text-primary focus:outline-none">
        <span class="font-medium">{{ Auth::user()->name }}</span>
        <img src="{{ Auth::user()->profile_photo_url ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) }}"
            alt="{{ Auth::user()->name }}" class="h-8 w-8 rounded-full object-cover border-2 border-gray-200">
        <i class="fas fa-chevron-down text-xs transition-transform" :class="{ 'transform rotate-180': open }"></i>
    </button>
    <div x-show="open" @click.away="open = false" x-transition x-cloak style="display: none;"
        class="absolute right-0 mt-2 w-48 py-2 bg-white rounded-md shadow-xl z-50">
        {{-- <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
            <i class="fas fa-user mr-2 text-gray-500"></i>Profil
        </a>
        <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
            <i class="fas fa-cog mr-2 text-gray-500"></i>Pengaturan
        </a> --}}
        <a href="{{ route('bookmarks.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 relative">
            <i class="fas fa-bookmark mr-2 text-gray-500"></i>Koleksi Saya
            @if(Auth::user()->bookmarks()->count() > 0)
                <span class="absolute top-1 right-2 bg-indigo-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                    {{ Auth::user()->bookmarks()->count() }}
                </span>
            @endif
        </a>
        <div class="border-t border-gray-100 my-1"></div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full text-left block px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                <i class="fas fa-sign-out-alt mr-2"></i>Keluar
            </button>
        </form>
    </div>
</div>