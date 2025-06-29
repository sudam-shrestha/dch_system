<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VehicleResource\Pages;
use App\Filament\Resources\VehicleResource\RelationManagers\VechileTypeRelationManager;
use App\Filament\Resources\VehicleResource\RelationManagers\VehicleTypeRelationManager;
use App\Models\Vehicle;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Section as FormSection;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Support\Enums\MaxWidth;
use Filament\Tables;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class VehicleResource extends Resource
{
    protected static ?string $model = Vehicle::class;

    protected static ?string $navigationGroup = 'Vehicle Management';

    protected static ?string $navigationIcon = 'heroicon-o-truck';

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
        // Use the shared schema for the main form
        return $form->schema(self::getVehicleFormSchema());
    }
    public static function getVehicleFormSchema(): array
    {
        return [
            FormSection::make('Vehicle Details')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('short_description')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\Select::make('car_owner_id')
                        ->relationship('carOwner', 'name')
                        ->preload()
                        ->searchable()
                        ->createOptionForm(CarOwnerResource::getCarOwnerFormSchema()), 
                    
                    Forms\Components\Select::make('vehicle_type_id')
                        ->relationship('vehicleType', 'name')
                        ->preload()
                        ->searchable()
                        ->createOptionForm([
                            Forms\Components\TextInput::make('name')
                                ->required()
                                ->maxLength(255),
                        ]),
                    Forms\Components\RichEditor::make('description')
                        ->required()
                        ->columnSpanFull(),
                    Forms\Components\TextInput::make('seat')
                        ->required()
                        ->numeric(),
                    Forms\Components\Select::make('transmission')
                        ->required()
                        ->options([
                            'Automatic' => 'Automatic',
                            'Manual' => 'Manual'
                        ]),
                    Forms\Components\TextInput::make('wheel_drive')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('rating')
                        ->required()
                         ->step(0.1)
                         ->numeric(),
                Forms\Components\Select::make('status')
                ->options([
                    'active' => 'Active',
                    'inactive' => 'Inactive',
                  
                ])
                ->required(),
            
                    Forms\Components\FileUpload::make('pictures')
                        ->required()
                        ->multiple()
                        ->reorderable()
                        ->directory('vehicles-pictures')
                        ->columnSpanFull(),
                ])
        ];
    }
    public static function table(Table $table): Table
    {
       return $table
        ->columns([
        Tables\Columns\ImageColumn::make('pictures.0')
            ->label('Picture')
            ->width(100)
            ->height(100)
            ->extraAttributes(['class' => 'rounded-lg']),
        Tables\Columns\TextColumn::make('name')
            ->searchable()
            ->icon('heroicon-o-identification'),
        Tables\Columns\TextColumn::make('carOwner.name')
            ->sortable()
            ->searchable()
            ->icon('heroicon-o-user-group'),
        Tables\Columns\TextColumn::make('vehicleType.name')
            ->sortable()
            ->searchable()
            ->icon('heroicon-o-truck'),
        Tables\Columns\TextColumn::make('seat')
            ->numeric()
            ->sortable()
            ->searchable()
            ->icon('heroicon-o-clipboard-document-list'),
        Tables\Columns\TextColumn::make('transmission')
            ->searchable()
            ->badge()
            ->icon(fn(string $state): string => match (strtolower($state)) {
                'automatic' => 'heroicon-o-cog',
                'manual' => 'heroicon-o-wrench',
                default => 'heroicon-o-question-mark-circle',
            })
            ->color(fn(string $state): string => match (strtolower($state)) {
                'automatic' => 'success',
                'manual' => 'info',
                default => 'gray',
            })
            ->formatStateUsing(fn(string $state): string => match (strtolower($state)) {
                'automatic' => 'Automatic',
                'manual' => 'Manual',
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

            ->filters([
                SelectFilter::make('vehicle_type_id')
                    ->label('Vehicle Type')
                    ->relationship('vehicleType', 'name')
                    ->multiple()
                    ->preload()
                    ->searchable(),
                SelectFilter::make('transmission')
                    ->options([
                        'Automatic' => 'Automatic',
                        'Manual' => 'Manual',
                    ]),
                Filter::make('seat_count')
                    ->label('Number of Seats')
                    ->form([
                        Forms\Components\TextInput::make('seats_from')->numeric()->placeholder('Min'),
                        Forms\Components\TextInput::make('seats_to')->numeric()->placeholder('Max'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['seats_from'],
                                fn(Builder $query, $count): Builder => $query->where('seat', '>=', $count),
                            )
                            ->when(
                                $data['seats_to'],
                                fn(Builder $query, $count): Builder => $query->where('seat', '<=', $count),
                            );
                    })
                    ->indicateUsing(function (array $data): ?string {
                        if (! $data['seats_from'] && ! $data['seats_to']) {
                            return null;
                        }

                        $indicators = [];
                        if ($data['seats_from']) {
                            $indicators[] = 'From ' . $data['seats_from'];
                        }
                        if ($data['seats_to']) {
                            $indicators[] = 'To ' . $data['seats_to'];
                        }

                        return 'Seats: ' . implode(' ', $indicators);
                    }),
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
                ],layout: FiltersLayout::AboveContentCollapsible)
              
            ->actions([
                // Configure the ViewAction
                Tables\Actions\ViewAction::make(),
                    
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
           VehicleTypeRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVehicles::route('/'),
            'create' => Pages\CreateVehicle::route('/create'),
            'edit' => Pages\EditVehicle::route('/{record}/edit'),
        ];
    }
}
