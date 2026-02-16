<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\AppointmentResource\Pages;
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

class AppointmentResource extends Resource
{
    protected static ?string $model = Appointment::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationGroup = 'Clinic Management';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Appointments';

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

                // Edit form - for managing existing appointments
                Forms\Components\Section::make('Appointment Information')
                    ->schema([
                        Forms\Components\TextInput::make('appointment_number')
                            ->disabled(),

                        Forms\Components\Select::make('status')
                            ->options(Appointment::STATUSES)
                            ->required(),

                        Forms\Components\Select::make('payment_status')
                            ->options([
                                'pending' => 'Pending',
                                'paid' => 'Paid',
                                'refunded' => 'Refunded',
                            ])
                            ->required(),

                        Forms\Components\Select::make('refund_status')
                            ->options([
                                'none' => 'None',
                                'requested' => 'Requested',
                                'processing' => 'Processing',
                                'completed' => 'Completed',
                            ]),

                        Forms\Components\Textarea::make('refund_notes')
                            ->rows(2),
                    ])
                    ->columns(2)
                    ->visible(fn ($operation) => $operation === 'edit'),

                Forms\Components\Section::make('Cancellation')
                    ->schema([
                        Forms\Components\Textarea::make('cancellation_reason')
                            ->rows(2),
                    ])
                    ->visible(fn ($operation, $record) => $operation === 'edit' && $record?->status === 'cancelled'),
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

                Tables\Columns\TextColumn::make('vet.name')
                    ->label('Veterinarian')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('pet.name')
                    ->label('Pet'),

                Tables\Columns\TextColumn::make('serviceType.name')
                    ->label('Service'),

                Tables\Columns\TextColumn::make('appointment_date')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('queue_number')
                    ->label('Queue #'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'booked' => 'warning',
                        'consulted' => 'info',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('grand_total')
                    ->label('Total')
                    ->money('LKR')
                    ->sortable(),
            ])
            ->defaultSort('appointment_date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(Appointment::STATUSES),

                Tables\Filters\SelectFilter::make('vet_id')
                    ->label('Veterinarian')
                    ->relationship('vet', 'name'),

                Tables\Filters\Filter::make('today')
                    ->label('Today')
                    ->query(fn (Builder $query) => $query->whereDate('appointment_date', now()->toDateString())),

                Tables\Filters\Filter::make('upcoming')
                    ->label('Upcoming')
                    ->query(fn (Builder $query) => $query->whereDate('appointment_date', '>=', now()->toDateString())
                        ->where('status', 'booked')),

                Tables\Filters\Filter::make('appointment_date')
                    ->form([
                        Forms\Components\DatePicker::make('from'),
                        Forms\Components\DatePicker::make('until'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['from'], fn ($q) => $q->whereDate('appointment_date', '>=', $data['from']))
                            ->when($data['until'], fn ($q) => $q->whereDate('appointment_date', '<=', $data['until']));
                    }),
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
                Infolists\Components\Section::make('Appointment Details')
                    ->schema([
                        Infolists\Components\TextEntry::make('appointment_number'),
                        Infolists\Components\TextEntry::make('customer.name'),
                        Infolists\Components\TextEntry::make('customer.phone')
                            ->label('Phone'),
                        Infolists\Components\TextEntry::make('vet.name')->label('Veterinarian'),
                        Infolists\Components\TextEntry::make('pet.name'),
                        Infolists\Components\TextEntry::make('pet.species')
                            ->badge(),
                        Infolists\Components\TextEntry::make('serviceType.name'),
                        Infolists\Components\TextEntry::make('appointment_date')->date(),
                        Infolists\Components\TextEntry::make('queue_number'),
                        Infolists\Components\TextEntry::make('estimated_start_time')->time(),
                        Infolists\Components\TextEntry::make('status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'booked' => 'warning',
                                'consulted' => 'info',
                                'completed' => 'success',
                                'cancelled' => 'danger',
                                default => 'gray',
                            }),
                        Infolists\Components\TextEntry::make('payment_status')->badge(),
                    ])
                    ->columns(3),

                Infolists\Components\Section::make('Fees & Billing')
                    ->schema([
                        Infolists\Components\TextEntry::make('channeling_fee')
                            ->money('LKR'),
                        Infolists\Components\TextEntry::make('services_total')
                            ->label('Services')
                            ->money('LKR'),
                        Infolists\Components\TextEntry::make('medicines_total')
                            ->label('Medicines')
                            ->money('LKR'),
                        Infolists\Components\TextEntry::make('grand_total')
                            ->label('Grand Total')
                            ->money('LKR')
                            ->weight('bold')
                            ->color('success'),
                    ])
                    ->columns(4),

                Infolists\Components\Section::make('Reason for Visit')
                    ->schema([
                        Infolists\Components\TextEntry::make('reason_for_visit')
                            ->label('')
                            ->placeholder('Not specified'),
                    ])
                    ->collapsible(),

                Infolists\Components\Section::make('Services Performed')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('services')
                            ->label('')
                            ->schema([
                                Infolists\Components\TextEntry::make('serviceType.name')
                                    ->label('Service'),
                                Infolists\Components\TextEntry::make('quantity')
                                    ->label('Qty'),
                                Infolists\Components\TextEntry::make('unit_price')
                                    ->money('LKR'),
                                Infolists\Components\TextEntry::make('subtotal')
                                    ->money('LKR'),
                            ])
                            ->columns(4),
                    ])
                    ->collapsible()
                    ->visible(fn (Appointment $record): bool => $record->services()->exists()),

                Infolists\Components\Section::make('Prescriptions')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('prescriptions')
                            ->label('')
                            ->schema([
                                Infolists\Components\TextEntry::make('prescription_number'),
                                Infolists\Components\TextEntry::make('status')
                                    ->badge(),
                                Infolists\Components\TextEntry::make('items_count')
                                    ->label('Items')
                                    ->getStateUsing(fn ($record) => $record->items()->count()),
                            ])
                            ->columns(3),
                    ])
                    ->collapsible()
                    ->visible(fn (Appointment $record): bool => $record->prescriptions()->exists()),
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
            'index' => Pages\ListAppointments::route('/'),
            'create' => Pages\CreateAppointment::route('/create'),
            'view' => Pages\ViewAppointment::route('/{record}'),
            'edit' => Pages\EditAppointment::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'booked')
            ->whereDate('appointment_date', now()->toDateString())
            ->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}
