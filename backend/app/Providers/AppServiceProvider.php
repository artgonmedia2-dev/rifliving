<?php

namespace App\Providers;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Event;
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
        \Illuminate\Support\Facades\View::composer('*', function ($view) {
            if (auth()->check() && auth()->user()->role === 'admin') {
                $count = \App\Models\UpgradeRequest::where('status', 'pending')->count();
                $view->with('pendingUpgradesCount', $count);
            }
        });

        JsonResource::withoutWrapping();

        // Enregistrer les listeners pour les events
        Event::listen(
            \App\Events\BookingCreated::class,
            \App\Listeners\SendBookingCreatedNotification::class
        );

        Event::listen(
            \App\Events\BookingStatusUpdated::class,
            \App\Listeners\SendBookingStatusUpdatedNotification::class
        );

        // Rate Limiter for Real-time Broadcasting Handshakes
        \Illuminate\Support\Facades\RateLimiter::for('broadcasting', function (\Illuminate\Http\Request $request) {
            return \Illuminate\Cache\RateLimiting\Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}
