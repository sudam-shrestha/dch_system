<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VehicleResource\Pages;
use App\Models\Vehicle;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Section as FormSection;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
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
        return $form->schema(self::getVechicleFormSchema());
    }
    public static function getVechicleFormSchema(): array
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
                        ->createOptionForm(CarOwnerResource::getCarOwnerSchema()), // Reusing for consistency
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
                    ->height(100),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('carOwner.name')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('vehicleType.name')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('seat')
                    ->numeric()
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('transmission')
                    ->searchable()
                    ->badge()
                    ->color(fn(string $state): string => match (strtolower($state)) {
                        'automatic' => 'success',
                        'manual' => 'info',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
            ])
            ->actions([
                // Configure the ViewAction
                Tables\Actions\ViewAction::make()
                    ->form(array_map(fn($component) => $component->disabled(), self::getFormSchema())),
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
