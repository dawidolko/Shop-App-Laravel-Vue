<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

/**
 * Limits how often the API answers. Requests are counted per address, signed in
 * or not, so another account brings no new quota. One address may open 20 guest
 * accounts a day in the demo.
 */
class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        RateLimiter::for('sign-in', fn (Request $request) => Limit::perMinute(6)->by($request->ip()));
        RateLimiter::for('shop', fn (Request $request) => Limit::perMinute(120)->by($request->ip()));
        RateLimiter::for('demo-guests', fn (Request $request) => Limit::perDay(20)->by($request->ip())
            ->response(fn () => response()->json(['message' => 'Too many guest accounts from your network today. Come back tomorrow.'], 429)));
    }
}
