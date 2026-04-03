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
            return new MailjetClass(config('services.brevo.api_key'),config('services.brevo.baseEmail'),config('services.brevo.baseName'));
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
