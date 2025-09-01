<?php

namespace App\Filament\Widgets;

use App\Models\DriverBooking;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class RecentDriverBooking extends ChartWidget
{
    protected static ?int $sort = 3;

    protected static ?string $heading = 'Recent Driver Bookings';

    protected function getData(): array
    {
        $startDate = Carbon::now()->subDays(7);
        $bookings = DriverBooking::whereBetween('created_at', [$startDate, Carbon::now()])
            ->orderBy('created_at')
             ->where('status', '!=', 'rejected')
            ->get();

        $labels = $bookings->pluck('created_at')->map(function ($time) {
            return Carbon::parse($time)->format('Y-m-d H:i');
        })->toArray();
        $counts = array_fill(0, $bookings->count(), 1); // One bar per transaction, count = 1

        // Expanded color palette for each transaction
        $baseColors = [
            '#4CAF50', '#FF9800', '#9C27B0', '#2196F3', '#F44336', '#3F51B5', '#8BC34A',
            '#E91E63', '#9E9E9E', '#607D8B', '#FFEB3B', '#795548', '#00BCD4', '#CDDC39'
        ];
        $backgroundColors = [];
        if ($bookings->count() > 0) {
        foreach (range(0, $bookings->count() - 1) as $index) {
            $backgroundColors[] = $baseColors[$index % count($baseColors)];
        }
    }

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Driver Bookings',
                    'data' => $counts,
                    'backgroundColor' => $backgroundColors,
                    'borderColor' => '#ffffff',
                    'borderWidth' => 1,
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'pie'; 
    }
}