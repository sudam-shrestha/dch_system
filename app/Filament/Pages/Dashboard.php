<?php

namespace App\Filament\Pages;

use Filament\Notifications\Notification;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    public function mount(): void
    {
        // Example 1: Always show a toast when the dashboard loads
        // Notification::make()
        //     ->title('Dashboard loaded')
        //     ->info()
        //     ->send();

        // Example 2: Show only when a session flash exists (useful after redirects)
        if (session()->has('dashboard_message')) {
            Notification::make()
                ->title(session('dashboard_message'))
                ->success()
                ->send();

            session()->forget('dashboard_message');
        }
    }
}
