<?php

namespace App\Filament\Vet\Resources;

use App\Filament\Vet\Resources\AppointmentResource\Pages;
use App\Models\Appointment;
use App\Models\AppointmentService;
use App\Models\ServiceType;
use App\Models\PetVaccination;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Filament\Notifications\Notification;

class AppointmentResource extends Resource
{
    protected static ?string $model = Appointment::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Appointments';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('vet_id', Auth::id());
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Consultation Notes')
                    ->schema([
                        Forms\Components\Textarea::make('notes')
                            ->label('Consultation Notes')
                            ->rows(4)
                            ->placeholder('Enter consultation findings, observations, and recommendations...'),
                    ]),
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
                    ->searchable(),

                Tables\Columns\TextColumn::make('pet.name')
                    ->label('Pet')
                    ->description(fn (Appointment $record): string => $record->pet->species ?? ''),

                Tables\Columns\TextColumn::make('serviceType.name')
                    ->label('Initial Service')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('appointment_date')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('queue_number')
                    ->label('Queue #')
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('estimated_start_time')
                    ->time('H:i')
                    ->label('Est. Time'),

                Tables\Columns\TextColumn::make('services_count')
                    ->counts('services')
                    ->label('Services')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        Appointment::STATUS_BOOKED => 'warning',
                        Appointment::STATUS_CONSULTED => 'info',
                        Appointment::STATUS_COMPLETED => 'success',
                        Appointment::STATUS_CANCELLED => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => Appointment::STATUSES[$state] ?? $state),
            ])
            ->defaultSort('appointment_date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(Appointment::STATUSES),

                Tables\Filters\Filter::make('today')
                    ->label('Today\'s Appointments')
                    ->query(fn ($query) => $query->whereDate('appointment_date', today()))
                    ->default(),

                Tables\Filters\Filter::make('upcoming')
                    ->label('Upcoming')
                    ->query(fn ($query) => $query->whereDate('appointment_date', '>=', today())),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label('Consult'),
            ])
            ->bulkActions([
                //
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Appointment Details')
                    ->schema([
                        Infolists\Components\TextEntry::make('appointment_number'),
                        Infolists\Components\TextEntry::make('appointment_date')->date(),
                        Infolists\Components\TextEntry::make('queue_number')->badge(),
                        Infolists\Components\TextEntry::make('estimated_start_time')->time('H:i'),
                        Infolists\Components\TextEntry::make('status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                Appointment::STATUS_BOOKED => 'warning',
                                Appointment::STATUS_CONSULTED => 'info',
                                Appointment::STATUS_COMPLETED => 'success',
                                Appointment::STATUS_CANCELLED => 'danger',
                                default => 'gray',
                            }),
                        Infolists\Components\TextEntry::make('serviceType.name')
                            ->label('Initial Service'),
                    ])
                    ->columns(3),

                Infolists\Components\Section::make('Customer & Pet Information')
                    ->schema([
                        Infolists\Components\TextEntry::make('customer.name')
                            ->label('Customer'),
                        Infolists\Components\TextEntry::make('customer.phone')
                            ->label('Phone'),
                        Infolists\Components\TextEntry::make('customer.email')
                            ->label('Email'),
                        Infolists\Components\TextEntry::make('pet.name')
                            ->label('Pet Name')
                            ->weight('bold'),
                        Infolists\Components\TextEntry::make('pet.species')
                            ->label('Species'),
                        Infolists\Components\TextEntry::make('pet.breed')
                            ->label('Breed'),
                        Infolists\Components\TextEntry::make('pet.gender')
                            ->label('Gender'),
                        Infolists\Components\TextEntry::make('pet.date_of_birth')
                            ->label('Date of Birth')
                            ->date(),
                    ])
                    ->columns(4),

                Infolists\Components\Section::make('Reason for Visit')
                    ->schema([
                        Infolists\Components\TextEntry::make('reason_for_visit')
                            ->columnSpanFull(),
                    ]),

                Infolists\Components\Section::make('Services Performed (This Visit)')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('services')
                            ->schema([
                                Infolists\Components\TextEntry::make('serviceType.name')
                                    ->label('Service'),
                                Infolists\Components\TextEntry::make('quantity'),
                                Infolists\Components\TextEntry::make('unit_price')
                                    ->money('LKR'),
                                Infolists\Components\TextEntry::make('subtotal')
                                    ->money('LKR'),
                                Infolists\Components\TextEntry::make('notes'),
                            ])
                            ->columns(5),
                        Infolists\Components\TextEntry::make('services_total')
                            ->label('Services Total')
                            ->money('LKR')
                            ->weight('bold'),
                    ]),

                Infolists\Components\Section::make('Vaccinations Given (This Visit)')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('vaccinations')
                            ->schema([
                                Infolists\Components\TextEntry::make('vaccine_name')
                                    ->label('Vaccine'),
                                Infolists\Components\TextEntry::make('date_administered')
                                    ->label('Date')
                                    ->date(),
                                Infolists\Components\TextEntry::make('next_due_date')
                                    ->label('Next Due')
                                    ->date()
                                    ->color(fn ($state) => $state && $state->isPast() ? 'danger' : 'success'),
                                Infolists\Components\TextEntry::make('batch_number')
                                    ->label('Batch #'),
                                Infolists\Components\TextEntry::make('notes'),
                            ])
                            ->columns(5),
                    ])
                    ->visible(fn (Appointment $record): bool => $record->vaccinations()->exists()),

                Infolists\Components\Section::make('Consultation Notes')
                    ->schema([
                        Infolists\Components\TextEntry::make('notes')
                            ->label('')
                            ->placeholder('No notes recorded yet')
                            ->columnSpanFull(),
                    ]),

                Infolists\Components\Section::make('Pet Vaccination History')
                    ->description('Previous vaccinations for this pet')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('pet.vaccinations')
                            ->label('')
                            ->schema([
                                Infolists\Components\TextEntry::make('vaccine_name'),
                                Infolists\Components\TextEntry::make('date_administered')->date(),
                                Infolists\Components\TextEntry::make('next_due_date')
                                    ->date()
                                    ->color(fn ($state) => $state && $state->isPast() ? 'danger' : 'success'),
                                Infolists\Components\TextEntry::make('vet.name')->label('By'),
                            ])
                            ->columns(4),
                    ])
                    ->collapsible()
                    ->collapsed(),

                Infolists\Components\Section::make('Bill Summary')
                    ->schema([
                        Infolists\Components\Grid::make(4)
                            ->schema([
                                Infolists\Components\TextEntry::make('channeling_fee')
                                    ->money('LKR'),
                                Infolists\Components\TextEntry::make('services_total')
                                    ->money('LKR'),
                                Infolists\Components\TextEntry::make('medicines_total')
                                    ->money('LKR'),
                                Infolists\Components\TextEntry::make('grand_total')
                                    ->money('LKR')
                                    ->weight('bold')
                                    ->color('success'),
                            ]),
                    ])
                    ->visible(fn (Appointment $record): bool => $record->status !== Appointment::STATUS_BOOKED),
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
            'view' => Pages\ViewAppointment::route('/{record}'),
            'edit' => Pages\EditAppointment::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getEloquentQuery()
            ->where('status', Appointment::STATUS_BOOKED)
            ->whereDate('appointment_date', now()->toDateString())
            ->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}
