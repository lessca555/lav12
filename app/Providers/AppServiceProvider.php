<?php

namespace App\Providers;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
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
        RateLimiter::for('news-api', function($request){
            return Limit::perMinute(10)->by($request->ip);
        });

        // Rate limit super ketat jika payload mencurigakan
        RateLimiter::for('strict-news', function ($request) {
            $payload = $request->input('description', '');
            $attackPattern = '/script|javascript:|onerror|onload|svg/i';

            if (preg_match($attackPattern, $payload)) {
                return Limit::perMinute(2)->by($request->ip());
            }

            return Limit::perMinute(15)->by($request->ip());
        });
    }
}
