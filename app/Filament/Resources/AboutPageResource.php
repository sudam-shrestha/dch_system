<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AboutPageResource\Pages;
use App\Filament\Resources\AboutPageResource\RelationManagers;
use App\Models\AboutPage;
use Filament\Forms;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AboutPageResource extends Resource
{
    protected static ?string $model = AboutPage::class;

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
    public static function canCreate(): bool
    {
        return static::getModel()::count() < 1;
    }
 
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
               Section::make('About Details')
                ->columns(2)
                ->schema(self::getAboutFormSchema())
            ]);
    }
  public static function getAboutFormSchema(): array
    {
        return [
            Forms\Components\TextInput::make('title')
                ->maxLength(255)
                ->default(null),
            Forms\Components\TextInput::make('sub_title')
                ->maxLength(255)
                ->default(null),
            Forms\Components\RichEditor::make('description')
                ->columnSpanFull(),
            Forms\Components\TextInput::make('vision_title')
                ->maxLength(255)
                ->default(null),
            Forms\Components\RichEditor::make('vision_description')
                ->columnSpanFull(),
            Forms\Components\TextInput::make('years_of_services')
                ->numeric()
                ->default(null),
            Forms\Components\TextInput::make('secure_percent')
                ->numeric()
                ->default(null),
            Forms\Components\TextInput::make('postive_reviews_count')
                ->numeric()
                ->default(null),
            Forms\Components\TextInput::make('riders_count')
                ->numeric()
                ->default(null),
                  Forms\Components\TextInput::make('CEO_name')
                ->label('CEO Name')
                ->maxLength(255)
                ->default(null),
            Forms\Components\TextInput::make('CEO_title')
                ->label('CEO Title')
                ->maxLength(255)
                ->default(null),
            Forms\Components\FileUpload::make('CEO_image')
                ->label('CEO Image')
                ->image()
                ->directory('ceo-images')
                ->columnSpanFull(),
          
            Forms\Components\TagsInput::make('CEO_quotes')
                ->label('CEO Quotes')
                ->columnSpanFull(),
           
            Repeater::make('services')
                ->relationship('services')
                ->grid(2)
                ->label('Services')
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->columnSpanFull(),
                    Forms\Components\Textarea::make('description')
                        ->columnSpanFull(),
                    Forms\Components\Textarea::make('svg')
                        ->maxLength(255)
                        ->default(null),
                ])->columnSpanFull(),
                Forms\Components\Repeater::make('team_members')
                ->relationship('teamMembers')
                ->grid(2)
                ->label('Team Members')
                ->schema([
                     Forms\Components\TextInput::make('name')
                    ->maxLength(255)
                    ->default(null),
                Forms\Components\TextInput::make('position')
                    ->maxLength(255)
                    ->default(null),
                Forms\Components\FileUpload::make('image')
                    
                    ->directory('team-member-images')
                    ->columnSpanFull(),
                ])->columnSpanFull(),
        ];
    }

  

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('sub_title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('vision_title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('years_of_services')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('secure_percent')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('postive_reviews_count')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('riders_count')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\ImageColumn::make('CEO_image'),
                Tables\Columns\TextColumn::make('CEO_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('CEO_title')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('team_member_image'),
                Tables\Columns\TextColumn::make('team_member_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('team_member_position')
                    ->searchable(),
                Tables\Columns\TextColumn::make('service_svg')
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
            'index' => Pages\ListAboutPages::route('/'),
            'create' => Pages\CreateAboutPage::route('/create'),
            'edit' => Pages\EditAboutPage::route('/{record}/edit'),
        ];
    }
}
