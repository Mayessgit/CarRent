<?php

namespace App\Providers;

use App\Models\Booking;
use App\Models\Car;
use App\Models\Payment;
use App\Models\Review;
use App\Policies\BookingPolicy;
use App\Policies\CarPolicy;
use App\Policies\PaymentPolicy;
use App\Policies\ReviewPolicy;
use App\Services\Payments\ManualGateway;
use App\Services\Payments\PaymentGateway;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Swap this binding for a Stripe/PayPal gateway later on.
        $this->app->bind(PaymentGateway::class, ManualGateway::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Gate::policy(Booking::class, BookingPolicy::class);
        Gate::policy(Car::class, CarPolicy::class);
        Gate::policy(Payment::class, PaymentPolicy::class);
        Gate::policy(Review::class, ReviewPolicy::class);
    }
}
