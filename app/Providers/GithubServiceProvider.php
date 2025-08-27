<?php

namespace App\Providers;

use App\Models\GithubSetting;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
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
      if(Schema::hasTable('github_settings')){
        $githubConfig = GithubSetting::first();
        if ($githubConfig) {

            Config::set('services.github.client_id', $githubConfig->github_client_id);
            Config::set('services.github.client_secret', $githubConfig->github_client_secret);
            Config::set('services.github.redirect', $githubConfig->github_redirect_url);
        }
   
        else {
            view()->composer(['auth.login', 'auth.register'], function ($view) {
                // Append error message to a session array with error type
                $errors = session()->get('errors_list', []);
                $errors[] = ['type' => 'error', 'message' => 'Github settings are not configured.'];
                session()->flash('errors_list', $errors);
            });
        
        }
         }
        }
    }
