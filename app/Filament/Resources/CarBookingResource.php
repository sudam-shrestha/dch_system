<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CarBookingResource\Pages;
use App\Filament\Resources\CarBookingResource\RelationManagers;
use App\Models\CarBooking;
use Filament\Forms;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Support\Enums\MaxWidth;
use Filament\Tables;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CarBookingResource extends Resource
{
    protected static ?string $model = CarBooking::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationGroup = 'Booking Management';
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'booked')->count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema(self::getCarBookingFormSchema());
    }
    public static function getCarBookingFormSchema()
    {
        return [
                Section::make('Vehicle & Passenger Details')

                    ->schema([
                        Forms\Components\Select::make('passenger_id')
                            ->relationship('passenger', 'name')
                            ->createOptionForm(PassengerResource::getPassengerFormSchema())
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\Select::make('car_owner_id')
                            ->relationship('car_owner', 'name')
                            ->createOptionForm(CarOwnerResource::getCarOwnerFormSchema())
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\Select::make('vehicle_type_id')
                            ->relationship('vehicle_type', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->createOptionForm(VehicleTypeResource::getVehicleTypeFormSchema()),
                        Forms\Components\Select::make('vehicle_id')
                            ->relationship('vehicle', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->createOptionForm(VehicleResource::getVehicleFormSchema()),
                        Forms\Components\TextInput::make('passenger_count')
                            ->required()
                            ->numeric(),
                        Forms\Components\TextInput::make('bag_luggage_count')
                            ->required()
                            ->numeric(),
                    ])
                    ->columns(2),

                Fieldset::make('Time and Location')
                    ->schema([
                        Forms\Components\TextInput::make('from')
                            ->label('Source')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('to')
                            ->label('Destination')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\DatePicker::make('date')
                            ->required(),
                        Forms\Components\DateTimePicker::make('departure_time')
                            ->withoutDate()
                            ->required(),
                        // ...

                    ])
                    ->columns(2),

               Section::make('Payment Details')
               ->columns(2)
                    ->schema([
                    Forms\Components\TextInput::make('final_amount')
                    ->required()
                    ->numeric(),
                Forms\Components\Select::make('payment_type')
                    ->options([
                        'online' => 'Online',
                        'cash' => 'Cash'
                    ])
                    ->required(),
                Forms\Components\Select::make('status')
                    ->required()
                    ->options([
                        'pending'=>'Pending',
                        'booked'=>'Booked',
                        'rejected'=>'Rejected'
                    ])
                    ->default('pending')
               ])
            ];
    }
    public static function table(Table $table): Table
    {
 return $table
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
        Tables\Columns\SelectColumn::make('status')
            ->options([
                
                'pending' => 'Pending',
                'booked' => 'Booked',
                'rejected' => 'Rejected'
            ]),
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
        // Tables\Columns\TextColumn::make('status')
        //     ->sortable()
        //     ->searchable()
        //     ->badge()
        //     ->icon(fn (string $state): string => match ($state) {
        //         'pending' => 'heroicon-o-clock',
        //         'booked' => 'heroicon-o-check-circle',
        //         'rejected' => 'heroicon-o-x-circle',
        //         default => 'heroicon-o-question-mark-circle',
        //     })
        //     ->color(fn (string $state): string => match ($state) {
        //         'pending' => 'warning',
        //         'booked' => 'success',
        //         'rejected' => 'danger',
        //         default => 'gray',
        //     })
        //     ->formatStateUsing(fn (string $state): string => match ($state) {
        //         'pending' => 'Pending',
        //         'booked' => 'Booked',
        //         'rejected' => 'Rejected',
        //         default => ucfirst(str_replace('_', ' ', $state)),
        //     }),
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
            Tables\Filters\SelectFilter::make('passenger_id')
                ->relationship('passenger', 'name')
                ->searchable()
                ->preload()
                ->label('Passenger'),
            Tables\Filters\SelectFilter::make('car_owner_id')
                ->relationship('car_owner', 'name')
                ->searchable()
                ->preload()
                ->label('Car Owner'),
            Tables\Filters\SelectFilter::make('vehicle_type_id')
                ->relationship('vehicle_type', 'name')
                ->searchable()
                ->preload()
                ->label('Vehicle Type'),
            Tables\Filters\Filter::make('date')
                ->form([
                    Forms\Components\DatePicker::make('date_from')
                        ->label('Date From'),
                    Forms\Components\DatePicker::make('date_until')
                        ->label('Date Until'),
                ])
                ->query(function (Builder $query, array $data): Builder {
                    return $query
                        ->when(
                            $data['date_from'],
                            fn (Builder $query, $date): Builder => $query->whereDate('date', '>=', $date)
                        )
                        ->when(
                            $data['date_until'],
                            fn (Builder $query, $date): Builder => $query->whereDate('date', '<=', $date)
                        );
                })
                ->indicateUsing(function (array $data): array {
                    $indicators = [];
                    if ($data['date_from']) {
                        $indicators[] = 'Date from ' . \Carbon\Carbon::parse($data['date_from'])->toFormattedDateString();
                    }
                    if ($data['date_until']) {
                        $indicators[] = 'Date until ' . \Carbon\Carbon::parse($data['date_until'])->toFormattedDateString();
                    }
                    return $indicators;
                }),
            Tables\Filters\SelectFilter::make('from')
                ->options(fn() => CarBooking::pluck('from', 'from')->unique()->sort()->toArray())
                ->label('Source'),
            Tables\Filters\SelectFilter::make('to')
                ->options(fn() => CarBooking::pluck('to', 'to')->unique()->sort()->toArray())
                ->label('Destination'),
            Tables\Filters\SelectFilter::make('payment_type')
                ->options([
                    'online' => 'Online',
                    'cash' => 'Cash',
                ])
                ->label('Payment Type'),
            Tables\Filters\SelectFilter::make('status')
                ->options([
                    'pending' => 'Pending',
                    'booked' => 'Booked',
                    'rejected' => 'Rejected',
                ])
                ->label('Status'),
            Tables\Filters\Filter::make('search')
                ->form([
                    Forms\Components\TextInput::make('search')
                        ->label('Search')
                        ->placeholder('Search source or destination'),
                ])
                ->query(function (Builder $query, array $data): Builder {
                    return $query->when(
                        $data['search'],
                        fn (Builder $query, $search): Builder => $query->where(function ($query) use ($search) {
                            $query->where('from', 'like', "%{$search}%")
                                ->orWhere('to', 'like', "%{$search}%");
                        })
                    );
                }),
        ], layout: FiltersLayout::AboveContentCollapsible)
        
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Car booking deleted successfully'),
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
            'index' => Pages\ListCarBookings::route('/'),
            'create' => Pages\CreateCarBooking::route('/create'),
            'view' => Pages\ViewCarBooking::route('/{record}'),
            'edit' => Pages\EditCarBooking::route('/{record}/edit'),
        ];
    }
}
