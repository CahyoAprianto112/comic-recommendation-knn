<!-- components/komik/card-trending.blade.php -->
<section class="mb-12">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Trending Now</h2>
        @if (request()->has('show_all_trending'))
            <a href="{{ route('home') }}" class="text-primary hover:underline">Lihat Lebih Sedikit</a>
        @else
            <a href="{{ route('home', ['show_all_trending' => 'true']) }}" class="text-primary hover:underline">Lihat
                Semua</a>
        @endif
    </div>
    <x-komik.card>
        {{ $slot }}
    </x-komik.card>
</section>
