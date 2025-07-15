<?php

namespace App\Providers;

use App\Models\CarBooking;
use App\Models\Company;
use App\Models\Driver;
use App\Models\Vehicle;
use App\Observers\BookingObserver;
use App\Observers\CompanyObserver;
use App\Observers\DriverObserver;
use App\Observers\VehicleObserver;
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
        Vehicle::observe(VehicleObserver::class);
        Company::observe(CompanyObserver::class);
        Driver::observe(DriverObserver::class);

        Filament::registerNavigationGroups([
            NavigationGroup::make('User Management')->icon('heroicon-o-users'),
            NavigationGroup::make('Company Management')->icon('heroicon-o-building-office'),
            NavigationGroup::make('Driver Management')->icon('heroicon-o-user-group'),
            NavigationGroup::make('Vehicle Management')->icon('heroicon-o-truck'),
            NavigationGroup::make('Booking Management')->icon('heroicon-o-calendar'),
            NavigationGroup::make('Settings')->icon('heroicon-o-cog'),
        ]);
    }
}
