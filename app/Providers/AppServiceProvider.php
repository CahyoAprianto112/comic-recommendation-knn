<?php

namespace App\Providers;

use App\Models\Komik;
use App\Observers\KomikObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Komik::observe(KomikObserver::class);
    }
}