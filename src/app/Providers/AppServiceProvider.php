<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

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
        \Illuminate\Support\Facades\View::composer('*', function ($view) {
            $companyName = \App\Models\Setting::getValue('company_name', config('app.name'));

            if (env('APP_ENV') === 'production') {
                URL::forceScheme('https');
            }
            
            // Ambil 2 kata pertama
            $words = explode(' ', trim($companyName));
            $shortName = implode(' ', array_slice($words, 0, 2));
            
            $view->with('companyName', $companyName);
            $view->with('shortCompanyName', $shortName);
        });
    }
}
