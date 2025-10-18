<?php

namespace App\Providers;

use App\Models\EventDetail;
use App\Observers\EventDetailObserver;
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
        EventDetail::observe(EventDetailObserver::class);
    }
}
