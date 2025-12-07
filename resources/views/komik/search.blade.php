{{-- resources/views/search/results.blade.php --}}
@extends('layouts.app')

@section('title', 'Hasil Pencarian: ' . $query)

@section('content')
    <div class="container mx-auto px-4 py-8">
        <!-- Search Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <div class="flex-1">
                    <h1 class="text-2xl font-bold text-gray-800 mb-2">
                        Hasil Pencarian
                    </h1>
                    <p class="text-gray-600">
                        Menampilkan hasil untuk "<span class="font-semibold text-primary">{{ $query }}</span>"
                        <span class="ml-2 text-sm">({{ $komiks->count() }} komik ditemukan)</span>
                    </p>
                </div>

                <!-- Search Again Form -->
                <div class="w-full md:w-auto">
                    <form action="{{ route('search') }}" method="GET" class="flex">
                        <input type="text" name="q" value="{{ $query }}" placeholder="Cari komik lain..."
                            class="flex-1 md:w-64 px-4 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                        <button type="submit"
                            class="px-6 py-2 bg-primary text-white rounded-r-lg hover:bg-secondary transition-colors duration-200">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        @if ($komiks->count() > 0)
            <!-- Search Results Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach ($komiks as $komik)
                    <div
                        class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300 overflow-hidden group">
                        <a href="{{ route('komik.show', $komik->slug) }}" class="block">
                            <!-- Komik Image -->
                            <div class="relative overflow-hidden">
                                <img src="{{ $komik->img }}" alt="{{ $komik->title }}"
                                    class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-300">

                                <!-- Rating Badge -->
                                @if ($komik->peringkat)
                                    <div
                                        class="absolute top-2 right-2 bg-yellow-400 text-white px-2 py-1 rounded-full text-xs font-semibold flex items-center">
                                        <i class="fas fa-star mr-1"></i>
                                        {{ $komik->peringkat }}
                                    </div>
                                @endif
                            </div>

                            <!-- Komik Info -->
                            <div class="p-4">
                                <h3
                                    class="font-bold text-lg text-gray-800 mb-2 line-clamp-2 group-hover:text-primary transition-colors duration-200">
                                    {{ $komik->title }}
                                </h3>

                                <p class="text-sm text-gray-600 mb-2">
                                    <i class="fas fa-user mr-1"></i>
                                    @if (is_array($komik->author))
                                        {{ implode(', ', $komik->author) }}
                                    @else
                                        {{ $komik->author }}
                                    @endif
                                </p>

                                @if ($komik->genre)
                                    <div class="flex flex-wrap gap-1 mb-3">
                                        @php
                                            $genres = is_array($komik->genre)
                                                ? $komik->genre
                                                : json_decode($komik->genre, true) ?? [$komik->genre];
                                        @endphp
                                        @foreach ($genres as $genre)
                                            @if ($genre)
                                                <span class="px-2 py-1 bg-primary/10 text-primary text-xs rounded-full">
                                                    {{ trim($genre) }}
                                                </span>
                                            @endif
                                        @endforeach
                                    </div>
                                @endif

                                @if ($komik->sinopsis)
                                    <p class="text-sm text-gray-600 line-clamp-3">
                                        {{ $komik->sinopsis }}
                                    </p>
                                @endif

                                <!-- Stats -->
                                <div class="flex items-center justify-between mt-4 pt-3 border-t border-gray-100">
                                    <div class="flex items-center text-sm text-gray-500">
                                        <i class="fas fa-eye mr-1"></i>
                                        <span>{{ $komik->pengunjung ?? '0' }}</span>
                                    </div>

                                    @if ($komik->jenis)
                                        <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">
                                            {{ $komik->jenis }}
                                        </span>
                                    @endif

                                    <div class="text-primary group-hover:text-secondary transition-colors duration-200">
                                        <i class="fas fa-arrow-right"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>

            <!-- Load More or Pagination could be added here -->
            @if ($komiks->count() >= 10)
                <div class="mt-12 text-center">
                    <p class="text-gray-600 mb-4">
                        Menampilkan {{ $komiks->count() }} komik dari hasil pencarian
                    </p>
                    <a href="{{ route('daftar.komik') }}"
                        class="inline-flex items-center px-6 py-3 bg-primary text-white rounded-lg hover:bg-secondary transition-colors duration-200">
                        <i class="fas fa-list mr-2"></i>
                        Lihat Semua Komik
                    </a>
                </div>
            @endif
        @else
            <!-- No Results -->
            <div class="text-center py-16">
                <div class="mb-8">
                    <i class="fas fa-search text-6xl text-gray-300 mb-4"></i>
                    <h2 class="text-2xl font-bold text-gray-700 mb-2">
                        Tidak Ada Komik Yang Ditemukan
                    </h2>
                    <p class="text-gray-600 max-w-md mx-auto">
                        Maaf, tidak ada komik yang sesuai dengan pencarian "<strong>{{ $query }}</strong>".
                        Coba gunakan kata kunci yang berbeda.
                    </p>
                </div>

                <!-- Search Suggestions -->
                <div class="max-w-lg mx-auto">
                    <h3 class="text-lg font-semibold text-gray-700 mb-4">Saran Pencarian:</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-2 mb-8">
                        @php
                            $suggestions = ['Action', 'Romance', 'Comedy', 'Drama', 'Fantasy', 'Horror'];
                        @endphp
                        @foreach ($suggestions as $suggestion)
                            <a href="{{ route('search') }}?q={{ $suggestion }}"
                                class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-primary hover:text-white transition-colors duration-200 text-sm">
                                {{ $suggestion }}
                            </a>
                        @endforeach
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="{{ route('home') }}"
                            class="inline-flex items-center px-6 py-3 bg-primary text-white rounded-lg hover:bg-secondary transition-colors duration-200">
                            <i class="fas fa-home mr-2"></i>
                            Kembali ke Beranda
                        </a>
                        <a href="{{ route('daftar.komik') }}"
                            class="inline-flex items-center px-6 py-3 border border-primary text-primary rounded-lg hover:bg-primary hover:text-white transition-colors duration-200">
                            <i class="fas fa-list mr-2"></i>
                            Lihat Semua Komik
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>

    @push('styles')
        <style>
            .line-clamp-2 {
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }

            .line-clamp-3 {
                display: -webkit-box;
                -webkit-line-clamp: 3;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
        </style>
    @endpush
@endsection
