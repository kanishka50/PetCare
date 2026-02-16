<?php

namespace App\Filament\Cashier\Resources;

use App\Filament\Cashier\Resources\PaymentHistoryResource\Pages;
use App\Models\Appointment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Illuminate\Database\Eloquent\Builder;

class PaymentHistoryResource extends Resource
{
    protected static ?string $model = Appointment::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Payment History';

    protected static ?string $modelLabel = 'Completed Payment';

    protected static ?string $pluralModelLabel = 'Payment History';

    protected static ?string $slug = 'payment-history';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('status', Appointment::STATUS_COMPLETED)
            ->where('payment_status', 'paid');
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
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
                Tables\Columns\TextColumn::make('appointment_number')
                    ->label('Appt #')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('customer.name')
                    ->label('Customer')
                    ->searchable(),

                Tables\Columns\TextColumn::make('pet.name')
                    ->label('Pet')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('vet.name')
                    ->label('Vet')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('grand_total')
                    ->label('Amount')
                    ->money('LKR')
                    ->weight('bold')
                    ->color('success')
                    ->sortable(),

                Tables\Columns\TextColumn::make('payment_method')
                    ->label('Method')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'cash' => 'Cash',
                        'card_pos' => 'Card (POS)',
                        'bank_transfer' => 'Bank Transfer',
                        default => ucfirst($state),
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'cash' => 'success',
                        'card_pos' => 'info',
                        'bank_transfer' => 'warning',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('paid_at')
                    ->label('Paid At')
                    ->dateTime('M d, Y H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('paidBy.name')
                    ->label('Collected By')
                    ->toggleable(),

                Tables\Columns\IconColumn::make('has_prescription')
                    ->label('Rx')
                    ->boolean()
                    ->getStateUsing(fn (Appointment $record) => $record->prescriptions()->exists())
                    ->trueIcon('heroicon-o-document-text')
                    ->falseIcon('heroicon-o-minus')
                    ->trueColor('info')
                    ->falseColor('gray'),

                Tables\Columns\TextColumn::make('prescription_status')
                    ->label('Rx Status')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'none' => 'gray',
                        'issued' => 'warning',
                        'dispensed' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'none' => 'No Rx',
                        'issued' => 'Pending',
                        'dispensed' => 'Dispensed',
                        default => $state ?? 'N/A',
                    }),
            ])
            ->defaultSort('paid_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('payment_method')
                    ->label('Payment Method')
                    ->options([
                        'cash' => 'Cash',
                        'card_pos' => 'Card (POS)',
                        'bank_transfer' => 'Bank Transfer',
                    ]),

                Tables\Filters\Filter::make('today')
                    ->label('Today')
                    ->query(fn (Builder $query) => $query->whereDate('paid_at', now()->toDateString()))
                    ->default(),

                Tables\Filters\Filter::make('this_week')
                    ->label('This Week')
                    ->query(fn (Builder $query) => $query->whereBetween('paid_at', [
                        now()->startOfWeek(),
                        now()->endOfWeek(),
                    ])),

                Tables\Filters\Filter::make('this_month')
                    ->label('This Month')
                    ->query(fn (Builder $query) => $query->whereMonth('paid_at', now()->month)
                        ->whereYear('paid_at', now()->year)),

                Tables\Filters\SelectFilter::make('prescription_status')
                    ->label('Prescription Status')
                    ->options([
                        'none' => 'No Prescription',
                        'issued' => 'Pending Dispensing',
                        'dispensed' => 'Dispensed',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label('View Receipt'),
            ])
            ->bulkActions([]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Payment Receipt')
                    ->schema([
                        Infolists\Components\Grid::make(4)
                            ->schema([
                                Infolists\Components\TextEntry::make('appointment_number')
                                    ->label('Receipt/Appt #'),
                                Infolists\Components\TextEntry::make('paid_at')
                                    ->label('Payment Date')
                                    ->dateTime('M d, Y H:i'),
                                Infolists\Components\TextEntry::make('payment_method')
                                    ->label('Payment Method')
                                    ->badge()
                                    ->formatStateUsing(fn (string $state): string => match ($state) {
                                        'cash' => 'Cash',
                                        'card_pos' => 'Card (POS)',
                                        'bank_transfer' => 'Bank Transfer',
                                        default => ucfirst($state),
                                    })
                                    ->color(fn (string $state): string => match ($state) {
                                        'cash' => 'success',
                                        'card_pos' => 'info',
                                        'bank_transfer' => 'warning',
                                        default => 'gray',
                                    }),
                                Infolists\Components\TextEntry::make('paidBy.name')
                                    ->label('Collected By'),
                            ]),
                    ]),

                Infolists\Components\Section::make('Customer & Pet')
                    ->schema([
                        Infolists\Components\Grid::make(4)
                            ->schema([
                                Infolists\Components\TextEntry::make('customer.name')
                                    ->label('Customer'),
                                Infolists\Components\TextEntry::make('customer.phone')
                                    ->label('Phone'),
                                Infolists\Components\TextEntry::make('pet.name')
                                    ->label('Pet'),
                                Infolists\Components\TextEntry::make('vet.name')
                                    ->label('Veterinarian'),
                            ]),
                    ]),

                Infolists\Components\Section::make('Bill Breakdown')
                    ->schema([
                        Infolists\Components\TextEntry::make('channeling_fee')
                            ->label('Channeling Fee')
                            ->money('LKR'),

                        Infolists\Components\Section::make('Services')
                            ->schema([
                                Infolists\Components\RepeatableEntry::make('services')
                                    ->label('')
                                    ->schema([
                                        Infolists\Components\TextEntry::make('serviceType.name')
                                            ->label('Service'),
                                        Infolists\Components\TextEntry::make('quantity')
                                            ->label('Qty'),
                                        Infolists\Components\TextEntry::make('unit_price')
                                            ->label('Price')
                                            ->money('LKR'),
                                        Infolists\Components\TextEntry::make('subtotal')
                                            ->money('LKR'),
                                    ])
                                    ->columns(4),
                                Infolists\Components\TextEntry::make('services_total')
                                    ->label('Services Subtotal')
                                    ->money('LKR')
                                    ->weight('bold'),
                            ])
                            ->collapsible()
                            ->visible(fn (Appointment $record): bool => $record->services()->exists()),

                        Infolists\Components\Section::make('Medicines')
                            ->schema([
                                Infolists\Components\RepeatableEntry::make('prescriptions')
                                    ->label('')
                                    ->schema([
                                        Infolists\Components\TextEntry::make('prescription_number')
                                            ->label('Prescription #'),
                                        Infolists\Components\RepeatableEntry::make('items')
                                            ->label('')
                                            ->schema([
                                                Infolists\Components\TextEntry::make('medicine_name')
                                                    ->label('Medicine'),
                                                Infolists\Components\TextEntry::make('dispense_quantity')
                                                    ->label('Qty'),
                                                Infolists\Components\TextEntry::make('unit_price')
                                                    ->label('Price')
                                                    ->money('LKR'),
                                                Infolists\Components\TextEntry::make('subtotal')
                                                    ->money('LKR'),
                                            ])
                                            ->columns(4),
                                    ]),
                                Infolists\Components\TextEntry::make('medicines_total')
                                    ->label('Medicines Subtotal')
                                    ->money('LKR')
                                    ->weight('bold'),
                            ])
                            ->collapsible()
                            ->visible(fn (Appointment $record): bool => $record->prescriptions()->exists()),
                    ]),

                Infolists\Components\Section::make('Total')
                    ->schema([
                        Infolists\Components\Grid::make(4)
                            ->schema([
                                Infolists\Components\TextEntry::make('channeling_fee')
                                    ->label('Channeling')
                                    ->money('LKR'),
                                Infolists\Components\TextEntry::make('services_total')
                                    ->label('Services')
                                    ->money('LKR'),
                                Infolists\Components\TextEntry::make('medicines_total')
                                    ->label('Medicines')
                                    ->money('LKR'),
                                Infolists\Components\TextEntry::make('grand_total')
                                    ->label('GRAND TOTAL')
                                    ->money('LKR')
                                    ->size(Infolists\Components\TextEntry\TextEntrySize::Large)
                                    ->weight('bold')
                                    ->color('success'),
                            ]),
                    ]),

                Infolists\Components\Section::make('Prescription Status')
                    ->schema([
                        Infolists\Components\TextEntry::make('prescription_status')
                            ->label('Status')
                            ->badge()
                            ->color(fn (?string $state): string => match ($state) {
                                'none' => 'gray',
                                'issued' => 'warning',
                                'dispensed' => 'success',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn (?string $state): string => match ($state) {
                                'none' => 'No Prescription',
                                'issued' => 'Pending Dispensing at Pharmacy',
                                'dispensed' => 'Medicines Dispensed',
                                default => $state ?? 'N/A',
                            }),
                    ])
                    ->visible(fn (Appointment $record): bool => $record->prescriptions()->exists()),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPaymentHistory::route('/'),
            'view' => Pages\ViewPaymentHistory::route('/{record}'),
        ];
    }
}
