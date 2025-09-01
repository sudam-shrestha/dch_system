<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\DriverBookingResource;
use App\Models\CarBooking;
use App\Models\Driver;
use App\Models\DriverBooking;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentDriverBookingTable extends BaseWidget
{
    protected static ?int $sort = 5;
    protected int | string | array $columnSpan = 'full';
    public function table(Table $table): Table
    {
        return $table
            ->query(DriverBooking::where('status', '!=', 'rejected')->latest())
            ->columns([
                Tables\Columns\TextColumn::make('driver.name')
                    ->searchable()
                    ->sortable()
                    ->icon('heroicon-o-identification'),
                Tables\Columns\TextColumn::make('passenger.name')
                    ->searchable()
                    ->sortable()
                    ->icon('heroicon-o-user'),
                Tables\Columns\TextColumn::make('date')
                    ->date()
                    ->sortable()
                    ->icon('heroicon-o-calendar'),
                Tables\Columns\TextColumn::make('departure_time')
                    ->icon('heroicon-o-clock'),
                Tables\Columns\TextColumn::make('finish_time')
                    ->icon('heroicon-o-stop'),
                Tables\Columns\TextColumn::make('from')
                    ->searchable()
                    ->icon('heroicon-o-map-pin'),
                Tables\Columns\TextColumn::make('to')
                    ->searchable()
                    ->icon('heroicon-o-flag'),
                Tables\Columns\TextColumn::make('payment_type')
                    ->searchable()
                    ->icon(fn(string $state): string => match ($state) {
                        'online' => 'heroicon-o-credit-card',
                        'cash' => 'heroicon-o-banknotes',
                        default => 'heroicon-o-question-mark-circle',
                    })
                    ->color(fn(string $state): string => match ($state) {
                        'online' => 'blue',
                        'cash' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'online' => 'Online',
                        'cash' => 'Cash',
                        default => ucfirst(str_replace('_', ' ', $state)),
                    }),
                Tables\Columns\TextColumn::make('booking_type')
                    ->searchable()
                    ->sortable()
                    ->icon(fn(string $state): string => match ($state) {
                        'round_trip' => 'heroicon-o-check-circle',
                        'one_way' => 'heroicon-o-clock',
                        default => 'heroicon-o-question-mark-circle',
                    })
                    ->color(fn(string $state): string => match ($state) {
                        'round_trip' => 'success',
                        'one_way' => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'round_trip' => 'Round Trip',
                        'one_way' => 'One Way',
                        default => ucfirst(str_replace('_', ' ', $state)),
                    }),
                Tables\Columns\TextColumn::make('amount')
                    ->numeric()
                    ->sortable()
                    ->icon('heroicon-o-currency-rupee'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->icon(fn(string $state): string => match ($state) {
                        'booked' => 'heroicon-o-check-circle',
                        'rejected' => 'heroicon-o-x-circle',
                        'pending' => 'heroicon-o-clock',
                        default => 'heroicon-o-question-mark-circle',
                    })
                    ->color(fn(string $state): string => match ($state) {
                        'booked' => 'success',
                        'rejected' => 'danger',
                        'pending' => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'booked' => 'Booked',
                        'rejected' => 'Rejected',
                        'pending' => 'Pending',
                        default => ucfirst(str_replace('_', ' ', $state)),
                    })
                    ->searchable(),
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

            ->defaultSort('created_at', 'desc')
            ->actions([
                Action::make('edit')
                ->icon('heroicon-o-pencil')
                ->url(function($record){
                    return DriverBookingResource::getUrl('edit', ['record'=>$record->id]);
                })
                ,
                Action::make('view')
                ->icon('heroicon-o-eye')
                ->url(function($record){
                    return DriverBookingResource::getUrl('view', ['record'=>$record->id]);
                })
            ]);
    }
}
