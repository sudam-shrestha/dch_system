<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\CarBookingResource;
use App\Models\CarBooking;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentCarBookingTable extends BaseWidget
{
     protected static ?int $sort = 4;
    

protected int | string | array $columnSpan = 'full';

     protected static ?string $title = 'Recent Car Bookings';
    public function table(Table $table): Table
    {
        return $table
            ->query(
                CarBooking::where('status', '!=', 'rejected')->latest()
            )
          ->columns([
        Tables\Columns\TextColumn::make('passenger.name')
            ->searchable()
            ->sortable()
            ->icon('heroicon-o-user'),
        Tables\Columns\TextColumn::make('car_owner.name')
            ->searchable()
            ->sortable()
            ->icon('heroicon-o-user-group'),
        Tables\Columns\TextColumn::make('date')
            ->date()
            ->sortable()
            ->icon('heroicon-o-calendar'),
        Tables\Columns\TextColumn::make('departure_time')
            ->icon('heroicon-o-clock'),
        Tables\Columns\TextColumn::make('from')
            ->searchable()
            ->icon('heroicon-o-map-pin'),
        Tables\Columns\TextColumn::make('to')
            ->searchable()
            ->icon('heroicon-o-flag'),
        Tables\Columns\TextColumn::make('estimated_amount')
            ->numeric()
            ->sortable()
            ->icon('heroicon-o-currency-rupee'),
        Tables\Columns\TextColumn::make('vehicle_type.name')
            ->searchable()
            ->sortable()
            ->icon('heroicon-o-truck'),
        Tables\Columns\TextColumn::make('passenger_count')
            ->numeric()
            ->sortable()
            ->icon('heroicon-o-user-group'),
        Tables\Columns\TextColumn::make('bag_luggage_count')
            ->numeric()
            ->sortable()
            ->icon('heroicon-o-briefcase'),
        Tables\Columns\TextColumn::make('final_amount')
            ->numeric()
            ->sortable()
            ->icon('heroicon-o-currency-rupee'),
        Tables\Columns\TextColumn::make('payment_type')
            ->searchable()
            ->icon(fn (string $state): string => match ($state) {
                'online' => 'heroicon-o-credit-card',
                'cash' => 'heroicon-o-banknotes',
                default => 'heroicon-o-question-mark-circle',
            })
            ->color(fn (string $state): string => match ($state) {
                'online' => 'blue',
                'cash' => 'gray',
                default => 'gray',
            })
            ->formatStateUsing(fn (string $state): string => match ($state) {
                'online' => 'Online',
                'cash' => 'Cash',
                default => ucfirst(str_replace('_', ' ', $state)),
            }),
        Tables\Columns\TextColumn::make('status')
            ->sortable()
            ->searchable()
            ->badge()
            ->icon(fn (string $state): string => match ($state) {
                'pending' => 'heroicon-o-clock',
                'booked' => 'heroicon-o-check-circle',
                'rejected' => 'heroicon-o-x-circle',
                default => 'heroicon-o-question-mark-circle',
            })
            ->color(fn (string $state): string => match ($state) {
                'pending' => 'warning',
                'booked' => 'success',
                'rejected' => 'danger',
                default => 'gray',
            })
            ->formatStateUsing(fn (string $state): string => match ($state) {
                'pending' => 'Pending',
                'booked' => 'Booked',
                'rejected' => 'Rejected',
                default => ucfirst(str_replace('_', ' ', $state)),
            }),
        Tables\Columns\TextColumn::make('created_at')
            ->dateTime()
            ->sortable()
            ->toggleable(isToggledHiddenByDefault: true)
            ->icon('heroicon-o-calendar'),
        Tables\Columns\TextColumn::make('updated_at')
            ->dateTime()
            ->sortable()
            ->toggleable(isToggledHiddenByDefault: true)
            ->icon('heroicon-o-refresh'),
        ])
          ->actions([
               Action::make('edit')
               ->icon('heroicon-o-pencil')
                ->url(function($record){
                    return CarBookingResource::getUrl('edit', ['record'=>$record->id]);
                }),
                Action::make('view')
                ->icon('heroicon-o-eye')
                ->url(function($record){
                    return CarBookingResource::getUrl('view', ['record'=>$record->id]);
                })
               
            ]);
 
    }
}
