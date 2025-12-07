<section class="mb-12">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Jelajahi Genre</h2>

    <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-8 gap-4">
        @foreach (['Action', 'Adventure', 'Comedy', 'Drama', 'Fantasy', 'Horror', 'Mystery', 'Romance', 'Sci-Fi', 'Slice of Life', 'Supernatural', 'Thriller'] as $genre)
            <a href="#"
                class="genre-card bg-white rounded-lg p-4 text-center shadow-sm hover:shadow-md transition">
                <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-full inline-block mb-2">
                    <i
                        class="fas fa-{{ $genre == 'Romance' ? 'heart' : ($genre == 'Action' ? 'fist-raised' : ($genre == 'Fantasy' ? 'hat-wizard' : 'book')) }}"></i>
                </div>
                <h3 class="font-medium text-sm">{{ $genre }}</h3>
            </a>
        @endforeach
    </div>
</section>