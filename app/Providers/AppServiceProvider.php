<?php

namespace App\Providers;

use App\Models\CarBooking;
use App\Observers\BookingObserver;
use Filament\Facades\Filament;
use Filament\Navigation\NavigationGroup;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::unguard();
        CarBooking::observe(BookingObserver::class);

Filament::registerNavigationGroups([
    NavigationGroup::make('User Management')->icon('heroicon-o-users'),
    NavigationGroup::make('Company Management')->icon('heroicon-o-building-office'),
    NavigationGroup::make('Driver Management')->icon('heroicon-o-user-group'),
    NavigationGroup::make('Vehicle Management')->icon('heroicon-o-truck'),
    NavigationGroup::make('Booking Management')->icon('heroicon-o-calendar'),
    NavigationGroup::make('Settings')->icon('heroicon-o-cog'),
]);
//  Filament::registerNavigationGroups([
//             NavigationGroup::make('User Management'),
//             NavigationGroup::make('Company Management'),
//             NavigationGroup::make('Driver Management'),
//             NavigationGroup::make('Vehicle Management'),
//             NavigationGroup::make('Booking Management'),
//             NavigationGroup::make('Settings'),
           
//         ]);
    }
}
 