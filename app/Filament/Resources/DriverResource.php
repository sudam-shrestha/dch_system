<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DriverResource\Pages;
use App\Filament\Resources\DriverResource\RelationManagers;

use App\Filament\Resources\DriverResource\RelationManagers\DriverAvailabilitiesRelationManager;
use App\Filament\Resources\DriverResource\RelationManagers\DriverBookingsRelationManager;
use App\Models\Driver;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Support\Enums\MaxWidth;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DriverResource extends Resource
{
    protected static ?string $model = Driver::class;

    protected static ?string $navigationGroup = 'Driver Management';

    protected static ?string $navigationIcon = 'heroicon-o-identification';

    protected static ?string $recordTitleAttribute = 'name';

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
            ->schema([
                Section::make('Driver Details')
                    ->columns(2)
                    ->schema(self::getDriverFormSchema())
            ]);
    }
    public static function getDriverFormSchema(): array
    {
        return [
            Forms\Components\TextInput::make('name')
                ->reactive()
                ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state)))
                ->required()
                ->maxLength(255)
               ,

                Forms\Components\TextInput::make('slug')
                ->required()
                ->disabled()
                ->dehydrated()
                ->maxLength(255)
                ,
   
            Forms\Components\TextInput::make('email')
                ->email()
                ->required()
                ->maxLength(255),
            Forms\Components\TextInput::make('phone')
                ->tel()
                ->required()
                ->maxLength(255),
            Forms\Components\TextInput::make('address')
                ->required()
                ->maxLength(255),
                Forms\Components\Select::make('vehicle_type_id')
                ->label('Vehicle that driver drives')
                ->required()
                        ->relationship('vehicleType', 'name')
                        ->preload()
                        ->searchable()
                        ->createOptionForm([
                            Forms\Components\TextInput::make('name')
                                ->required()
                                ->maxLength(255),
                        ]),
            Forms\Components\FileUpload::make('driving_licence')
                ->required()
                ->image()
                ->multiple()
                ->maxSize(1024)
                ->directory('drivers-licences')
                ->columnSpanFull(),
            Forms\Components\FileUpload::make('profile_picture')
                ->directory('drivers-profile')
                ->maxSize(1024)
                ->default(null)
                ->columnSpanFull(),
            Forms\Components\TextInput::make('experience')
                ->required()
                ->maxLength(255)
                ->numeric(),
            Forms\Components\TextInput::make('age')
                ->required()
                ->maxLength(255)
                ->numeric(),
            Forms\Components\Select::make('status')
                ->options([
                    'active' => 'Active',
                    'inactive' => 'Inactive',
                    'on_leave' => 'On Leave',
                ])
                ->required(),
            Forms\Components\TextInput::make('rating')
                ->step(0.1)
                ->required()
                ->numeric()
                ->default(0),
            Forms\Components\TextInput::make('price')
                ->required()
                ->numeric()
              
                ->minValue(500)
                ->maxValue(2000),
            Forms\Components\Select::make('language')
                ->options([
                    'English' => 'English',
                    'Nepali' => 'Nepali',
                    'Hindi' => 'Hindi',

            ])
            ->multiple()
                ->required()
                ->searchable(),
       
            Forms\Components\Toggle::make('due')
                ->required(),
        ];
    }

    public static function table(Table $table): Table
    {
        return $table
           ->columns([
        Tables\Columns\ImageColumn::make('driving_licence.0')
            ->width(100)
            ->height(100)
            ->extraAttributes(['class' => 'rounded-lg'])
            ,
        Tables\Columns\ImageColumn::make('profile_picture')
            ->circular(),
        Tables\Columns\TextColumn::make('name')
            ->searchable()
            ->icon('heroicon-o-identification'),
        Tables\Columns\TextColumn::make('email')
            ->searchable()
            ->icon('heroicon-o-envelope'),
        Tables\Columns\TextColumn::make('phone')
            ->searchable()
            ->icon('heroicon-o-phone'),
        Tables\Columns\TextColumn::make('address')
            ->searchable()
            ->toggleable(isToggledHiddenByDefault: true)
            ->icon('heroicon-o-map'),
        Tables\Columns\TextColumn::make('experience')
            ->searchable()
            ->suffix(' years')
            ->sortable()
            ->icon('heroicon-o-trophy'),
        Tables\Columns\TextColumn::make('rating')
            ->searchable()
            ->sortable()
            ->icon('heroicon-o-star'),
        Tables\Columns\TextColumn::make('vehicleType.name')
          ->searchable()
            ->sortable()
            ->icon('heroicon-o-truck'),
        Tables\Columns\TextColumn::make('price')
            ->searchable()
            ->sortable()
            ->icon('heroicon-o-currency-dollar'),
        Tables\Columns\TextColumn::make('age')
            ->searchable()
            ->sortable()
            ->icon('heroicon-o-calendar'),
        Tables\Columns\SelectColumn::make('status')->options([
            'active' => 'Active',
            'inactive' => 'Inactive',
            'on_leave' => 'On Leave',
        ])->searchable()->sortable(),
       
        Tables\Columns\ToggleColumn::make('due')
            ->onIcon('heroicon-o-check-circle') 
            ->offIcon('heroicon-o-x-circle')
            ->onColor('primary') 
            ->offColor('gray') 
            ->sortable(),
        Tables\Columns\IconColumn::make('driver_availabilities.availability')
            ->label('Available')
            ->boolean()
            ->trueIcon('heroicon-o-check-circle') 
            ->falseIcon('heroicon-o-x-circle') 
            ->trueColor('success') 
            ->falseColor('danger'),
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
                SelectFilter::make('status')
                    ->options([
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                        'on_leave' => 'On Leave',
                    ]),
                TernaryFilter::make('due')
                    ->label('Payment Due')
                    ->boolean()
                    ->trueLabel('Has Due Payments')
                    ->falseLabel('No Due Payments'),
                TernaryFilter::make('availability')
                    ->label('Availability')
                    ->boolean()
                    ->trueLabel('Available')
                    ->falseLabel('Unavailable')
                    ->queries(
                        true: fn(Builder $query) => $query->whereHas('driver_availabilities', fn(Builder $q) => $q->where('availability', true)),
                        false: fn(Builder $query) => $query->whereDoesntHave('driver_availabilities', fn(Builder $q) => $q->where('availability', true)),
                    ),
                Filter::make('created_at')
                    ->form([
                        DatePicker::make('created_from'),
                        DatePicker::make('created_until'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    })
            ], layout: FiltersLayout::AboveContentCollapsible)
            ->filtersFormWidth(MaxWidth::Medium)
            ->actions([

                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Driver deleted successfully'),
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
          DriverAvailabilitiesRelationManager::class,
           DriverBookingsRelationManager::class
         
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDrivers::route('/'),
            'create' => Pages\CreateDriver::route('/create'),
            'edit' => Pages\EditDriver::route('/{record}/edit'),
        ];
    }
}
