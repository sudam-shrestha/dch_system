<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\CarOwner;
use App\Models\Driver;
use App\Models\Passenger;
use App\Models\Vehicle;
use App\Models\CarBooking;
use App\Models\DriverBooking;
use Carbon\Carbon;
use Filament\Notifications\Notification;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $startDate = Carbon::now()->subDays(7);
        $previousStartDate = Carbon::now()->subDays(14);
        $previousEndDate = Carbon::now()->subDays(7);

        $carOwnersCurrent = CarOwner::whereBetween('created_at', [$startDate, Carbon::now()])->count();
        $carOwnersPrevious = CarOwner::whereBetween('created_at', [$previousStartDate, $previousEndDate])->count();
        $carOwnersChange = $carOwnersCurrent - $carOwnersPrevious;
        $carOwnersTrendIcon = $carOwnersChange > 0 ? 'heroicon-m-arrow-trending-up' : ($carOwnersChange < 0 ? 'heroicon-m-arrow-trending-down' : 'heroicon-m-minus');
        $carOwnersTrendColor = $carOwnersChange > 0 ? 'success' : ($carOwnersChange < 0 ? 'danger' : 'gray');
        $carOwnersChart = CarOwner::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->whereBetween('created_at', [$startDate, Carbon::now()])
            ->groupByRaw('DATE(created_at)')
            ->orderBy('date')
            ->pluck('count')
            ->toArray();

        $driversCurrent = Driver::whereBetween('created_at', [$startDate, Carbon::now()])->count();
        $driversPrevious = Driver::whereBetween('created_at', [$previousStartDate, $previousEndDate])->count();
        $driversChange = $driversCurrent - $driversPrevious;
        $driversTrendIcon = $driversChange > 0 ? 'heroicon-m-arrow-trending-up' : ($driversChange < 0 ? 'heroicon-m-arrow-trending-down' : 'heroicon-m-minus');
        $driversTrendColor = $driversChange > 0 ? 'success' : ($driversChange < 0 ? 'danger' : 'gray');
        $driversChart = Driver::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->whereBetween('created_at', [$startDate, Carbon::now()])
            ->groupByRaw('DATE(created_at)')
            ->orderBy('date')
            ->pluck('count')
            ->toArray();

        $passengersCurrent = Passenger::whereBetween('created_at', [$startDate, Carbon::now()])->count();
        $passengersPrevious = Passenger::whereBetween('created_at', [$previousStartDate, $previousEndDate])->count();
        $passengersChange = $passengersCurrent - $passengersPrevious;
        $passengersTrendIcon = $passengersChange > 0 ? 'heroicon-m-arrow-trending-up' : ($passengersChange < 0 ? 'heroicon-m-arrow-trending-down' : 'heroicon-m-minus');
        $passengersTrendColor = $passengersChange > 0 ? 'success' : ($passengersChange < 0 ? 'danger' : 'gray');
        $passengersChart = Passenger::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->whereBetween('created_at', [$startDate, Carbon::now()])
            ->groupByRaw('DATE(created_at)')
            ->orderBy('date')
            ->pluck('count')
            ->toArray();

        $vehiclesCurrent = Vehicle::whereBetween('created_at', [$startDate, Carbon::now()])->count();
        $vehiclesPrevious = Vehicle::whereBetween('created_at', [$previousStartDate, $previousEndDate])->count();
        $vehiclesChange = $vehiclesCurrent - $vehiclesPrevious;
        $vehiclesTrendIcon = $vehiclesChange > 0 ? 'heroicon-m-arrow-trending-up' : ($vehiclesChange < 0 ? 'heroicon-m-arrow-trending-down' : 'heroicon-m-minus');
        $vehiclesTrendColor = $vehiclesChange > 0 ? 'success' : ($vehiclesChange < 0 ? 'danger' : 'gray');
        $vehiclesChart = Vehicle::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->whereBetween('created_at', [$startDate, Carbon::now()])
            ->groupByRaw('DATE(created_at)')
            ->orderBy('date')
            ->pluck('count')
            ->toArray();

        $carBookingsCurrent = CarBooking::whereBetween('created_at', [$startDate, Carbon::now()])->count();
        $carBookingsPrevious = CarBooking::whereBetween('created_at', [$previousStartDate, $previousEndDate])->count();
        $carBookingsChange = $carBookingsCurrent - $carBookingsPrevious;
        $carBookingsTrendIcon = $carBookingsChange > 0 ? 'heroicon-m-arrow-trending-up' : ($carBookingsChange < 0 ? 'heroicon-m-arrow-trending-down' : 'heroicon-m-minus');
        $carBookingsTrendColor = $carBookingsChange > 0 ? 'success' : ($carBookingsChange < 0 ? 'danger' : 'gray');
        $carBookingsChart = CarBooking::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->whereBetween('created_at', [$startDate, Carbon::now()])
            ->groupByRaw('DATE(created_at)')
            ->orderBy('date')
            ->pluck('count')
            ->toArray();

        $driverBookingsCurrent = DriverBooking::whereBetween('created_at', [$startDate, Carbon::now()])->count();
        $driverBookingsPrevious = DriverBooking::whereBetween('created_at', [$previousStartDate, $previousEndDate])->count();
        $driverBookingsChange = $driverBookingsCurrent - $driverBookingsPrevious;
        $driverBookingsTrendIcon = $driverBookingsChange > 0 ? 'heroicon-m-arrow-trending-up' : ($driverBookingsChange < 0 ? 'heroicon-m-arrow-trending-down' : 'heroicon-m-minus');
        $driverBookingsTrendColor = $driverBookingsChange > 0 ? 'success' : ($driverBookingsChange < 0 ? 'danger' : 'gray');
        $driverBookingsChart = DriverBooking::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->whereBetween('created_at', [$startDate, Carbon::now()])
            ->groupByRaw('DATE(created_at)')
            ->orderBy('date')
            ->pluck('count')
            ->toArray();

        return [
            Stat::make('Total Car Owners', $carOwnersCurrent)
                ->description(abs($carOwnersChange) . ' ' . ($carOwnersChange != 0 ? ($carOwnersChange > 0 ? 'increase' : 'decrease') : 'no change'))
                ->descriptionIcon($carOwnersTrendIcon)
                ->chart($carOwnersChart)
                ->color($carOwnersTrendColor),
            Stat::make('Total Drivers', $driversCurrent)
                ->description(abs($driversChange) . ' ' . ($driversChange != 0 ? ($driversChange > 0 ? 'increase' : 'decrease') : 'no change'))
                ->descriptionIcon($driversTrendIcon)
                ->chart($driversChart)
                ->color($driversTrendColor),
            Stat::make('Total Passengers', $passengersCurrent)
                ->description(abs($passengersChange) . ' ' . ($passengersChange != 0 ? ($passengersChange > 0 ? 'increase' : 'decrease') : 'no change'))
                ->descriptionIcon($passengersTrendIcon)
                ->chart($passengersChart)
                ->color($passengersTrendColor),
            Stat::make('Total Vehicles', $vehiclesCurrent)
                ->description(abs($vehiclesChange) . ' ' . ($vehiclesChange != 0 ? ($vehiclesChange > 0 ? 'increase' : 'decrease') : 'no change'))
                ->descriptionIcon($vehiclesTrendIcon)
                ->chart($vehiclesChart)
                ->color($vehiclesTrendColor),
            Stat::make('Total Car Bookings', $carBookingsCurrent)
                ->description(abs($carBookingsChange) . ' ' . ($carBookingsChange != 0 ? ($carBookingsChange > 0 ? 'increase' : 'decrease') : 'no change'))
                ->descriptionIcon($carBookingsTrendIcon)
                ->chart($carBookingsChart)
                ->color($carBookingsTrendColor),
            Stat::make('Total Driver Bookings', $driverBookingsCurrent)
                ->description(abs($driverBookingsChange) . ' ' . ($driverBookingsChange != 0 ? ($driverBookingsChange > 0 ? 'increase' : 'decrease') : 'no change'))
                ->descriptionIcon($driverBookingsTrendIcon)
                ->chart($driverBookingsChart)
                ->color($driverBookingsTrendColor),
        ];
    }

}
