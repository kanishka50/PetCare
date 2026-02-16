<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\VetResource\Pages;
use App\Filament\Admin\Resources\VetResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Hash;

class VetResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-heart';

    protected static ?string $navigationGroup = 'User Management';

    protected static ?string $navigationLabel = 'Veterinarians';

    protected static ?string $modelLabel = 'Veterinarian';

    protected static ?string $pluralModelLabel = 'Veterinarians';

    protected static ?int $navigationSort = 3;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('role', 'vet');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Veterinarian Account')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),

                        Forms\Components\TextInput::make('phone')
                            ->tel()
                            ->maxLength(20),

                        Forms\Components\Hidden::make('role')
                            ->default('vet'),

                        Forms\Components\TextInput::make('password')
                            ->password()
                            ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (string $context): bool => $context === 'create')
                            ->maxLength(255),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Professional Profile')
                    ->relationship('veterinarianProfile')
                    ->schema([
                        Forms\Components\TextInput::make('slvc_registration_number')
                            ->label('SLVC Registration Number')
                            ->required()
                            ->maxLength(50)
                            ->unique(ignoreRecord: true),

                        Forms\Components\TextInput::make('nic_number')
                            ->label('NIC Number')
                            ->required()
                            ->maxLength(20),

                        Forms\Components\TextInput::make('specialization')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('years_of_experience')
                            ->label('Years of Experience')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(50),

                        Forms\Components\Textarea::make('qualifications')
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\Placeholder::make('current_photo_preview')
                            ->label('Current Photo')
                            ->content(function ($record): \Illuminate\Support\HtmlString {
                                if ($record && $record->profile_photo) {
                                    $url = asset('storage/' . $record->profile_photo);
                                    return new \Illuminate\Support\HtmlString(
                                        '<img src="' . $url . '" alt="Profile Photo" class="w-32 h-32 object-cover rounded-lg border border-gray-200 dark:border-gray-700">'
                                    );
                                }
                                return new \Illuminate\Support\HtmlString('<span class="text-gray-500">No photo uploaded</span>');
                            })
                            ->visibleOn(['edit', 'view'])
                            ->columnSpanFull(),

                        Forms\Components\FileUpload::make('profile_photo')
                            ->label(fn (string $context) => $context === 'create' ? 'Profile Photo' : 'Upload New Photo')
                            ->image()
                            ->disk('public')
                            ->directory('vets')
                            ->visibility('public')
                            ->maxSize(5120)
                            ->hiddenOn('view')
                            ->formatStateUsing(fn (string $context, $state) => $context === 'edit' ? null : $state)
                            ->dehydrated(fn ($state) => filled($state))
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('veterinarianProfile.profile_photo')
                    ->label('Photo')
                    ->circular(),

                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('veterinarianProfile.slvc_registration_number')
                    ->label('SLVC Reg. No.')
                    ->searchable(),

                Tables\Columns\TextColumn::make('veterinarianProfile.specialization')
                    ->label('Specialization'),

                Tables\Columns\TextColumn::make('veterinarianProfile.years_of_experience')
                    ->label('Experience')
                    ->suffix(' years'),

                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->label('Active'),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active Status'),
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
            RelationManagers\SchedulesRelationManager::class,
            RelationManagers\ServicesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVets::route('/'),
            'create' => Pages\CreateVet::route('/create'),
            'edit' => Pages\EditVet::route('/{record}/edit'),
        ];
    }
}
