<?php

namespace App\Providers;

use App\Models\GeminiAi;
use Illuminate\Support\Facades\Config;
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
        $geminiAiConfig = GeminiAi::first();

        if ($geminiAiConfig) {
            Config::set('gemini.api_key', $geminiAiConfig->gemini_api_key);
            Config::set('gemini.base_url', $geminiAiConfig->gemini_base_url);
            Config::set('gemini.request_timeout', $geminiAiConfig->request_timeout);
        }
    }
}
