<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Carbon\Carbon;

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
        // Set Carbon locale to Arabic
        Carbon::setLocale('ar');
        
        // Register custom translation namespace
        $this->loadTranslationsFrom(lang_path('ar'), 'gym');

        // Register observers
        \App\Models\Subscription::observe(\App\Observers\SubscriptionObserver::class);
        \App\Models\Payment::observe(\App\Observers\PaymentObserver::class);
    }
}
