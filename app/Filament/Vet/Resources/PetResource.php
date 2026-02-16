<?php

namespace App\Filament\Vet\Resources;

use App\Filament\Vet\Resources\PetResource\Pages;
use App\Models\Pet;
use App\Models\Appointment;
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

    protected static ?string $navigationGroup = 'Medical Records';

    public static function canCreate(): bool
    {
        return false; // Vets can't create pets, only view
    }

    public static function canEdit($record): bool
    {
        return false; // Vets can't edit pets, only view
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Pet Name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('owner.name')
                    ->label('Owner')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('species')
                    ->badge()
                    ->color(fn (string $state): string => match (strtolower($state)) {
                        'dog' => 'warning',
                        'cat' => 'info',
                        'bird' => 'success',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('breed')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('age')
                    ->label('Age')
                    ->getStateUsing(fn (Pet $record) => $record->age),

                Tables\Columns\TextColumn::make('gender')
                    ->badge()
                    ->color(fn (string $state): string => match (strtolower($state)) {
                        'male' => 'info',
                        'female' => 'pink',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('vaccinations_count')
                    ->counts('vaccinations')
                    ->label('Vaccinations')
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('appointments_count')
                    ->counts('appointments')
                    ->label('Visits')
                    ->badge()
                    ->color('primary'),

                Tables\Columns\IconColumn::make('has_overdue_vaccination')
                    ->label('Alert')
                    ->boolean()
                    ->getStateUsing(fn (Pet $record) => $record->vaccinations()
                        ->whereNotNull('next_due_date')
                        ->where('next_due_date', '<', now())
                        ->exists()
                    )
                    ->trueIcon('heroicon-o-exclamation-triangle')
                    ->falseIcon('heroicon-o-check-circle')
                    ->trueColor('danger')
                    ->falseColor('success'),
            ])
            ->defaultSort('name')
            ->filters([
                Tables\Filters\SelectFilter::make('species')
                    ->options([
                        'Dog' => 'Dog',
                        'Cat' => 'Cat',
                        'Bird' => 'Bird',
                        'Rabbit' => 'Rabbit',
                        'Hamster' => 'Hamster',
                        'Fish' => 'Fish',
                        'Other' => 'Other',
                    ]),

                Tables\Filters\Filter::make('overdue_vaccinations')
                    ->label('Overdue Vaccinations')
                    ->query(fn (Builder $query) => $query->whereHas('vaccinations', function ($q) {
                        $q->whereNotNull('next_due_date')
                            ->where('next_due_date', '<', now());
                    })),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label('Medical History'),
            ])
            ->bulkActions([]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Pet Information')
                    ->schema([
                        Infolists\Components\TextEntry::make('name')
                            ->label('Name')
                            ->weight('bold')
                            ->size('lg'),
                        Infolists\Components\TextEntry::make('owner.name')
                            ->label('Owner'),
                        Infolists\Components\TextEntry::make('owner.phone')
                            ->label('Owner Phone'),
                        Infolists\Components\TextEntry::make('species')
                            ->badge(),
                        Infolists\Components\TextEntry::make('breed'),
                        Infolists\Components\TextEntry::make('gender')
                            ->badge(),
                        Infolists\Components\TextEntry::make('age')
                            ->label('Age')
                            ->getStateUsing(fn (Pet $record) => $record->age),
                        Infolists\Components\TextEntry::make('weight')
                            ->suffix(' kg'),
                        Infolists\Components\TextEntry::make('color'),
                        Infolists\Components\TextEntry::make('microchip_number')
                            ->label('Microchip #'),
                        Infolists\Components\TextEntry::make('special_notes')
                            ->label('Special Notes')
                            ->columnSpanFull(),
                    ])
                    ->columns(4),

                Infolists\Components\Section::make('Vaccination History')
                    ->description('All vaccinations with due date alerts')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('vaccinations')
                            ->schema([
                                Infolists\Components\TextEntry::make('vaccine_name')
                                    ->label('Vaccine')
                                    ->weight('bold'),
                                Infolists\Components\TextEntry::make('date_administered')
                                    ->label('Given On')
                                    ->date(),
                                Infolists\Components\TextEntry::make('next_due_date')
                                    ->label('Next Due')
                                    ->date()
                                    ->color(fn ($state) => $state && $state->isPast() ? 'danger' : ($state && $state->diffInDays(now()) <= 30 ? 'warning' : 'success'))
                                    ->weight(fn ($state) => $state && $state->isPast() ? 'bold' : 'normal'),
                                Infolists\Components\TextEntry::make('vet.name')
                                    ->label('By'),
                                Infolists\Components\TextEntry::make('batch_number')
                                    ->label('Batch #'),
                            ])
                            ->columns(5),
                    ])
                    ->collapsible(),

                Infolists\Components\Section::make('Appointment History')
                    ->description('All visits with services and prescriptions')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('appointments')
                            ->schema([
                                Infolists\Components\TextEntry::make('appointment_number')
                                    ->label('Appointment')
                                    ->weight('bold'),
                                Infolists\Components\TextEntry::make('appointment_date')
                                    ->label('Date')
                                    ->date(),
                                Infolists\Components\TextEntry::make('vet.name')
                                    ->label('Vet'),
                                Infolists\Components\TextEntry::make('status')
                                    ->badge()
                                    ->color(fn (string $state): string => match ($state) {
                                        Appointment::STATUS_BOOKED => 'warning',
                                        Appointment::STATUS_CONSULTED => 'info',
                                        Appointment::STATUS_COMPLETED => 'success',
                                        Appointment::STATUS_CANCELLED => 'danger',
                                        default => 'gray',
                                    }),
                                Infolists\Components\TextEntry::make('services_summary')
                                    ->label('Services')
                                    ->getStateUsing(fn ($record) => $record->services->pluck('serviceType.name')->join(', ') ?: 'None'),
                                Infolists\Components\TextEntry::make('notes')
                                    ->label('Notes')
                                    ->limit(50),
                            ])
                            ->columns(6),
                    ])
                    ->collapsible(),

                Infolists\Components\Section::make('Prescription History')
                    ->description('All prescriptions issued')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('prescriptions')
                            ->schema([
                                Infolists\Components\TextEntry::make('prescription_number')
                                    ->label('Prescription')
                                    ->weight('bold'),
                                Infolists\Components\TextEntry::make('created_at')
                                    ->label('Date')
                                    ->date(),
                                Infolists\Components\TextEntry::make('vet.name')
                                    ->label('By'),
                                Infolists\Components\TextEntry::make('diagnosis')
                                    ->limit(50),
                                Infolists\Components\TextEntry::make('status')
                                    ->badge()
                                    ->color(fn (string $state): string => match ($state) {
                                        'draft' => 'gray',
                                        'issued' => 'warning',
                                        'partially_dispensed' => 'info',
                                        'dispensed' => 'success',
                                        default => 'gray',
                                    }),
                                Infolists\Components\TextEntry::make('medicines_summary')
                                    ->label('Medicines')
                                    ->getStateUsing(fn ($record) => $record->items->pluck('medicine_name')->join(', ') ?: 'None'),
                            ])
                            ->columns(6),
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
            'index' => Pages\ListPets::route('/'),
            'view' => Pages\ViewPet::route('/{record}'),
        ];
    }
}
