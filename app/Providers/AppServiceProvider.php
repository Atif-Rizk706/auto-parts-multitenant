<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\SparePart;
use App\Observers\SparePartObserver;
use Illuminate\Support\Facades\Schema;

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
        SparePart::observe(SparePartObserver::class);
        Schema::defaultStringLength(191);

    }
}
