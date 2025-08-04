<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GoogleSettingResource\Pages;
use App\Filament\Resources\GoogleSettingResource\RelationManagers;
use App\Models\GoogleSetting;
use Filament\Forms;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class GoogleSettingResource extends Resource
{
    protected static ?string $model = GoogleSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Media Management';

    protected static ?string $navigationLabel = 'Google Configuration';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'primary';
    }
    public static function canCreate(): bool
    {
        return static::getModel()::count() < 1;
    }
 

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
               Section::make('Google Details')
                ->columns(2)
                ->schema(self::getGoogleFormSchema())
            ]);
    }
    public static function getGoogleFormSchema(): array
    {
        return [
            Forms\Components\TextInput::make('google_client_id')
                ->required()
                ->maxLength(255),
            Forms\Components\TextInput::make('google_client_secret')
                ->required()
                ->maxLength(255),
            Forms\Components\TextInput::make('google_redirect_url')
                ->required()
                ->maxLength(255),
        ];
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('google_client_id')
                    ->searchable(),
                Tables\Columns\TextColumn::make('google_client_secret')
                    ->searchable(),
                Tables\Columns\TextColumn::make('google_redirect_url')
                    ->searchable(),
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
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListGoogleSettings::route('/'),
            'create' => Pages\CreateGoogleSetting::route('/create'),
            'edit' => Pages\EditGoogleSetting::route('/{record}/edit'),
        ];
    }
}
