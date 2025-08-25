<?php

namespace App\Filament\Resources\DriverReviewResource\Pages;

use App\Filament\Resources\DriverReviewResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDriverReviews extends ListRecords
{
    protected static string $resource = DriverReviewResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
