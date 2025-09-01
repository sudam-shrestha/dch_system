<?php

namespace App\Filament\Resources\DriverBookingResource\Pages;

use App\Filament\Resources\DriverBookingResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewDriverBooking extends ViewRecord
{
    protected static string $resource = DriverBookingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
