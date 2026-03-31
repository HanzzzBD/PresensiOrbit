<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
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
        // Use Bootstrap pagination views
        Paginator::useBootstrap();


        // Force HTTPS if request comes from Cloudflare (Flexible SSL)
        if (request()->header('X-Forwarded-Proto') === 'https') {
            URL::forceScheme('https');
        }
        // Ensure PHP runtime timezone aligns with application timezone
        \date_default_timezone_set(config('app.timezone', 'Asia/Jakarta'));

        // Configure remember token lifetime (30 days)
        config(['auth.remember_token_lifetime' => 60 * 24 * 30]); // 30 days in minutes

        // Force HTTPS di Production
        if($this->app->environment('production')) {
            URL::forceScheme('https');
        };
        
    }
}
