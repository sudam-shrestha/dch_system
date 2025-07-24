<?php

namespace App\Providers;

use App\Models\GithubSetting;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\ServiceProvider;

class GithubServiceProvider extends ServiceProvider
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
        $githubConfig = GithubSetting::first();
        if ($githubConfig) {
            Config::set('services.github.client_id', $githubConfig->github_client_id);
            Config::set('services.github.client_secret', $githubConfig->github_client_secret);
            Config::set('services.github.redirect', $githubConfig->github_redirect_url);
        }
    }
}
