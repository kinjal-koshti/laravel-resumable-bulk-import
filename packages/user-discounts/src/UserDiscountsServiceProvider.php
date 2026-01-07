<?php

namespace Kinjal\UserDiscounts;

use Illuminate\Support\ServiceProvider;

class UserDiscountsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/database/migrations');

        // Load package config
        $this->mergeConfigFrom(
            __DIR__ . '/config/user-discounts.php',
            'user-discounts'
        );
    }

    public function register(): void
    {
        //
    }
}
