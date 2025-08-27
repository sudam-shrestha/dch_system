<?php

namespace App\Providers;

use App\Models\Recaptcha;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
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
        
       if(Schema::hasTable('recaptchas')){
         $recaptchaConfig = Recaptcha::first();
      
        if ($recaptchaConfig !== null) {
            Config::set('services.recaptcha.site_key', $recaptchaConfig->recaptcha_site_key);
            Config::set('services.recaptcha.secret_key', $recaptchaConfig->recaptcha_secret_key);
        }
    else{
        view()->composer('auth.login', function ($view) {
                // Append error message to a session array with error type
                $errors = session()->get('errors_list', []);
                $errors[] = ['type' => 'error', 'message' => 'Recaptcha settings are not configured.'];
                session()->flash('errors_list', $errors);
            });
    }
       }
        
    }
}
