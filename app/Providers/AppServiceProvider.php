<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Vite;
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
        Vite::prefetch(concurrency: 3);

        // Rate Limiter for AI Diagnosis Submissions (Security & Anti-Abuse Protection)
        RateLimiter::for('diagnosis-submission', function (Request $request) {
            $identifier = $request->user()?->id ?: $request->ip();

            return Limit::perHour(20)->by($identifier)->response(function () {
                return back()->with('error', 'Batas frekuensi diagnosis tercapai (maksimal 20 analisis per jam). Harap tunggu beberapa saat.');
            });
        });
    }
}
