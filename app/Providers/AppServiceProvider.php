<?php

namespace App\Providers;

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
        // URLs relativas são geradas por route() para evitar encoding de aspas (%22)
        // em proxies/WAFs que quebram os redirecionamentos dos botões da landing page.
    }
}
