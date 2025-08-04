<?php

namespace App\Providers;

use App\Models\Recaptcha;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\ServiceProvider;

class RecaptchaServiceProvider extends ServiceProvider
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
    public function boot(): void
    {
        //
        $recaptchaConfig = Recaptcha::first();
      
        if ($recaptchaConfig !== null) {
            Config::set('services.recaptcha.site_key', $recaptchaConfig->recaptcha_site_key);
            Config::set('services.recaptcha.secret_key', $recaptchaConfig->recaptcha_secret_key);
        }
    }
}
