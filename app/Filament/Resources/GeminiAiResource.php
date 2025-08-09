<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GeminiAiResource\Pages;
use App\Filament\Resources\GeminiAiResource\RelationManagers;
use App\Models\GeminiAi;
use Filament\Forms;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class GeminiAiResource extends Resource
{
    protected static ?string $model = GeminiAi::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Media Management';

    protected static ?string $navigationLabel = 'Gemini AI Configuration';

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
               Section::make('Gemini AI Details')
               ->columns(2)
               ->schema(self::getGeminiFormSchema())
            ]);
    }
    public static function getGeminiFormSchema()
    {
        return [
            Forms\Components\TextInput::make('gemini_api_key')
                    ->maxLength(255)
                    ->required(),
                Forms\Components\TextInput::make('gemini_base_url')
                    ->maxLength(255)
                    ->default(null),
                Forms\Components\TextInput::make('request_timeout')
                    ->nullable()
                    ->maxLength(255)
                    ->default(30),
        ];
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('gemini_api_key')
                    ->searchable(),
                Tables\Columns\TextColumn::make('gemini_base_url')
                    ->searchable(),
                Tables\Columns\TextColumn::make('request_timeout')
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
            'index' => Pages\ListGeminiAis::route('/'),
            'create' => Pages\CreateGeminiAi::route('/create'),
            'edit' => Pages\EditGeminiAi::route('/{record}/edit'),
        ];
    }
}
