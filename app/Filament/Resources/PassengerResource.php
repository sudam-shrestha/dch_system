<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PassengerResource\Pages;
use App\Filament\Resources\PassengerResource\RelationManagers;
use App\Filament\Resources\PassengerResource\RelationManagers\CarBookingsRelationManager;
use App\Filament\Resources\PassengerResource\RelationManagers\DriverBookingsRelationManager;
use App\Models\CarBooking;
use App\Models\Passenger;
use Filament\Forms;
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

class PassengerResource extends Resource
{
    protected static ?string $model = Passenger::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-plus';
     protected static ?string $navigationGroup = 'User Management';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'request')->count();
    }
    public static function getNavigationBadgeColor(): ?string
    {
        return static::getModel()::where('status', 'request')->count() > 0 ? 'warning' : 'primary';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Passenger Details')
                    ->columns(2)
                    ->schema(self::getPassengerFormSchema())
            ]);
    }
    public static function getPassengerFormSchema(): array
    {
        return [
            Forms\Components\TextInput::make('email')
                ->email()
                ->required()
                ->maxLength(255),
            Forms\Components\TextInput::make('name')
                ->required()
                ->maxLength(255),
            Forms\Components\TextInput::make('phone')
                ->tel()
                ->required()
                ->maxLength(255),
            Forms\Components\TextInput::make('from')
                ->required()
                ->maxLength(255),
            Forms\Components\TextInput::make('to')
                ->required()
                ->maxLength(255),
            Forms\Components\Textarea::make('message')
                ->required()
                ->columnSpanFull(),
            Forms\Components\Select::make('booking_type')
                ->required()
                ->options([
                    'car'=>'Car',
                    'driver'=>'Driver',
                ]),

            Forms\Components\TextInput::make('no_of_passenger')
                ->numeric()
                ->default(null),
            Forms\Components\Select::make('status')
                ->required()
                ->options([
                    'request' => 'Request',
                    'rejected' => 'Rejected',
                ])
                ->default('request'),
        ];
    }

    public static function table(Table $table): Table
    {
        return $table
           
    ->columns([
        Tables\Columns\TextColumn::make('name')
            ->searchable()
            ->icon('heroicon-o-user'),
        Tables\Columns\TextColumn::make('phone')
            ->searchable()
            ->icon('heroicon-o-phone'),
        Tables\Columns\TextColumn::make('from')
            ->searchable()
            ->icon('heroicon-o-map-pin'),
        Tables\Columns\TextColumn::make('to')
            ->searchable()
            ->icon('heroicon-o-flag'),
        Tables\Columns\TextColumn::make('no_of_passenger')
            ->numeric()
            ->sortable()
            ->icon('heroicon-o-user-group'),
        Tables\Columns\TextColumn::make('booking_type')
            ->searchable()
            ->sortable()
            ->badge()
            ->icon(fn(string $state): string => match ($state) {
                'car' => 'heroicon-o-truck',
                'driver' => 'heroicon-o-user',
                default => 'heroicon-o-question-mark-circle',
            })
            ->color(fn(string $state): string => match ($state) {
                'car' => 'success',
                'driver' => 'warning',
                default => 'gray',
            })
            ->formatStateUsing(fn(string $state): string => match ($state) {
                'car' => 'Car',
                'driver' => 'Driver',
                default => ucfirst(str_replace('_', ' ', $state)),
            }),
        Tables\Columns\TextColumn::make('status')
            ->searchable()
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
            ->sortable(),
        Tables\Columns\TextColumn::make('email')
            ->searchable()
            ->icon('heroicon-o-envelope'),
        Tables\Columns\SelectColumn::make('status')
            ->searchable()
            ->options([
                'request' => 'Request',
                'rejected' => 'Rejected',
            ]),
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
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'request' => 'Request',
                        'rejected' => 'Rejected',
                    ])
                    ->label('Status'),
                Tables\Filters\SelectFilter::make('booking_type')
                    ->options([
                        'car'=>'Car',
                        'driver'=>'Driver',
                    ])->label('Booking Type'),
                   
             
            
            
                Tables\Filters\Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('created_from')
                            ->label('Created From'),
                        Forms\Components\DatePicker::make('created_until')
                            ->label('Created Until'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date)
                            )
                            ->when(
                                $data['created_until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date)
                            );
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['created_from']) {
                            $indicators[] = 'Created from ' . \Carbon\Carbon::parse($data['created_from'])->toFormattedDateString();
                        }
                        if ($data['created_until']) {
                            $indicators[] = 'Created until ' . \Carbon\Carbon::parse($data['created_until'])->toFormattedDateString();
                        }
                        return $indicators;
                    }),
               
                ])
              
                 
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Passenger deleted successfully'),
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
            CarBookingsRelationManager::class,
            DriverBookingsRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPassengers::route('/'),
            'create' => Pages\CreatePassenger::route('/create'),
            // 'view' => Pages\ViewPassenger::route('/{record}'),
            'edit' => Pages\EditPassenger::route('/{record}/edit'),
        ];
    }
}
