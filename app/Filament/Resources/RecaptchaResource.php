<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RecaptchaResource\Pages;
use App\Filament\Resources\RecaptchaResource\RelationManagers;
use App\Models\Recaptcha;
use Filament\Forms;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class RecaptchaResource extends Resource
{
    protected static ?string $model = Recaptcha::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Media Management';

    protected static ?string $navigationLabel = 'Recaptcha Configuration';
    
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
               Section::make('Recaptcha Configuration')
               ->columns(2)
               ->schema([
                 Forms\Components\TextInput::make('recaptcha_site_key')
                    ->maxLength(255)
                    ->default(null),
                Forms\Components\TextInput::make('recaptcha_secret_key')
                    ->maxLength(255)
                    ->default(null),
               ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('recaptcha_site_key')
                    ->searchable(),
                Tables\Columns\TextColumn::make('recaptcha_secret_key')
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
                Tables\Actions\ViewAction::make()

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
            'index' => Pages\ListRecaptchas::route('/'),
            'create' => Pages\CreateRecaptcha::route('/create'),
            'edit' => Pages\EditRecaptcha::route('/{record}/edit'),
        ];
    }
}
