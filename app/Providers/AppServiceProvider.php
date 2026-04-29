<?php

namespace App\Providers;

use App\Services\ProductCodeGenerator;
use App\Services\SequentialProductCodeGenerator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ProductCodeGenerator::class, SequentialProductCodeGenerator::class);
    }

    public function boot(): void
    {
        //
    }
}
