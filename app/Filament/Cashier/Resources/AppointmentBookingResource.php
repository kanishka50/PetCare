<?php

namespace App\Filament\Cashier\Resources;

use App\Filament\Cashier\Resources\AppointmentBookingResource\Pages;
use App\Models\Appointment;
use App\Models\Pet;
use App\Models\ServiceType;
use App\Models\User;
use App\Models\VetSchedule;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Illuminate\Database\Eloquent\Builder;

class AppointmentBookingResource extends Resource
{
    protected static ?string $model = Appointment::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Book Appointment';

    protected static ?string $modelLabel = 'Appointment Booking';

    protected static ?string $pluralModelLabel = 'Upcoming Appointments';

    protected static ?string $slug = 'appointment-bookings';

    public static function getEloquentQuery(): Builder
    {
        // Show all booked appointments (upcoming and today)
        return parent::getEloquentQuery()
            ->where('status', Appointment::STATUS_BOOKED)
            ->whereDate('appointment_date', '>=', now()->toDateString());
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Create form - for booking new appointments
                Forms\Components\Wizard::make([
                    Forms\Components\Wizard\Step::make('Customer & Pet')
                        ->schema([
                            Forms\Components\Select::make('customer_id')
                                ->label('Customer')
                                ->options(fn () => User::where('role', 'customer')
                                    ->where('is_active', true)
                                    ->orderBy('name')
                                    ->pluck('name', 'id'))
                                ->searchable()
                                ->preload()
                                ->required()
                                ->live()
                                ->afterStateUpdated(fn (Set $set) => $set('pet_id', null))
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

                            Forms\Components\Select::make('pet_id')
                                ->label('Pet')
                                ->options(fn (Get $get) => Pet::where('owner_id', $get('customer_id'))
                                    ->orderBy('name')
                                    ->pluck('name', 'id'))
                                ->required()
                                ->searchable()
                                ->preload()
                                ->visible(fn (Get $get) => filled($get('customer_id')))
                                ->createOptionForm([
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
                                ])
                                ->createOptionUsing(function (array $data, Get $get): int {
                                    $pet = Pet::create([
                                        'owner_id' => $get('customer_id'),
                                        'name' => $data['name'],
                                        'species' => $data['species'],
                                        'breed' => $data['breed'] ?? null,
                                        'gender' => $data['gender'] ?? null,
                                    ]);
                                    return $pet->id;
                                }),
                        ])
                        ->columns(2),

                    Forms\Components\Wizard\Step::make('Service & Veterinarian')
                        ->schema([
                            Forms\Components\Select::make('service_type_id')
                                ->label('Service Type')
                                ->options(fn () => ServiceType::where('is_active', true)
                                    ->orderBy('name')
                                    ->get()
                                    ->mapWithKeys(fn ($s) => [$s->id => $s->name . ' - Rs. ' . number_format($s->fee, 2)]))
                                ->required()
                                ->searchable()
                                ->preload()
                                ->live()
                                ->afterStateUpdated(fn (Set $set) => $set('vet_id', null)),

                            Forms\Components\Select::make('vet_id')
                                ->label('Veterinarian')
                                ->options(function (Get $get) {
                                    $serviceTypeId = $get('service_type_id');
                                    if (!$serviceTypeId) {
                                        return [];
                                    }

                                    return User::where('role', 'vet')
                                        ->where('is_active', true)
                                        ->whereHas('vetServices', function ($query) use ($serviceTypeId) {
                                            $query->where('service_type_id', $serviceTypeId)
                                                ->where('is_active', true);
                                        })
                                        ->with('veterinarianProfile')
                                        ->get()
                                        ->mapWithKeys(fn ($vet) => [
                                            $vet->id => $vet->name . ($vet->veterinarianProfile?->specialization ? ' (' . $vet->veterinarianProfile->specialization . ')' : '')
                                        ]);
                                })
                                ->required()
                                ->searchable()
                                ->preload()
                                ->visible(fn (Get $get) => filled($get('service_type_id')))
                                ->live()
                                ->afterStateUpdated(fn (Set $set) => $set('appointment_date', null)),
                        ])
                        ->columns(2),

                    Forms\Components\Wizard\Step::make('Date & Details')
                        ->schema([
                            Forms\Components\DatePicker::make('appointment_date')
                                ->label('Appointment Date')
                                ->required()
                                ->minDate(now()->addDay())
                                ->maxDate(now()->addDays(30))
                                ->native(false)
                                ->disabledDates(function (Get $get) {
                                    $vetId = $get('vet_id');
                                    if (!$vetId) {
                                        return [];
                                    }

                                    // Get working days
                                    $workingDays = VetSchedule::where('vet_id', $vetId)
                                        ->where('is_working', true)
                                        ->pluck('day_of_week')
                                        ->toArray();

                                    // Generate disabled dates for non-working days
                                    $disabledDates = [];
                                    $start = now()->addDay();
                                    $end = now()->addDays(30);

                                    while ($start <= $end) {
                                        if (!in_array($start->dayOfWeek, $workingDays)) {
                                            $disabledDates[] = $start->toDateString();
                                        }
                                        $start->addDay();
                                    }

                                    return $disabledDates;
                                })
                                ->helperText(function (Get $get) {
                                    $vetId = $get('vet_id');
                                    if (!$vetId) {
                                        return 'Select a veterinarian first';
                                    }

                                    $workingDays = VetSchedule::where('vet_id', $vetId)
                                        ->where('is_working', true)
                                        ->get()
                                        ->map(fn ($s) => $s->day_name)
                                        ->implode(', ');

                                    return 'Available days: ' . ($workingDays ?: 'None');
                                })
                                ->visible(fn (Get $get) => filled($get('vet_id'))),

                            Forms\Components\Textarea::make('reason_for_visit')
                                ->label('Reason for Visit')
                                ->rows(3)
                                ->maxLength(1000)
                                ->placeholder('Describe the reason for the appointment...'),
                        ]),
                ])
                ->visible(fn ($operation) => $operation === 'create')
                ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('appointment_number')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('customer.name')
                    ->label('Customer')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('customer.phone')
                    ->label('Phone')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('pet.name')
                    ->label('Pet'),

                Tables\Columns\TextColumn::make('vet.name')
                    ->label('Veterinarian')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('serviceType.name')
                    ->label('Service'),

                Tables\Columns\TextColumn::make('appointment_date')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('queue_number')
                    ->label('Queue #'),

                Tables\Columns\TextColumn::make('estimated_start_time')
                    ->label('Est. Time')
                    ->time('H:i'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color('warning'),
            ])
            ->defaultSort('appointment_date', 'asc')
            ->filters([
                Tables\Filters\Filter::make('today')
                    ->label('Today')
                    ->query(fn (Builder $query) => $query->whereDate('appointment_date', now()->toDateString())),

                Tables\Filters\SelectFilter::make('vet_id')
                    ->label('Veterinarian')
                    ->relationship('vet', 'name'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('cancel')
                    ->label('Cancel')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Cancel Appointment')
                    ->modalDescription('Are you sure you want to cancel this appointment?')
                    ->form([
                        Forms\Components\Textarea::make('cancellation_reason')
                            ->label('Reason for Cancellation')
                            ->required()
                            ->rows(2),
                    ])
                    ->action(function (Appointment $record, array $data) {
                        $record->markCancelled($data['cancellation_reason']);
                    }),
            ])
            ->bulkActions([]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Appointment Details')
                    ->schema([
                        Infolists\Components\TextEntry::make('appointment_number'),
                        Infolists\Components\TextEntry::make('customer.name')
                            ->label('Customer'),
                        Infolists\Components\TextEntry::make('customer.phone')
                            ->label('Phone'),
                        Infolists\Components\TextEntry::make('pet.name')
                            ->label('Pet'),
                        Infolists\Components\TextEntry::make('pet.species')
                            ->badge(),
                        Infolists\Components\TextEntry::make('vet.name')
                            ->label('Veterinarian'),
                        Infolists\Components\TextEntry::make('serviceType.name')
                            ->label('Service'),
                        Infolists\Components\TextEntry::make('appointment_date')
                            ->date(),
                        Infolists\Components\TextEntry::make('queue_number')
                            ->label('Queue #'),
                        Infolists\Components\TextEntry::make('estimated_start_time')
                            ->time(),
                        Infolists\Components\TextEntry::make('status')
                            ->badge()
                            ->color('warning'),
                    ])
                    ->columns(3),

                Infolists\Components\Section::make('Fees')
                    ->schema([
                        Infolists\Components\TextEntry::make('channeling_fee')
                            ->money('LKR'),
                        Infolists\Components\TextEntry::make('consultation_fee')
                            ->money('LKR'),
                        Infolists\Components\TextEntry::make('total_amount')
                            ->label('Total')
                            ->money('LKR')
                            ->weight('bold'),
                    ])
                    ->columns(3),

                Infolists\Components\Section::make('Reason for Visit')
                    ->schema([
                        Infolists\Components\TextEntry::make('reason_for_visit')
                            ->label('')
                            ->placeholder('Not specified'),
                    ])
                    ->collapsible(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAppointmentBookings::route('/'),
            'create' => Pages\CreateAppointmentBooking::route('/create'),
            'view' => Pages\ViewAppointmentBooking::route('/{record}'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getEloquentQuery()
            ->whereDate('appointment_date', now()->toDateString())
            ->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'info';
    }
}
