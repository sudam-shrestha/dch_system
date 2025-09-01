<?php

namespace App\Filament\Resources\VehicleReviewResource\Pages;

use App\Filament\Resources\VehicleReviewResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditVehicleReview extends EditRecord
{
    protected static string $resource = VehicleReviewResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
