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
            return new MailjetClass(config('services.mailjet.api_key'),config('services.mailjet.api_secret'),config('services.mailjet.baseEmail'),config('services.mailjet.baseName'));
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
