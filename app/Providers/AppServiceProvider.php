<?php

namespace App\Providers;


use App\Services\TicketAnalyzeAI;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
   

public function register(): void
{
    $this->app->singleton(TicketAnalyzeAI::class);
}

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
