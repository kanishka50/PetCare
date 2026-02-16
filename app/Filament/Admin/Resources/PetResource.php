<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\PetResource\Pages;
use App\Models\Pet;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Illuminate\Database\Eloquent\Builder;

class PetResource extends Resource
{
    protected static ?string $model = Pet::class;

    protected static ?string $navigationIcon = 'heroicon-o-heart';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Pets';

    protected static ?string $modelLabel = 'Pet';

    protected static ?string $pluralModelLabel = 'Pets';

    protected static ?string $navigationGroup = 'Customer Management';

    protected static ?string $slug = 'pets';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Owner')
                    ->schema([
                        Forms\Components\Select::make('owner_id')
                            ->label('Customer')
                            ->relationship(
                                name: 'owner',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn (Builder $query) => $query->where('role', 'customer')
                            )
                            ->searchable(['name', 'email', 'phone'])
                            ->preload()
                            ->required()
                            ->createOptionForm([
                                Forms\Components\TextInput::make('name')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('email')
                                    ->email()
                                    ->required()
                                    ->unique('users', 'email')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('phone')
                                    ->tel()
                                    ->maxLength(20),
                            ])
                            ->createOptionUsing(function (array $data): int {
                                $user = User::create([
                                    'name' => $data['name'],
                                    'email' => $data['email'],
                                    'phone' => $data['phone'] ?? null,
                                    'password' => bcrypt('password'),
                                    'role' => 'customer',
                                    'email_verified_at' => now(),
                                ]);
                                return $user->id;
                            }),
                    ]),

                Forms\Components\Section::make('Pet Information')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\Select::make('species')
                            ->options([
                                'dog' => 'Dog',
                                'cat' => 'Cat',
                                'bird' => 'Bird',
                                'rabbit' => 'Rabbit',
                                'hamster' => 'Hamster',
                                'fish' => 'Fish',
                                'turtle' => 'Turtle',
                                'other' => 'Other',
                            ])
                            ->required()
                            ->native(false),

                        Forms\Components\TextInput::make('breed')
                            ->maxLength(255),

                        Forms\Components\Select::make('gender')
                            ->options([
                                'male' => 'Male',
                                'female' => 'Female',
                                'unknown' => 'Unknown',
                            ])
                            ->native(false),

                        Forms\Components\DatePicker::make('date_of_birth')
                            ->maxDate(now()),

                        Forms\Components\TextInput::make('weight')
                            ->numeric()
                            ->suffix('kg')
                            ->step(0.01),

                        Forms\Components\TextInput::make('color')
                            ->maxLength(100),

                        Forms\Components\TextInput::make('microchip_number')
                            ->maxLength(50),

                        Forms\Components\Textarea::make('special_notes')
                            ->rows(2)
                            ->maxLength(1000)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('owner.name')
                    ->label('Owner')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('owner.phone')
                    ->label('Phone')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('species')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'dog' => 'info',
                        'cat' => 'warning',
                        'bird' => 'success',
                        'rabbit' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('breed')
                    ->placeholder('Not specified')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('gender')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'male' => 'info',
                        'female' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('age')
                    ->placeholder('Unknown'),

                Tables\Columns\TextColumn::make('appointments_count')
                    ->counts('appointments')
                    ->label('Appointments')
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('species')
                    ->options([
                        'dog' => 'Dog',
                        'cat' => 'Cat',
                        'bird' => 'Bird',
                        'rabbit' => 'Rabbit',
                        'hamster' => 'Hamster',
                        'fish' => 'Fish',
                        'turtle' => 'Turtle',
                        'other' => 'Other',
                    ]),

                Tables\Filters\SelectFilter::make('gender')
                    ->options([
                        'male' => 'Male',
                        'female' => 'Female',
                        'unknown' => 'Unknown',
                    ]),

                Tables\Filters\SelectFilter::make('owner')
                    ->relationship('owner', 'name')
                    ->searchable()
                    ->preload(),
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

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Owner Information')
                    ->schema([
                        Infolists\Components\TextEntry::make('owner.name')
                            ->label('Owner'),
                        Infolists\Components\TextEntry::make('owner.email')
                            ->label('Email'),
                        Infolists\Components\TextEntry::make('owner.phone')
                            ->label('Phone')
                            ->placeholder('Not provided'),
                    ])
                    ->columns(3),

                Infolists\Components\Section::make('Pet Information')
                    ->schema([
                        Infolists\Components\TextEntry::make('name'),
                        Infolists\Components\TextEntry::make('species')
                            ->badge(),
                        Infolists\Components\TextEntry::make('breed')
                            ->placeholder('Not specified'),
                        Infolists\Components\TextEntry::make('gender')
                            ->badge(),
                        Infolists\Components\TextEntry::make('age')
                            ->placeholder('Unknown'),
                        Infolists\Components\TextEntry::make('weight')
                            ->suffix(' kg')
                            ->placeholder('Not recorded'),
                        Infolists\Components\TextEntry::make('color')
                            ->placeholder('Not specified'),
                        Infolists\Components\TextEntry::make('microchip_number')
                            ->placeholder('Not registered'),
                        Infolists\Components\TextEntry::make('special_notes')
                            ->placeholder('None')
                            ->columnSpanFull(),
                    ])
                    ->columns(4),

                Infolists\Components\Section::make('Vaccination History')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('vaccinations')
                            ->label('')
                            ->schema([
                                Infolists\Components\TextEntry::make('vaccine_name')
                                    ->label('Vaccine'),
                                Infolists\Components\TextEntry::make('date_administered')
                                    ->label('Date')
                                    ->date(),
                                Infolists\Components\TextEntry::make('next_due_date')
                                    ->label('Next Due')
                                    ->date()
                                    ->placeholder('N/A'),
                                Infolists\Components\TextEntry::make('vet.name')
                                    ->label('Administered By'),
                            ])
                            ->columns(4),
                    ])
                    ->collapsible(),

                Infolists\Components\Section::make('Recent Appointments')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('appointments')
                            ->label('')
                            ->schema([
                                Infolists\Components\TextEntry::make('appointment_number'),
                                Infolists\Components\TextEntry::make('vet.name')
                                    ->label('Vet'),
                                Infolists\Components\TextEntry::make('appointment_date')
                                    ->date(),
                                Infolists\Components\TextEntry::make('status')
                                    ->badge()
                                    ->color(fn (string $state): string => match ($state) {
                                        'booked' => 'warning',
                                        'consulted' => 'info',
                                        'completed' => 'success',
                                        'cancelled' => 'danger',
                                        default => 'gray',
                                    }),
                                Infolists\Components\TextEntry::make('grand_total')
                                    ->money('LKR'),
                            ])
                            ->columns(5),
                    ])
                    ->collapsible()
                    ->collapsed(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPets::route('/'),
            'create' => Pages\CreatePet::route('/create'),
            'view' => Pages\ViewPet::route('/{record}'),
            'edit' => Pages\EditPet::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count() ?: null;
    }
}
