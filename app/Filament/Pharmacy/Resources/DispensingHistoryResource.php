<?php

namespace App\Filament\Pharmacy\Resources;

use App\Filament\Pharmacy\Resources\DispensingHistoryResource\Pages;
use App\Models\Prescription;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Illuminate\Database\Eloquent\Builder;

class DispensingHistoryResource extends Resource
{
    protected static ?string $model = Prescription::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Dispensing History';

    protected static ?string $modelLabel = 'Dispensed Prescription';

    protected static ?string $pluralModelLabel = 'Dispensing History';

    protected static ?string $slug = 'dispensing-history';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('status', Prescription::STATUS_DISPENSED)
            ->with(['customer', 'pet', 'vet', 'items']);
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
                Tables\Columns\TextColumn::make('prescription_number')
                    ->label('Rx #')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('customer.name')
                    ->label('Customer')
                    ->searchable(),

                Tables\Columns\TextColumn::make('customer.phone')
                    ->label('Phone')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('pet.name')
                    ->label('Pet'),

                Tables\Columns\TextColumn::make('vet.name')
                    ->label('Prescribed By')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('items_count')
                    ->counts('items')
                    ->label('Items'),

                Tables\Columns\TextColumn::make('total_amount')
                    ->label('Total')
                    ->money('LKR')
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color('success')
                    ->formatStateUsing(fn () => 'Dispensed'),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Dispensed At')
                    ->dateTime('M d, Y H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('issued_at')
                    ->label('Issued At')
                    ->date()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('updated_at', 'desc')
            ->filters([
                Tables\Filters\Filter::make('today')
                    ->label('Today')
                    ->query(fn (Builder $query) => $query->whereDate('updated_at', now()->toDateString()))
                    ->default(),

                Tables\Filters\Filter::make('this_week')
                    ->label('This Week')
                    ->query(fn (Builder $query) => $query->whereBetween('updated_at', [
                        now()->startOfWeek(),
                        now()->endOfWeek(),
                    ])),

                Tables\Filters\Filter::make('this_month')
                    ->label('This Month')
                    ->query(fn (Builder $query) => $query->whereMonth('updated_at', now()->month)
                        ->whereYear('updated_at', now()->year)),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label('View Details'),
            ])
            ->bulkActions([]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Prescription Details')
                    ->schema([
                        Infolists\Components\TextEntry::make('prescription_number')
                            ->label('Prescription #'),
                        Infolists\Components\TextEntry::make('status')
                            ->badge()
                            ->color('success'),
                        Infolists\Components\TextEntry::make('customer.name')
                            ->label('Customer'),
                        Infolists\Components\TextEntry::make('customer.phone')
                            ->label('Phone'),
                        Infolists\Components\TextEntry::make('pet.name')
                            ->label('Pet'),
                        Infolists\Components\TextEntry::make('vet.name')
                            ->label('Prescribed By'),
                        Infolists\Components\TextEntry::make('issued_at')
                            ->label('Issued')
                            ->date(),
                        Infolists\Components\TextEntry::make('updated_at')
                            ->label('Dispensed At')
                            ->dateTime(),
                    ])
                    ->columns(4),

                Infolists\Components\Section::make('Diagnosis')
                    ->schema([
                        Infolists\Components\TextEntry::make('diagnosis')
                            ->placeholder('Not recorded'),
                        Infolists\Components\TextEntry::make('instructions')
                            ->label('General Instructions')
                            ->placeholder('None'),
                    ])
                    ->collapsible(),

                Infolists\Components\Section::make('Dispensed Medicines')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('items')
                            ->label('')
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
                                Infolists\Components\TextEntry::make('dispensed_quantity')
                                    ->label('Qty Dispensed')
                                    ->weight('bold'),
                                Infolists\Components\TextEntry::make('unit_price')
                                    ->label('Unit Price')
                                    ->money('LKR'),
                                Infolists\Components\TextEntry::make('subtotal')
                                    ->money('LKR')
                                    ->weight('bold'),
                                Infolists\Components\TextEntry::make('dispensed_at')
                                    ->label('Dispensed At')
                                    ->dateTime('M d, H:i'),
                            ])
                            ->columns(3),
                    ]),

                Infolists\Components\Section::make('Total')
                    ->schema([
                        Infolists\Components\TextEntry::make('total_amount')
                            ->label('Total Amount')
                            ->money('LKR')
                            ->size(Infolists\Components\TextEntry\TextEntrySize::Large)
                            ->weight('bold')
                            ->color('success'),
                    ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDispensingHistory::route('/'),
            'view' => Pages\ViewDispensingHistory::route('/{record}'),
        ];
    }
}
