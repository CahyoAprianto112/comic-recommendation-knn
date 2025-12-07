<x-app-layout title="Beranda - RecKomik" active="home">

    <x-komik.hero-banner title="Nano Machine"
        description="Seorang yatim piatu dari pemuja iblis YeoWoon mendapatkan kunjungan tak terduga dari keturunannya dari masa depan yang memasukkan sebuah mesin nano ke dalam tubuh CheonWoon yang mengubah hidup Cheon Yeo Woon."
        cover="" badge="Terlaris" />

    <!-- Trending Section -->
    <div id="trending-section">
        <x-komik.card-trending>
            @foreach ($trending as $item)
                <x-komik.card-item-trending :item="$item" :isHidden="$loop->index >= 6 && !request()->has('show_all_trending')" />
            @endforeach
        </x-komik.card-trending>
    </div>

    <!-- Popular Section -->
    <x-komik.card-populer :populer="$populer" :komiksPopuler="$komiksPopuler">
        @foreach ($populer as $item)
            <x-komik.card-item-populer :item="$item" :isHidden="$loop->index >= 4 && !request()->has('show_all_populer')" />
        @endforeach
    </x-komik.card-populer>

    <!-- Genre Section -->
    {{-- <x-komik.genre-card /> --}}

    <!-- JavaScript untuk Smooth Animation -->
    <script src="{{ asset('js/animationSmooth.js') }}"></script>
</x-app-layout>
