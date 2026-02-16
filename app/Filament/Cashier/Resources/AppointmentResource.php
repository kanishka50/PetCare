<?php

namespace App\Filament\Cashier\Resources;

use App\Filament\Cashier\Resources\AppointmentResource\Pages;
use App\Models\Appointment;
use App\Models\Prescription;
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

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Billing';

    protected static ?string $modelLabel = 'Appointment Billing';

    protected static ?string $pluralModelLabel = 'Appointments to Bill';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('status', Appointment::STATUS_CONSULTED);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Payment Details')
                    ->schema([
                        Forms\Components\Select::make('payment_method')
                            ->label('Payment Method')
                            ->options([
                                'cash' => 'Cash',
                                'card_pos' => 'Card (POS)',
                                'bank_transfer' => 'Bank Transfer',
                            ])
                            ->required(),

                        Forms\Components\Textarea::make('payment_notes')
                            ->label('Payment Notes')
                            ->rows(2)
                            ->placeholder('Optional notes about the payment'),
                    ])
                    ->columns(1),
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
                    ->label('Pet'),

                Tables\Columns\TextColumn::make('vet.name')
                    ->label('Vet')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('appointment_date')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('channeling_fee')
                    ->label('Channeling')
                    ->money('LKR'),

                Tables\Columns\TextColumn::make('services_total')
                    ->label('Services')
                    ->money('LKR'),

                Tables\Columns\TextColumn::make('medicines_total')
                    ->label('Medicines')
                    ->money('LKR'),

                Tables\Columns\TextColumn::make('grand_total')
                    ->label('Total')
                    ->money('LKR')
                    ->weight('bold')
                    ->color('success'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color('warning'),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('appointment_date', 'desc')
            ->filters([
                Tables\Filters\Filter::make('today')
                    ->label('Today Only')
                    ->query(fn (Builder $query) => $query->whereDate('appointment_date', now()->toDateString()))
                    ->default(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label('View Bill'),
                Tables\Actions\Action::make('collect_payment')
                    ->label('Collect Payment')
                    ->icon('heroicon-o-banknotes')
                    ->color('success')
                    ->form([
                        Forms\Components\Select::make('payment_method')
                            ->label('Payment Method')
                            ->options([
                                'cash' => 'Cash',
                                'card_pos' => 'Card (POS)',
                                'bank_transfer' => 'Bank Transfer',
                            ])
                            ->required(),
                    ])
                    ->action(function (Appointment $record, array $data) {
                        // Use the model's markCompleted method which handles prescriptions correctly
                        $record->markCompleted($data['payment_method'], Auth::id());

                        Notification::make()
                            ->title('Payment Collected')
                            ->body("Payment of Rs. " . number_format($record->grand_total, 2) . " collected successfully.")
                            ->success()
                            ->send();
                    })
                    ->requiresConfirmation()
                    ->modalHeading('Collect Payment')
                    ->modalDescription(fn (Appointment $record) => "Total Amount: Rs. " . number_format($record->grand_total, 2)),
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
                        Infolists\Components\TextEntry::make('customer.name')->label('Customer'),
                        Infolists\Components\TextEntry::make('customer.phone')->label('Phone'),
                        Infolists\Components\TextEntry::make('pet.name')->label('Pet'),
                        Infolists\Components\TextEntry::make('pet.species')->label('Species'),
                        Infolists\Components\TextEntry::make('vet.name')->label('Veterinarian'),
                        Infolists\Components\TextEntry::make('status')->badge(),
                    ])
                    ->columns(4),

                Infolists\Components\Section::make('Channeling Fee')
                    ->schema([
                        Infolists\Components\TextEntry::make('channeling_fee')
                            ->label('Channeling Fee')
                            ->money('LKR'),
                    ]),

                Infolists\Components\Section::make('Services Performed')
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
                            ])
                            ->columns(4),
                        Infolists\Components\TextEntry::make('services_total')
                            ->label('Services Subtotal')
                            ->money('LKR')
                            ->weight('bold'),
                    ]),

                Infolists\Components\Section::make('Prescribed Medicines')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('prescriptions')
                            ->label('')
                            ->schema([
                                Infolists\Components\TextEntry::make('prescription_number')
                                    ->label('Prescription #')
                                    ->weight('bold'),
                                Infolists\Components\RepeatableEntry::make('items')
                                    ->label('')
                                    ->schema([
                                        Infolists\Components\TextEntry::make('medicine.name')
                                            ->label('Medicine'),
                                        Infolists\Components\TextEntry::make('variant.variant_name')
                                            ->label('Variant'),
                                        Infolists\Components\TextEntry::make('dispense_quantity')
                                            ->label('Qty'),
                                        Infolists\Components\TextEntry::make('unit_price')
                                            ->money('LKR'),
                                        Infolists\Components\TextEntry::make('subtotal')
                                            ->money('LKR'),
                                    ])
                                    ->columns(5),
                            ]),
                        Infolists\Components\TextEntry::make('medicines_total')
                            ->label('Medicines Subtotal')
                            ->money('LKR')
                            ->weight('bold'),
                    ])
                    ->visible(fn (Appointment $record): bool => $record->prescriptions()->exists()),

                Infolists\Components\Section::make('Bill Summary')
                    ->schema([
                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('channeling_fee')
                                    ->label('Channeling Fee')
                                    ->money('LKR'),
                                Infolists\Components\TextEntry::make('services_total')
                                    ->label('Services Total')
                                    ->money('LKR'),
                                Infolists\Components\TextEntry::make('medicines_total')
                                    ->label('Medicines Total')
                                    ->money('LKR'),
                            ]),
                        Infolists\Components\TextEntry::make('grand_total')
                            ->label('GRAND TOTAL')
                            ->money('LKR')
                            ->size(Infolists\Components\TextEntry\TextEntrySize::Large)
                            ->weight('bold')
                            ->color('success'),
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
            'index' => Pages\ListAppointments::route('/'),
            'view' => Pages\ViewAppointment::route('/{record}'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getEloquentQuery()->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}
