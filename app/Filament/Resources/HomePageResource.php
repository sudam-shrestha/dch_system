<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HomePageResource\Pages;
use App\Filament\Resources\HomePageResource\RelationManagers;
use App\Models\HomePage;
use Filament\Forms;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class HomePageResource extends Resource
{
    protected static ?string $model = HomePage::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    
    protected static ?string $navigationGroup = 'Page Management';
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'primary';
    }
    /**
     * Determine if the resource can be created.
     *
     * @return bool
     */
    public static function canCreate(): bool
    {
        // Only allow one home page to be created
        return static::getModel()::count() < 1;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
               Section::make('Home Page Details')
               ->columns(2)
               ->schema(self::getHomePageSchema())

            ]);
    }
    public static function getHomePageSchema(){
        return [
             Forms\Components\TextInput::make('hero_title')
                    ->maxLength(255)
                    ->default(null)
                    ->columnSpanFull(),
                Forms\Components\RichEditor::make('hero_description')
                    ->maxLength(255)
                    ->default(null)
                    ->columnSpanFull(),
                Forms\Components\FileUpload::make('hero_images')
                    ->multiple()
                    ->reorderable()
                    ->directory('hero_images')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('why_us_title')
                    ->maxLength(255)
                    ->default(null)
                     ->columnSpanFull(),
                Forms\Components\Textarea::make('why_us_subtitle')
                    ->columnSpanFull(),
                Forms\Components\FileUpload::make('why_us_images')
                    ->columnSpanFull()
                    ->multiple()
                    ->reorderable()
                    ->directory('why-us-images'),
                Forms\Components\TextInput::make('register_cta_title')
                    ->maxLength(255)
                    ->default(null)
                     ->columnSpanFull(),
                Forms\Components\Textarea::make('register_cta_description')
                    ->columnSpanFull(),
                Forms\Components\FileUpload::make('register_cta_image')
                    
                    ->directory('register-cta-image')
                    ->columnSpanFull(),

                    Repeater::make('Why choose us')
                    ->grid(2)
                    ->relationship('whyUs')
                    ->schema([
                    
            TextInput::make('title')
            ->required(),
            Textarea::make('description')
            ->required(),
            Textarea::make('svg')
            ->label('Icon')
            ->required()
                    ])->columnSpanFull()
        ];
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('hero_title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('hero_description')
                    ->searchable(),
                Tables\Columns\TextColumn::make('why_us_title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('register_cta_title')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('register_cta_image'),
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
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListHomePages::route('/'),
            'create' => Pages\CreateHomePage::route('/create'),
            'edit' => Pages\EditHomePage::route('/{record}/edit'),
        ];
    }
}
