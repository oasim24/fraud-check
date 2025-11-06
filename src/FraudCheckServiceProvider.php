<?php

namespace Softrang\FraudCheck;

use Illuminate\Support\ServiceProvider;

class FraudCheckServiceProvider extends ServiceProvider
{
    public function register()
    {
        // Merge default config
        $this->mergeConfigFrom(__DIR__.'/config/fraud-check.php', 'fraud-check');
    }

    public function boot()
    {
        // Allow users to publish config to their own app
        $this->publishes([
            __DIR__.'/config/fraud-check.php' => config_path('fraud-check.php'),
        ], 'config-fraud');

        // Load package routes
        $this->loadRoutesFrom(__DIR__.'/routes/api.php');
    }
}
