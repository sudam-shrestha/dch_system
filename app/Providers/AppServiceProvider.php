<?php

namespace App\Providers;

use App\Models\AboutPage;
use App\Models\AboutService;
use App\Models\AboutTeamMember;
use App\Models\CarBooking;
use App\Models\Company;
use App\Models\Driver;
use App\Models\HomePage;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\Vehicle;
use App\Observers\AboutPageObserver;
use App\Observers\AboutTeamMemberObserver;
use App\Observers\BookingObserver;
use App\Observers\CompanyObserver;
use App\Observers\DriverObserver;
use App\Observers\HomePageObserver;
use App\Observers\TestimonialObserver;
use App\Observers\UserObserver;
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
        User::observe(UserObserver::class);
        AboutPage::observe(AboutPageObserver::class);
        HomePage::observe(HomePageObserver::class);
        Testimonial::observe(TestimonialObserver::class);

        Filament::registerNavigationGroups([
            NavigationGroup::make('User Management')->icon('heroicon-o-users'),
            NavigationGroup::make('Company Management')->icon('heroicon-o-building-office'),
            NavigationGroup::make('Driver Management')->icon('heroicon-o-user-group'),
            NavigationGroup::make('Vehicle Management')->icon('heroicon-o-truck'),
            NavigationGroup::make('Booking Management')->icon('heroicon-o-calendar'),
           
            NavigationGroup::make('Page Management')->icon('heroicon-o-document'),
            NavigationGroup::make('Media Management')->icon('heroicon-o-shield-check'),
            NavigationGroup::make('Settings')->icon('heroicon-o-cog'),
        ]);
    }
}
