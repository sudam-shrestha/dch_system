<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DriverBookingResource\Pages;
use App\Filament\Resources\DriverBookingResource\RelationManagers;
use App\Models\DriverBooking;
use Filament\Forms;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Table;
use Guava\FilamentClusters\Forms\Cluster;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DriverBookingResource extends Resource
{
    protected static ?string $model = DriverBooking::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationGroup = 'Booking Management';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'primary';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema(self::getDriverBookingFormSchema());
    }
    public static function getDriverBookingFormSchema(): array
    {
        return [
            Section::make('Driver Booking Details')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('driver_id')
                        ->required()
                        ->relationship('driver', 'name')
                        ->searchable()
                        ->preload()
                        ->createOptionForm(DriverResource::getDriverFormSchema()),
                    Forms\Components\Select::make('passenger_id')
                        ->required()
                        ->relationship('passenger', 'name')
                        ->searchable()
                        ->preload()
                        ->createOptionForm(PassengerResource::getPassengerFormSchema()),
                ]),
            Fieldset::make('Time and Location')
                ->columns(2)
                ->schema([
                    Forms\Components\DatePicker::make('date')
                        ->required()
                        ->columnSpanFull(),
                    Forms\Components\TimePicker::make('departure_time')
                        ->required(),
                    Forms\Components\TimePicker::make('finish_time')
                        ->required()
                        ->nullable()
                        ->helperText('Finish time is optional'),
                    Cluster::make([
                        TextInput::make('from')
                            ->placeholder('From')
                            ->label('From')->required(),
                        TextInput::make('to')
                            ->placeholder('To')
                            ->label('To')->required(),
                    ])->label('Source and Destination')->columnSpan(2),

                ]),


            Section::make('Payment Details')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('payment_type')
                        ->required()
                        ->options([
                            'cash' => 'Cash',
                            'online' => 'Online',
                        ]),
                    Forms\Components\Select::make('booking_type')
                        ->required()
                        ->options([
                            'one_way' => 'One Way',
                            'round_trip' => 'Round Trip',
                        ]),

                    Forms\Components\TextInput::make('amount')
                        ->required()
                        ->numeric(),
                    Forms\Components\Select::make('status')
                        ->required()
                        ->options([
                            'pending' => 'Pending',
                            'booked' => 'Booked',
                            'rejected' => 'Rejected',
                        ]),
                ])
        ];
    }

    public static function table(Table $table): Table
    {
        return $table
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

            ->filters([
                Tables\Filters\SelectFilter::make('driver_id')
                    ->relationship('driver', 'name')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('passenger_id')
                    ->relationship('passenger', 'name')
                    ->searchable()
                    ->preload(),
                Tables\Filters\Filter::make('date')
                    ->form([
                        Forms\Components\DatePicker::make('from_date'),
                        Forms\Components\DatePicker::make('to_date'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from_date'], fn($query, $date) => $query->whereDate('date', '>=', $date))
                            ->when($data['to_date'], fn($query, $date) => $query->whereDate('date', '<=', $date));
                    }),
                Tables\Filters\SelectFilter::make('from')
                    ->options(fn() => DriverBooking::pluck('from', 'from')->unique()->sort()->toArray()),
                Tables\Filters\SelectFilter::make('to')
                    ->options(fn() => DriverBooking::pluck('to', 'to')->unique()->sort()->toArray()),
                Tables\Filters\SelectFilter::make('payment_type')
                    ->options([
                        'cash' => 'Cash',
                        'online' => 'Online',
                    ]),
                Tables\Filters\SelectFilter::make('booking_type')
                    ->options([
                        'one_way' => 'One Way',
                        'round_trip' => 'Round Trip',
                    ]),
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'booked' => 'Booked',
                        'rejected' => 'Rejected',
                    ]),
            ], FiltersLayout::AboveContentCollapsible)
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Driver Booking deleted successfully'),
                    ),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDriverBookings::route('/'),
            'create' => Pages\CreateDriverBooking::route('/create'),
            'edit' => Pages\EditDriverBooking::route('/{record}/edit'),
            'view' => Pages\ViewDriverBooking::route('/{record}'),
        ];
    }
}
