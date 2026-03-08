<?php

namespace App\Providers;

use App\Services\Location\LocationValidation;
use Illuminate\Support\ServiceProvider;

class LocationValidationProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->app->singleton(LocationValidation::class);
    }
}
