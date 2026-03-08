<?php

namespace App\Providers;

use App\MailjetClass;
use Illuminate\Support\ServiceProvider;

class MailjetServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(MailjetClass::class,function($app){
            return new MailjetClass(config('mailjet.api_key'),config('mailjet.api_secret'));
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
