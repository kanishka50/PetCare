<?php

namespace App\Filament\Pharmacy\Resources;

use App\Filament\Pharmacy\Resources\PrescriptionResource\Pages;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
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

class PrescriptionResource extends Resource
{
    protected static ?string $model = Prescription::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Dispensing';

    protected static ?string $modelLabel = 'Prescription';

    protected static ?string $pluralModelLabel = 'Prescriptions to Dispense';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereIn('status', [
                Prescription::STATUS_ISSUED,
                Prescription::STATUS_PARTIALLY_DISPENSED,
            ])
            ->where('valid_until', '>=', now()->toDateString());
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('prescription_number')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('customer.name')
                    ->label('Customer')
                    ->searchable(),

                Tables\Columns\TextColumn::make('pet.name')
                    ->label('Pet'),

                Tables\Columns\TextColumn::make('vet.name')
                    ->label('Prescribed By')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('items_count')
                    ->counts('items')
                    ->label('Items'),

                Tables\Columns\TextColumn::make('dispensed_item_count')
                    ->label('Dispensed')
                    ->getStateUsing(fn (Prescription $record) => $record->items()->where('is_dispensed', true)->count() . '/' . $record->items()->count()),

                Tables\Columns\TextColumn::make('total_amount')
                    ->label('Total')
                    ->money('LKR'),

                Tables\Columns\TextColumn::make('valid_until')
                    ->date()
                    ->sortable()
                    ->color(fn (Prescription $record): string => $record->valid_until->diffInDays(now()) <= 7 ? 'warning' : 'success'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        Prescription::STATUS_ISSUED => 'info',
                        Prescription::STATUS_PARTIALLY_DISPENSED => 'warning',
                        Prescription::STATUS_DISPENSED => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => Prescription::STATUSES[$state] ?? $state),

                Tables\Columns\TextColumn::make('issued_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('issued_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        Prescription::STATUS_ISSUED => 'Issued',
                        Prescription::STATUS_PARTIALLY_DISPENSED => 'Partially Dispensed',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label('Dispense'),
            ])
            ->bulkActions([
                //
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Prescription Details')
                    ->schema([
                        Infolists\Components\TextEntry::make('prescription_number'),
                        Infolists\Components\TextEntry::make('status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                Prescription::STATUS_ISSUED => 'info',
                                Prescription::STATUS_PARTIALLY_DISPENSED => 'warning',
                                Prescription::STATUS_DISPENSED => 'success',
                                default => 'gray',
                            }),
                        Infolists\Components\TextEntry::make('customer.name')->label('Customer'),
                        Infolists\Components\TextEntry::make('customer.phone')->label('Phone'),
                        Infolists\Components\TextEntry::make('pet.name')->label('Pet'),
                        Infolists\Components\TextEntry::make('vet.name')->label('Prescribed By'),
                        Infolists\Components\TextEntry::make('valid_until')->date(),
                        Infolists\Components\TextEntry::make('issued_at')->dateTime(),
                    ])
                    ->columns(4),

                Infolists\Components\Section::make('Diagnosis')
                    ->schema([
                        Infolists\Components\TextEntry::make('diagnosis'),
                        Infolists\Components\TextEntry::make('instructions')
                            ->label('General Instructions'),
                    ]),

                Infolists\Components\Section::make('Medicines to Dispense')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('items')
                            ->schema([
                                Infolists\Components\TextEntry::make('medicine.name')
                                    ->label('Medicine')
                                    ->weight('bold'),
                                Infolists\Components\TextEntry::make('variant.variant_name')
                                    ->label('Variant'),
                                Infolists\Components\TextEntry::make('dosage')
                                    ->label('Dosage'),
                                Infolists\Components\TextEntry::make('frequency'),
                                Infolists\Components\TextEntry::make('duration'),
                                Infolists\Components\TextEntry::make('dispense_quantity')
                                    ->label('Qty to Dispense')
                                    ->weight('bold'),
                                Infolists\Components\TextEntry::make('special_instructions')
                                    ->label('Instructions'),
                                Infolists\Components\IconEntry::make('is_dispensed')
                                    ->label('Dispensed')
                                    ->boolean()
                                    ->trueIcon('heroicon-o-check-circle')
                                    ->falseIcon('heroicon-o-x-circle')
                                    ->trueColor('success')
                                    ->falseColor('danger'),
                                Infolists\Components\TextEntry::make('dispensed_quantity')
                                    ->label('Qty Dispensed')
                                    ->placeholder('—'),
                            ])
                            ->columns(4),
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
            'index' => Pages\ListPrescriptions::route('/'),
            'view' => Pages\ViewPrescription::route('/{record}'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getEloquentQuery()->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'info';
    }
}
