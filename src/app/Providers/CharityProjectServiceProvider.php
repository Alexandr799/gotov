<?php

namespace App\Providers;

use App\Services\CharityProjectService;
use App\Services\DonationService;
use Illuminate\Support\ServiceProvider;

class CharityProjectServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton('charity_project_service', function ($app) {
            return new CharityProjectService();
        });

        $this->app->singleton('donation_service', DonationService::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
