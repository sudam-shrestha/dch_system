<?php

namespace App\Filament\Resources\VehicleReviewResource\Pages;

use App\Filament\Resources\VehicleReviewResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListVehicleReviews extends ListRecords
{
    protected static string $resource = VehicleReviewResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
