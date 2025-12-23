<?php

namespace App\Providers;

use App\Models\Donation;
use App\Observers\DonationObserver;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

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
        Donation::observe(DonationObserver::class);
        Gate::define('viewApiDocs', fn ($user = null) => true);
    }
}
