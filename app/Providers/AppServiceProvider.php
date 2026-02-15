<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Payment\PaymentRepository;
use App\Interfaces\Payment\PaymentRepositoryInterface;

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
        $this->app->bind(PaymentRepositoryInterface::class, PaymentRepository::class);
    }
}
