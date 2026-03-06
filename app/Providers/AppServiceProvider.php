<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use App\Events\NewApplicationReceived;
use App\Listeners\SendNewApplicationEmail;
use App\Events\ApplicationStatusChanged;
use App\Listeners\SendApplicationResolvedEmail;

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
        \Illuminate\Pagination\Paginator::useBootstrapFive();

        Event::listen(
            NewApplicationReceived::class,
            SendNewApplicationEmail::class,
        );

        Event::listen(
            ApplicationStatusChanged::class,
            SendApplicationResolvedEmail::class,
        );
    }
}
