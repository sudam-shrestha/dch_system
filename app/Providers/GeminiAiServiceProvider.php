<?php

namespace App\Providers;

use App\Models\GeminiAi;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class GeminiAiServiceProvider extends ServiceProvider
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
       if(Schema::hasTable('gemini_ais')){
         $geminiAiConfig = GeminiAi::first();

        if ($geminiAiConfig) {
            Config::set('gemini.api_key', $geminiAiConfig->gemini_api_key);
            Config::set('gemini.base_url', $geminiAiConfig->gemini_base_url);
            Config::set('gemini.request_timeout', $geminiAiConfig->request_timeout);
        }
        // else{
        //     view()->composer(['auth.login', 'auth.register'], function ($view) {
        //         // Append error message to a session array with error type
        //         $errors = session()->get('errors_list', []);
        //         $errors[] = ['type' => 'error', 'message' => 'Gemini settings are not configured.'];
        //         session()->flash('errors_list', $errors);
        //     });
        // }
       }
    }
}
