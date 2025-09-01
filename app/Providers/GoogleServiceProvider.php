<?php

namespace App\Providers;

use App\Models\GoogleSetting;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class GoogleServiceProvider extends ServiceProvider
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
        if(Schema::hasTable('google_settings')){
            $googleConfig = GoogleSetting::first();

        if($googleConfig) {
            Config::set('services.google.client_id', $googleConfig->google_client_id);
            Config::set('services.google.client_secret', $googleConfig->google_client_secret);
            Config::set('services.google.redirect', $googleConfig->google_redirect_url);
        } else {
            view()->composer(['auth.login', 'auth.register'], function ($view) {
                // Append error message to a session array with error type
                $errors = session()->get('errors_list', []);
                $errors[] = ['type' => 'error', 'message' => 'Google settings are not configured.'];
                session()->flash('errors_list', $errors);
            });
        
        }
        }
    }
}
