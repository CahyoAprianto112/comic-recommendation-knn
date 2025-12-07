@props(['item', 'isHidden' => false])

<div
    class="bg-white rounded-xl overflow-hidden shadow hover:shadow-xl transition-all duration-300 flex h-full {{ $isHidden ? 'hidden populer-extra' : '' }}">
    
    <!-- Cover Image -->
    <div class="w-1/3 relative">
        <img src="{{ $item['img'] }}" alt="{{ $item['title'] }}" class="w-full h-full object-cover">
        <div class="absolute top-0 left-0 bg-gradient-to-r from-orange-500 to-red-500 text-white px-3 py-1 rounded-br-lg flex items-center">
            <i class="fas fa-fire text-xs mr-1"></i>
            <span class="text-xs font-medium">HOT</span>
        </div>
    </div>

    <!-- Content -->
    <div class="w-2/3 p-4 flex flex-col justify-between h-full">
        <div>
            <div class="flex justify-between items-start mb-1">
                <h3 class="font-bold text-gray-800 line-clamp-1 text-lg">{{ $item['title'] }}</h3>
                <div class="flex items-center ml-2 bg-yellow-50 px-2 py-1 rounded-md">
                    <i class="fas fa-star text-yellow-400 mr-1"></i>
                    <span class="text-sm font-medium">{{ $item['rating'] }}</span>
                </div>
            </div>
            <div class="flex items-center text-xs text-gray-500 mb-2">
                <i class="fas fa-user-edit mr-1 text-gray-400"></i>
                <span>{{ implode(' | ', $item['author']) }}</span>
            </div>
            <p class="text-sm text-gray-600 mb-2 line-clamp-2">{{ $item['sinopsis'] }}</p>
            <div class="flex flex-wrap gap-1 mb-2">
                @foreach ($item['genre'] as $genre)
                    <span class="text-xs bg-gray-100 hover:bg-gray-200 transition-colors px-2 py-1 rounded-md">{{ $genre }}</span>
                @endforeach
            </div>
        </div>

        <div class="flex justify-between items-center mt-2 pt-2 border-t border-gray-100">
            <span class="flex items-center text-xs text-blue-600">
                <i class="fas fa-book-open mr-1"></i>
                <span>{{ $item['chapter'] }} Chapter</span>
            </span>
            <a href="{{ route('komik.show', $item['slug']) }}">
                <button class="bg-primary hover:bg-secondary transition-colors text-white px-4 py-1.5 text-sm rounded-lg">
                    Lihat
                </button>
            </a>
        </div>
    </div>
</div>
