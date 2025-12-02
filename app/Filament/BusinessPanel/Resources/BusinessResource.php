<?php

namespace App\Filament\BusinessPanel\Resources;

use App\Filament\BusinessPanel\Resources\BusinessResource\Pages;
use App\Filament\BusinessPanel\Resources\BusinessResource\RelationManagers;
use App\Models\Business;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Get;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Illuminate\Support\Str;
use Filament\Forms\Components\FileUpload;
use Cheesegrits\FilamentGoogleMaps\Fields\Map;
use Filament\Resources\Pages\EditRecord;

class BusinessResource extends Resource
{
    protected static ?string $model = Business::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form->schema([
            // Visibility Toggle
            Forms\Components\Toggle::make('is_visible')
                ->label('Visible to Public')
                ->disabled(fn ($record) => ! $record || ($record->approval_status ?? null) !== 'approved')
                ->helperText('You can only change visibility after admin approval.'),
        

    
            // Business Info Section
            Forms\Components\Section::make()
                ->schema([
                    Forms\Components\Group::make([
                        Forms\Components\TextInput::make('name')
                            ->label('Business Name')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (callable $set, $state) =>
                                $set('slug', Str::slug($state))
                            ),
    
                        Forms\Components\TextInput::make('slug')
                            ->label('Slug')
                            ->disabled()
                            ->dehydrated(true),
    
                        Forms\Components\Select::make('category')
                            ->label('Category')
                            ->required()
                            ->reactive()
                            ->options([
                                'hotels' => 'Hotels',
                                'restaurants' => 'Restaurants',
                                'inns' => 'Inns',
                                'churches' => 'Churches',
                                'resorts' => 'Resorts',
                            ])
                            ->afterStateUpdated(function (callable $set, $state) {
                                if ($state === 'churches') {
                                    $set('price_min', null);
                                    $set('price_max', null);
                                }
                            }),
                    ])->columns(2),
    
                    Forms\Components\Textarea::make('description')
                        ->label('Description')
                        ->required(),
    
                    // Price Range Group (conditionally visible)
                    Forms\Components\Group::make([
                        Forms\Components\Fieldset::make('Price Range (₱)')
                            ->schema([
                                Forms\Components\TextInput::make('price_min')
                                    ->label('Min')
                                    ->numeric()
                                    ->prefix('₱')
                                    ->required(),
    
                                Forms\Components\TextInput::make('price_max')
                                    ->label('Max')
                                    ->numeric()
                                    ->prefix('₱')
                                    ->required(),
                            ])
                            ->columns(2),
                    ])
                    ->visible(fn (Forms\Get $get) => $get('category') !== 'churches')
                    ->columnSpanFull(),
                ])
                ->columnSpanFull(),

                    //Business Hours and Contact Information
                    Forms\Components\Section::make('Business Details')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                // Left Column: Business Hours
                                Forms\Components\Section::make('Business Hours')
                                    ->schema([
                                        Forms\Components\Grid::make(1)
                                            ->schema([
                                                Forms\Components\Grid::make(3)
                                                    ->schema([
                                                        Toggle::make('monday_enabled')->label('Monday'),
                                                        TimePicker::make('monday_open')->label('From')->seconds(false),
                                                        TimePicker::make('monday_close')->label('To')->seconds(false),
                                                    ]),
                                                Forms\Components\Grid::make(3)
                                                    ->schema([
                                                        Toggle::make('tuesday_enabled')->label('Tuesday'),
                                                        TimePicker::make('tuesday_open')->label('From')->seconds(false),
                                                        TimePicker::make('tuesday_close')->label('To')->seconds(false),
                                                    ]),
                                                Forms\Components\Grid::make(3)
                                                    ->schema([
                                                        Toggle::make('wednesday_enabled')->label('Wednesday'),
                                                        TimePicker::make('wednesday_open')->label('From')->seconds(false),
                                                        TimePicker::make('wednesday_close')->label('To')->seconds(false),
                                                    ]),
                                                Forms\Components\Grid::make(3)
                                                    ->schema([
                                                        Toggle::make('thursday_enabled')->label('Thursday'),
                                                        TimePicker::make('thursday_open')->label('From')->seconds(false),
                                                        TimePicker::make('thursday_close')->label('To')->seconds(false),
                                                    ]),
                                                Forms\Components\Grid::make(3)
                                                    ->schema([
                                                        Toggle::make('friday_enabled')->label('Friday'),
                                                        TimePicker::make('friday_open')->label('From')->seconds(false),
                                                        TimePicker::make('friday_close')->label('To')->seconds(false),
                                                    ]),
                                                Forms\Components\Grid::make(3)
                                                    ->schema([
                                                        Toggle::make('saturday_enabled')->label('Saturday'),
                                                        TimePicker::make('saturday_open')->label('From')->seconds(false),
                                                        TimePicker::make('saturday_close')->label('To')->seconds(false),
                                                    ]),
                                                Forms\Components\Grid::make(3)
                                                    ->schema([
                                                        Toggle::make('sunday_enabled')->label('Sunday'),
                                                        TimePicker::make('sunday_open')->label('From')->seconds(false),
                                                        TimePicker::make('sunday_close')->label('To')->seconds(false),
                                                    ]),
                                            ]),
                                    ])
                                    ->columnSpan(1),
                
                                // Right Column: Contact Information
                                Forms\Components\Section::make('Contact Information')
                                    ->schema([
                                        Forms\Components\TextInput::make('contact_person')
                                            ->label('Contact Person')
                                            ->required()
                                            ->visible(fn (Get $get) => $get('category') !== 'churches'),

                                        Forms\Components\TextInput::make('phone_number')
                                            ->label('Phone Number')
                                            ->required()
                                            ->rule('regex:/^[0-9]{4}[0-9]{3}[0-9]{4}$/')
                                            ->placeholder('e.g. 09171234567')
                                            ->visible(fn (Get $get) => $get('category') !== 'churches'),
                                    ])
                                    ->columnSpan(1),
                            ]),
                    ])
                    ->columnSpanFull()
                    ->collapsible(false),
                    
                    Forms\Components\Section::make('Business Location')
                    ->schema([
                        Map::make('location')
                            ->label('Pin the Business Location')
                            ->defaultLocation([13.9394, 121.1636]) // Lipa City center
                            ->defaultZoom(14)
                            ->draggable()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $get, callable $set) {
                                if (is_array($state)) {
                                    $set('latitude', $state['lat'] ?? null);
                                    $set('longitude', $state['lng'] ?? null);
                                }
                            }),
                    ])
                    ->collapsible(false)
                    ->columnSpanFull(),

                    Forms\Components\Section::make('Location & Directions')
                    ->schema([
                        Forms\Components\Group::make([
                            Forms\Components\Select::make('barangay')
                                ->label('Barangay')
                                ->required()
                                ->searchable()
                                ->options(function () {
                                    $barangays = json_decode(File::get(resource_path('data/barangays-lipa.json')), true);
                                    return collect($barangays)->mapWithKeys(fn ($item) => [$item => $item]);
                                }),
                
                            Forms\Components\TextInput::make('city')
                                ->default('Lipa City')
                                ->disabled()
                                ->dehydrated(),
                
                            Forms\Components\TextInput::make('province')
                                ->default('Batangas')
                                ->disabled()
                                ->dehydrated(),
                        ])->columns(2),
                
                        // Structured Directions
                        Forms\Components\Group::make([
                            Forms\Components\TextInput::make('directions_struct.first_leg.drop_off')
                                ->label('Drop-off Point')
                                ->required()
                                ->placeholder('Example: Lipa City Bus Terminal'),
                
                            Forms\Components\Textarea::make('directions_struct.last_mile')
                                ->label('Last Mile Instructions')
                                ->required()
                                ->rows(3)
                                ->placeholder('From LB Mart, ride any Pueblcmobile to Lipa City Hall'),
                        ])
                        ->columns(2)
                        ->columnSpanFull(),
                    ])
                    ->collapsible(false)
                    ->columnSpanFull(),                
            
            // Services
            Forms\Components\CheckboxList::make('services')
                ->label('Services Offered')
                ->options([
                    'Smoking Area' => 'Smoking Area',
                    'Airconditioning' => 'Airconditioning',
                    'PWD Access' => 'PWD Access',
                    'Pet Friendly' => 'Pet Friendly',
                    'Free Wifi' => 'Free Wifi',
                    'Free Parking' => 'Free Parking',
                    'Reservations' => 'Reservations',
                    'Scenic view' => 'Scenic view',
                    'Live Music' => 'Live Music',
                    'Drive-thru' => 'Drive-thru',
                    'Vegetarian, vegan, gluten-free, or halal options' => 'Vegetarian, vegan, gluten-free, or halal options'
                ])
                ->columns(2)
                ->visible(fn (Get $get) => $get('category') !== 'churches'),

            Forms\Components\FileUpload::make('photo_path')
                ->label('Business Image')
                ->image()
                ->directory('businesses')
                ->visibility('public'),

            Forms\Components\FileUpload::make('images')
                ->label('Additional Photos')
                ->multiple()
                ->directory('business-images')
                ->preserveFilenames()
                ->reorderable()
                ->image()
                ->maxFiles(15),
            
            Forms\Components\Hidden::make('latitude'),
            Forms\Components\Hidden::make('longitude'),
        ]);
    }


    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('Business ID')->sortable(),
                Tables\Columns\TextColumn::make('name')->label('Business Name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('slug')->label('Slug')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('category')->label('Category')->sortable(),
                Tables\Columns\TextColumn::make('barangay')->label('Barangay'),
                Tables\Columns\ImageColumn::make('photo_path')->label('Business Image'),
                Tables\Columns\TextColumn::make('contact_person')->label('Contact Person'),
                Tables\Columns\TextColumn::make('phone_number')->label('Phone Number'),
                Tables\Columns\IconColumn::make('is_visible')
                    ->label('Visible')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->options([
                        'restaurant' => 'Restaurant',
                        'hotel' => 'Hotel',
                        'inns' => 'Inns',
                        'churches' => 'Churches',
                        'resorts' => 'Resorts',
                    ]),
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
            'index' => Pages\ListBusinesses::route('/'),
            'create' => Pages\CreateBusiness::route('/create'),
            'edit' => Pages\EditBusiness::route('/{record}/edit'),
        ];
    }

    public static function mutateFormDataBeforeSave(array $data): array
    {
        $data['hours'] = [
            'monday' => [
                'enabled' => $data['monday_enabled'] ?? false,
                'open' => $data['monday_open'] ?? null,
                'close' => $data['monday_close'] ?? null,
            ],
            'tuesday' => [
                'enabled' => $data['tuesday_enabled'] ?? false,
                'open' => $data['tuesday_open'] ?? null,
                'close' => $data['tuesday_close'] ?? null,
            ],
            'wednesday' => [
                'enabled' => $data['wednesday_enabled'] ?? false,
                'open' => $data['wednesday_open'] ?? null,
                'close' => $data['wednesday_close'] ?? null,
            ],
            'thursday' => [
                'enabled' => $data['thursday_enabled'] ?? false,
                'open' => $data['thursday_open'] ?? null,
                'close' => $data['thursday_close'] ?? null,
            ],
            'friday' => [
                'enabled' => $data['friday_enabled'] ?? false,
                'open' => $data['friday_open'] ?? null,
                'close' => $data['friday_close'] ?? null,
            ],
            'saturday' => [
                'enabled' => $data['saturday_enabled'] ?? false,
                'open' => $data['saturday_open'] ?? null,
                'close' => $data['saturday_close'] ?? null,
            ],
            'sunday' => [
                'enabled' => $data['sunday_enabled'] ?? false,
                'open' => $data['sunday_open'] ?? null,
                'close' => $data['sunday_close'] ?? null,
            ],
        ];

        return $data;
    }

    public static function mutateFormDataBeforeFill(array $data): array
    {
        foreach (['monday','tuesday','wednesday','thursday','friday','saturday','sunday'] as $day) {
            $data["{$day}_enabled"] = $data['hours'][$day]['enabled'] ?? false;
            $data["{$day}_open"] = $data['hours'][$day]['open'] ?? null;
            $data["{$day}_close"] = $data['hours'][$day]['close'] ?? null;
        }

        return $data;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('owner_id', Auth::id());
    }

}
