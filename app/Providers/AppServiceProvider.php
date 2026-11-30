<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Domain\Empleo\Ports\EmpleoRepositoryPort;
use App\Infrastructure\Persistence\Eloquent\EmpleoRepositoryEloquent;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        
        $this->app->bind(EmpleoRepositoryPort::class, EmpleoRepositoryEloquent::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}