<?php

namespace App\Providers;

use App\Models\Stripe;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class StripeServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
   public function boot()
{
    // Prevent artisan crash before migrations
    if (!Schema::hasTable('stripes')) {
        return;
    }

    $stripe = Stripe::first();

    if ($stripe) {
        config([
            'services.stripe.key'    => $stripe->public_key,
            'services.stripe.secret'=> $stripe->secret_key,
        ]);
    }
}
}
