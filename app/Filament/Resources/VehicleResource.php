<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VehicleResource\Pages;
use App\Filament\Resources\VehicleResource\RelationManagers\VechileTypeRelationManager;
use App\Filament\Resources\VehicleResource\RelationManagers\VehicleTypeRelationManager;
use App\Models\Vehicle;
use Exception;
use Filament\Forms;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Section as FormSection;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Support\Enums\MaxWidth;
use Filament\Tables;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Gemini\Laravel\Facades\Gemini;
use Illuminate\Database\Eloquent\Builder;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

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
        // dd(config('gemini.api_key') ?? 'not found');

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
                        ->maxLength(255)
                        ->live(true)
                        ->reactive()
                        ->afterStateUpdated(fn(Set $set, ?string $state) => $set('slug', Str::slug($state)))
                        ->suffixAction(
                            Action::make('generate_vehicle_content')
                                ->icon('heroicon-o-sparkles')
                                ->action(function (?string $state, Set $set) {

                                    $topic = $state;

                                    if (empty($topic)) {
                                        Notification::make()->title('Please enter vehicle name')->warning()->send();
                                        return;
                                    }
                                    try {

                                        $prompt = "Generate a long, detailed vehicle description for $topic as plain HTML without any markdown or code block formatting. Use proper HTML tags like <p>, <strong>, <ul>, <li>, etc. Do NOT include any ```html code fences or markdown syntax—only output raw HTML content.";
                                        $response = Gemini::generativeModel('gemini-2.0-flash')
                                            ->generateContent($prompt);
                                        $generatedContent = $response->text();
                                        if (empty($generatedContent)) {
                                            Notification::make()->title('Not available to generate description')->danger()->send();
                                            return;
                                        }
                                        $set('description', $generatedContent);
                                        Notification::make()->title("Description generated successfully")->success()->send();
                                    } catch (Exception $e) {
                                        Notification::make()->title("Error while generating description")->danger()->send();
                                    }
                                }),
                        ),
                    Forms\Components\TextInput::make('slug')
                        ->required()
                        ->disabled()
                        ->dehydrated()
                        ->maxLength(255),
                    // Forms\Components\TextInput::make('short_description')
                    //     ->required()
                    //     ->maxLength(255),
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
                        ->numeric()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('rating')
                        ->required()
                        ->step(0.1)
                        ->numeric(),
                    
                    Forms\Components\TextInput::make('price')
                        ->required()
                        ->minValue(500)
                        ->numeric(),
                    Forms\Components\Select::make('status')
                        ->options([
                            'active' => 'Active',
                            'inactive' => 'Inactive',

                        ])
                        ->required(),
                    Forms\Components\Select::make('location_range')
                        ->multiple()
                        ->options([
                            'Kathmandu' => 'Kathmandu',
                            'Pokhara' => 'Pokhara',
                            'Lalitpur' => 'Lalitpur',
                            'Bharatpur' => 'Bharatpur',
                            'Biratnagar' => 'Biratnagar',
                            'Birganj' => 'Birganj',
                            'Ghorahi' => 'Ghorahi',
                            'Hetauda' => 'Hetauda',
                            'Dhangadhi' => 'Dhangadhi',
                            'Tulsipur' => 'Tulsipur',
                            'Itahari' => 'Itahari',
                            'Nepalgunj' => 'Nepalgunj',
                            'Butwal' => 'Butwal',
                            'Dharan' => 'Dharan',
                            'Kalaiya' => 'Kalaiya',
                            'Jitpur Simara' => 'Jitpur Simara',
                            'Birtamod' => 'Birtamod',
                            'Damak' => 'Damak',
                            'Budhanilkantha' => 'Budhanilkantha',
                            'Gokarneshwar' => 'Gokarneshwar',
                            'Bhimdatta' => 'Bhimdatta',
                            'Birendranagar' => 'Birendranagar',
                            'Tilottama' => 'Tilottama',
                            'Tokha' => 'Tokha',
                            'Tikapur' => 'Tikapur',
                            'Lahan' => 'Lahan',
                            'Triyuga' => 'Triyuga',
                            'Chandragiri' => 'Chandragiri',
                            'Madhyapur Thimi' => 'Madhyapur Thimi',
                            'Siraha' => 'Siraha',
                            'Bhaktapur' => 'Bhaktapur',
                            'Tarakeshwar' => 'Tarakeshwar',
                            'Sundar Haraincha' => 'Sundar Haraincha',
                            'Suryabinayak' => 'Suryabinayak',
                            'Godawari' => 'Godawari',
                            'Barahachhetra' => 'Barahachhetra',
                            'Kapilvastu' => 'Kapilvastu',
                            'Lamki Chuha' => 'Lamki Chuha',
                            'Ghodaghodi' => 'Ghodaghodi',
                            'Banganga' => 'Banganga',
                            'Lumbini Sanskritik' => 'Lumbini Sanskritik',
                            'Chandrapur' => 'Chandrapur',
                            'Kohalpur' => 'Kohalpur',
                            'Vyas' => 'Vyas',
                            'Ratnanagar' => 'Ratnanagar',
                            'Barahathwa' => 'Barahathwa',
                            'Rajbiraj' => 'Rajbiraj',
                            'Barbardiya' => 'Barbardiya',
                            'Shivaraj' => 'Shivaraj',
                            'Gulariya' => 'Gulariya',
                            'Gaushala' => 'Gaushala',
                            'Bardibas' => 'Bardibas',
                            'Belbari' => 'Belbari',
                            'Kirtipur' => 'Kirtipur',
                            'Bhadrapur' => 'Bhadrapur',
                            'Nagarjun' => 'Nagarjun',
                            'Dudhauli' => 'Dudhauli',
                            'Kamalamai' => 'Kamalamai',
                            'Buddhabhumi' => 'Buddhabhumi',
                            'Shivasatakshi' => 'Shivasatakshi',
                            'Inaruwa' => 'Inaruwa',
                            'Siddharthanagar' => 'Siddharthanagar',
                            'Pathari-Shanischare' => 'Pathari-Shanischare',
                            'Kawasoti' => 'Kawasoti',
                            'Krishnanagar' => 'Krishnanagar',
                            'Mahalaxmi' => 'Mahalaxmi',
                            'Kageshwari-Manohara' => 'Kageshwari-Manohara',
                            'Arjundhara' => 'Arjundhara',
                            'Ishwarpur' => 'Ishwarpur',
                            'Rajapur' => 'Rajapur',
                            'Ramgram' => 'Ramgram',
                            'Lalbandi' => 'Lalbandi',
                            'Gaindakot' => 'Gaindakot',
                            'Jaleshwar' => 'Jaleshwar',
                            'Nilburgo' => 'Bidur',
                            'Baglung' => 'Baglung',
                            'Rapti' => 'Rapti',
                            'Suryodaya' => 'Suryodaya',
                            'Krishnapur' => 'Krishnapur',
                            'Duhabi' => 'Duhabi',
                            'Katari' => 'Katari',
                            'Khairhani' => 'Khairhani',
                            'Bansgadhi' => 'Bansgadhi',
                            'Sainamaina' => 'Sainamaina',
                            'Banepa' => 'Banepa',
                            'Changunarayan' => 'Changunarayan',
                            'Sunwal' => 'Sunwal',
                            'Bardghat' => 'Bardghat',
                            'Ratuwamai' => 'Ratuwamai',
                            'Gauriganga' => 'Gauriganga',
                            'Maharajganj' => 'Maharajganj',
                            'Urlabari' => 'Urlabari',
                            'Mahagadhimai' => 'Mahagadhimai',
                            'Madhyabindu' => 'Madhyabindu',
                            'Punarbas' => 'Punarbas',
                            'Belauri' => 'Belauri',
                            'Devdaha' => 'Devdaha',
                            'Gauradaha' => 'Gauradaha',
                            'Rangeli' => 'Rangeli',
                            'Bhajani' => 'Bhajani',
                            'Ramdhuni' => 'Ramdhuni',
                            'Waling' => 'Waling',
                            'Golbazar' => 'Golbazar',
                            'Sunawarshi' => 'Sunawarshi',
                            'Garuda' => 'Garuda',
                            'Tansen' => 'Tansen',
                            'Mirchaiya' => 'Mirchaiya',
                            'Simraungadh' => 'Simraungadh',
                            'Manara Shiswa' => 'Manara Shiswa',
                            'Bedkot' => 'Bedkot',
                            'Kalyanpur' => 'Kalyanpur',
                            'Gorkha' => 'Gorkha',
                            'Phidim' => 'Phidim',
                            'Chaudandigadhi' => 'Chaudandigadhi',
                            'Ilam' => 'Ilam',
                            'Shuklagandaki' => 'Shuklagandaki',
                            'Godaita' => 'Godaita',
                            'Lamahi' => 'Lamahi',
                            'Dhangadimai' => 'Dhangadimai',
                            'Rupakot Majhuwagadhi' => 'Rupakot Majhuwagadhi',
                            'Shuklaphanta' => 'Shuklaphanta',
                            'Bhangaha' => 'Bhangaha',
                            'Paunauti' => 'Paunauti',
                            'Gujara' => 'Gujara',
                            'Malangwa' => 'Malangwa',
                            'Chautara Sangachokgadhi' => 'Chautara Sangachokgadhi',
                            'Madhuwan' => 'Madhuwan',
                            'Sabaila' => 'Sabaila',
                            'Bhanu' => 'Bhanu',
                            'Hanumannagar Kankalini' => 'Hanumannagar Kankalini',
                            'Dhanushadham' => 'Dhanushadham',
                            'Manthali' => 'Manthali',
                            'Khadak' => 'Khadak',
                            'Melamchi' => 'Melamchi',
                            'Balara' => 'Balara',
                            'Mithila Bihari' => 'Mithila Bihari',
                            'Putalibazar' => 'Putalibazar',
                            'Dakneshwari' => 'Dakneshwari',
                            'Thakurbaba' => 'Thakurbaba',
                            'Surunga' => 'Surunga',
                            'Hariwan' => 'Hariwan',
                            'Gurbhakot' => 'Gurbhakot',
                            'Sitganga' => 'Sitganga',
                            'Bodebarsain' => 'Bodebarsain',
                            'Kolhabi' => 'Kolhabi',
                            'Shahidnagar' => 'Shahidnagar',
                            'Brindaban' => 'Brindaban',
                            'Devchuli' => 'Devchuli',
                            'Chhireshwarnath' => 'Chhireshwarnath',
                            'Belaka' => 'Belaka',
                            'Balawa' => 'Balawa',
                            'Kabilasi' => 'Kabilasi',
                            'Kalika' => 'Kalika',
                            'Thaha' => 'Thaha',
                            'Dullu' => 'Dullu',
                            'Ishnath' => 'Ishnath',
                            'Bheriganga' => 'Bheriganga',
                            'Sandhikharka' => 'Sandhikharka',
                            'Rajpur' => 'Rajpur',
                            'Gadhimai' => 'Gadhimai',
                            'Bagmati' => 'Bagmati',
                            'Kankai' => 'Kankai',
                            'Belkotgadhi' => 'Belkotgadhi',
                            'Bahudarmai' => 'Bahudarmai',
                            'Kushma' => 'Kushma',
                            'Loharpatti' => 'Loharpatti',
                            'Besisahar' => 'Besisahar',
                            'Mahakali Kanchanpur' => 'Mahakali Kanchanpur',
                            'Purchaudi' => 'Purchaudi',
                            'Hansapur' => 'Hansapur',
                            'Kamala' => 'Kamala',
                            'Pyuthan' => 'Pyuthan',
                            'Katahariya' => 'Katahariya',
                            'Palungtar' => 'Palungtar',
                            'Parsagadhi' => 'Parsagadhi',
                            'Shambhunath' => 'Shambhunath',
                            'Panchkhal' => 'Panchkhal',
                            'Madi' => 'Madi',
                            'Sukhipur' => 'Sukhipur',
                            'Paroha' => 'Paroha',
                            'Haripur' => 'Haripur',
                            'Ganeshman Charanath' => 'Ganeshman Charanath',
                            'Galyang' => 'Galyang',
                            'Dhankuta' => 'Dhankuta',
                            'Phatuwa Bijayapur' => 'Phatuwa Bijayapur',
                            'Baudhimai' => 'Baudhimai',
                            'Bangad Kupinde' => 'Bangad Kupinde',
                            'Haripurwa' => 'Haripurwa',
                            'Rampur' => 'Rampur',
                            'Chhedagad' => 'Chhedagad',
                            'Kanchanrup' => 'Kanchanrup',
                            'Parshuram' => 'Parshuram',
                            'Nagarain' => 'Nagarain',
                            'Dasharathchand' => 'Dasharathchand',
                            'Nijgadh' => 'Nijgadh',
                            'Madhav Narayan' => 'Madhav Narayan',
                            'Gaur' => 'Gaur',
                            'Pacharauta' => 'Pacharauta',
                            'Bagchaur' => 'Bagchaur',
                            'Sanphebagar' => 'Sanphebagar',
                            'Shaarda' => 'Shaarda',
                            'Aathabiskot' => 'Aathabiskot',
                            'Bheri' => 'Bheri',
                            'Beni' => 'Beni',
                            'Bungal' => 'Bungal',
                            'Galkot' => 'Galkot',
                            'Dipayal Silgadhi' => 'Dipayal Silgadhi',
                            'Deumai' => 'Deumai',
                            'Pokhariya' => 'Pokhariya',
                            'Musikot' => 'Musikot',
                            'Rolpa' => 'Rolpa',
                            'Mandandeupur' => 'Mandandeupur',
                            'Bhumikasthan' => 'Bhumikasthan',
                            'Mai' => 'Mai',
                            'Resunga' => 'Resunga',
                            'Mangalsen' => 'Mangalsen',
                            'Bideha' => 'Bideha',
                            'Panchapuri' => 'Panchapuri',
                            'Dhulikhel' => 'Dhulikhel',
                            'Dewahi Gonahi' => 'Dewahi Gonahi',
                            'Letang Bhogateni' => 'Letang Bhogateni',
                            'Shikhar' => 'Shikhar',
                            'Aurahi' => 'Aurahi',
                            'Shadanand' => 'Shadanand',
                            'Bhimeshwar' => 'Bhimeshwar',
                            'Jaimini' => 'Jaimini',
                            'Bhimad' => 'Bhimad',
                            'Rajdevi' => 'Rajdevi',
                            'Khandbari' => 'Khandbari',
                            'Dhunibeshi' => 'Dhunibeshi',
                            'Matihani' => 'Matihani',
                            'Karjanha' => 'Karjanha',
                            'Swargadwari' => 'Swargadwari',
                            'Patan' => 'Patan',
                            'Lekbeshi' => 'Lekbeshi',
                            'Ramgopalpur' => 'Ramgopalpur',
                            'Halesi Tuwachung' => 'Halesi Tuwachung',
                            'Namobuddha' => 'Namobuddha',
                            'Aathabis' => 'Aathabis',
                            'Ramechhap' => 'Ramechhap',
                            'Siddhicharan' => 'Siddhicharan',
                            'Panchadewal Binayak' => 'Panchadewal Binayak',
                            'Chaurjahari' => 'Chaurjahari',
                            'Chainpur' => 'Chainpur',
                            'Bhojpur' => 'Bhojpur',
                            'Narayan' => 'Narayan',
                            'Sundarbazar' => 'Sundarbazar',
                            'Barhabise' => 'Barhabise',
                            'Maulapur' => 'Maulapur',
                            'Taplejung(Phungling)' => 'Taplejung(Phungling)',
                            'Dhorpatan' => 'Dhorpatan',
                            'Chamunda Bindrasaini' => 'Chamunda Bindrasaini',
                            'Chapakot' => 'Chapakot',
                            'Nalgad' => 'Nalgad',
                            'Bhirkot' => 'Bhirkot',
                            'Shankharapur' => 'Shankharapur',
                            'Phalewas' => 'Phalewas',
                            'Dakshinkali' => 'Dakshinkali',
                            'Kamalbazar' => 'Kamalbazar',
                            'Madhya Nepal' => 'Madhya Nepal',
                            'Melauli' => 'Melauli',
                            'Jaya Prithvi' => 'Jaya Prithvi',
                            'Pakhribas' => 'Pakhribas',
                            'Budhiganga' => 'Budhiganga',
                            'Amargadhi' => 'Amargadhi',
                            'Mahakali' => 'Mahakali',
                            'Solu Dudhkunda' => 'Solu Dudhkunda',
                            'Khandachakra' => 'Khandachakra',
                            'Chhayanath Rara' => 'Chhayanath Rara',
                            'Myanglung' => 'Myanglung',
                            'Chandannath' => 'Chandannath',
                            'Rainas' => 'Rainas',
                            'Dharmadevi' => 'Dharmadevi',
                            'Panchkhapan' => 'Panchkhapan',
                            'Laligurans' => 'Laligurans',
                            'Raskot' => 'Raskot',
                            'Tilagupha' => 'Tilagupha',
                            'Jiri' => 'Jiri',
                            'Madi Sankhuwasabha' => 'Madi Sankhuwasabha',
                            'Tripura Sundari' => 'Tripura Sundari',
                            'Thuli Bheri' => 'Thuli Bheri',
                        ])
                        ->label('Location Range')
                        ->required(),
                    Forms\Components\Select::make('fuel_type')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->options([
                            'diesel' => 'Diesel',
                            'petrol' => 'Petrol',
                            'cng' => 'CNG',
                            'lpg' => 'LPG',
                            'electric' => 'Electric'

                        ]),
                    TagsInput::make('tags')
                        ->label('Tags')
                        ->placeholder('Add tags like: Swift 2024')

                        ->suggestions([
                            'Maruti Suzuki',
                            'Swift 2024',
                            'Suzuki 2024',
                            'Maruti Suzuki Swift 2024',
                        ])
                        ->required(),



                    Forms\Components\FileUpload::make('pictures')
                        ->required()
                        ->multiple()
                        ->reorderable()
                        ->directory('vehicles-pictures')
                        ->columnSpanFull(),
                    Forms\Components\TagsInput::make('meta_keywords')
                        ->label('Meta Keywords')
                        ->suggestions([
                            'Swift 2024',
                            'Suzuki 2024',
                        ])
                        ->placeholder('Add meta keywords like: Swift 2024')
                        ->required(),
                    Forms\Components\Textarea::make('meta_description')
                        ->label('Meta Description'),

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
                Tables\Columns\TextColumn::make('fuel_type')
                    ->searchable()
                    ->badge()
                    ->icon(fn(string $state): string => match (strtolower($state)) {
                        'diesel' => 'heroicon-o-bolt',
                        'petrol' => 'heroicon-o-fire',
                        'cng' => 'heroicon-o-sparkles',
                        'lpg' => 'heroicon-o-bolt',
                        'electric' => 'heroicon-o-light-bulb',
                        default => 'heroicon-o-question-mark-circle',
                    })
                    ->color(fn(string $state): string => match (strtolower($state)) {
                        'diesel' => 'success',
                        'petrol' => 'warning',
                        'cng' => 'info',
                        'lpg' => 'info',
                        'electric' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match (strtolower($state)) {
                        'diesel' => 'Diesel',
                        'petrol' => 'Petrol',
                        'cng' => 'CNG',
                        'lpg' => 'LPG',
                        'electric' => 'Electric',
                        default => ucfirst(str_replace('_', ' ', $state)),
                    }),

                Tables\Columns\SelectColumn::make('status')
                    ->searchable()
                    ->sortable()
                    ->options([
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                    ]),
                Tables\Columns\TextColumn::make('price')
                    ->sortable()
                    ->searchable()
                    ->icon('heroicon-o-currency-dollar'),
                Tables\Columns\ToggleColumn::make('suv')
                    ->onIcon('heroicon-o-check-circle')
                    ->offIcon('heroicon-o-x-circle')
                    ->onColor('primary')
                    ->offColor('gray'),
                Tables\Columns\ToggleColumn::make('ac')
                    ->onIcon('heroicon-o-check-circle')
                    ->offIcon('heroicon-o-x-circle')
                    ->onColor('primary')
                    ->offColor('gray'),
                Tables\Columns\ToggleColumn::make('usb')
                    ->onIcon('heroicon-o-check-circle')
                    ->offIcon('heroicon-o-x-circle')
                    ->onColor('primary')
                    ->offColor('gray'),
                Tables\Columns\ToggleColumn::make('bluetooth')
                    ->onIcon('heroicon-o-check-circle')
                    ->offIcon('heroicon-o-x-circle')
                    ->onColor('primary')
                    ->offColor('gray'),
                Tables\Columns\ToggleColumn::make('gps')
                    ->onIcon('heroicon-o-check-circle')
                    ->offIcon('heroicon-o-x-circle')
                    ->onColor('primary')
                    ->offColor('gray'),
                Tables\Columns\ToggleColumn::make('power_door_lock')
                    ->onIcon('heroicon-o-check-circle')
                    ->offIcon('heroicon-o-x-circle')
                    ->onColor('primary')
                    ->offColor('gray'),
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
                SelectFilter::make('fuel_type')
                    ->options([
                        'Diesel' => 'Diesel',
                        'Petrol' => 'Petrol',
                        'CNG' => 'CNG',
                        'LPG' => 'LPG',
                        'Electric' => 'Electric',
                    ]),
                TernaryFilter::make('ac')->placeholder('Select AC Status'),
                TernaryFilter::make('usb')->placeholder('Select USB Status'),
                TernaryFilter::make('bluetooth')->placeholder('Select Bluetooth Status'),
                TernaryFilter::make('gps')->placeholder('Select AC Status'),
                TernaryFilter::make('power_door_lock')->placeholder('Select Power Door Lock Status'),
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
            ], layout: FiltersLayout::AboveContentCollapsible)

            ->actions([
                // Configure the ViewAction
                Tables\Actions\ViewAction::make(),

                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Vehicle deleted successfully'),
                    )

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
