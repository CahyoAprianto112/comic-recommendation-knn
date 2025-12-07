<!-- components/komik/card-populer.blade.php -->
<section class="mb-12" id="populer-section">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <h2 class="text-2xl font-bold text-gray-800">Komik Populer</h2>
        
        <div class="flex flex-col sm:flex-row items-end sm:items-center gap-4 w-full sm:w-auto">
            @if($komiksPopuler->count() > 0)
                <div class="w-full sm:w-auto">
                    @include('components.populer-pdf-button', ['komiksPopuler' => $komiksPopuler])
                </div>
            @endif
            
            @if (request()->has('show_all_populer'))
                <a href="{{ route('home') }}" class="text-primary hover:text-secondary transition-colors flex items-center whitespace-nowrap">
                    <span>Lihat Lebih Sedikit</span>
                    <i class="fas fa-chevron-left text-xs ml-1"></i>
                </a>
            @else
                <a href="{{ route('home', ['show_all_populer' => 'true']) }}"
                    class="text-primary hover:text-secondary transition-colors flex items-center whitespace-nowrap">
                    <span>Lihat Semua</span>
                    <i class="fas fa-chevron-right text-xs ml-1"></i>
                </a>
            @endif
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{ $slot }}
    </div>
</section>