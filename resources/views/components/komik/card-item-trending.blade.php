@props(['item', 'isHidden' => false])

<a href="{{ route('komik.show', $item['slug']) }}">
    <div
        class="comic-card flex flex-col bg-white rounded-lg overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 {{ $isHidden ? 'hidden trending-extra' : '' }}">
        
        <div class="relative">
            <img src="{{ $item['img'] }}" alt="{{ $item['title'] }}" class="w-full aspect-[3/4] object-cover">
            <div class="absolute top-2 right-2 bg-gray-800/80 rounded-full p-1"></div>
        </div>

        <div class="p-3">
            <h3 class="text-gray-800 font-bold text-center line-clamp-1">{{ $item['title'] }}</h3>
            <div class="mt-2 flex justify-between items-center px-1">
                <div class="flex items-center bg-yellow-50 px-2 py-1 rounded-md">
                    <i class="fas fa-star text-yellow-500 mr-1"></i>
                    <span class="text-sm font-medium">{{ $item['rating'] }}</span>
                </div>
                @if (isset($item['chapter']) && !is_array($item['chapter']))
                    <div class="flex items-center bg-gray-100 px-1 py-1 rounded-md">
                        <i class="fas fa-book-open text-blue-600 mr-1"></i>
                        <span class="text-sm ">{{ $item['chapter'] }} Cp</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</a>
