<?php

namespace App\Filament\Pharmacy\Resources;

use App\Filament\Pharmacy\Resources\MedicineStockResource\Pages;
use App\Models\MedicineVariant;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Illuminate\Database\Eloquent\Builder;

class MedicineStockResource extends Resource
{
    protected static ?string $model = MedicineVariant::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Medicine Stock';

    protected static ?string $modelLabel = 'Medicine Stock';

    protected static ?string $pluralModelLabel = 'Medicine Stock';

    protected static ?string $slug = 'medicine-stock';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['medicine', 'medicine.category'])
            ->where('is_active', true);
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
                Tables\Columns\TextColumn::make('medicine.name')
                    ->label('Medicine')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('medicine.strength')
                    ->label('Strength')
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('variant_name')
                    ->label('Variant')
                    ->searchable(),

                Tables\Columns\TextColumn::make('medicine.dosage_form')
                    ->label('Form')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => \App\Models\Medicine::DOSAGE_FORMS[$state] ?? $state ?? '-'),

                Tables\Columns\TextColumn::make('pack_size')
                    ->label('Pack Size')
                    ->formatStateUsing(fn ($record) => $record->pack_size . ' ' . $record->unit),

                Tables\Columns\TextColumn::make('stock_quantity')
                    ->label('Stock (Units)')
                    ->sortable()
                    ->color(fn (MedicineVariant $record): string =>
                        $record->stock_quantity <= 0 ? 'danger' :
                        ($record->stock_quantity <= $record->reorder_level ? 'warning' : 'success')
                    )
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('packs_in_stock')
                    ->label('Stock (Packs)')
                    ->getStateUsing(fn (MedicineVariant $record) =>
                        $record->pack_size > 0 ? round($record->stock_quantity / $record->pack_size, 1) : '-'
                    ),

                Tables\Columns\TextColumn::make('reorder_level')
                    ->label('Reorder At')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('stock_status')
                    ->label('Status')
                    ->badge()
                    ->getStateUsing(function (MedicineVariant $record): string {
                        if ($record->stock_quantity <= 0) {
                            return 'Out of Stock';
                        } elseif ($record->stock_quantity <= $record->reorder_level) {
                            return 'Low Stock';
                        }
                        return 'In Stock';
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'Out of Stock' => 'danger',
                        'Low Stock' => 'warning',
                        'In Stock' => 'success',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('unit_price')
                    ->label('Unit Price')
                    ->money('LKR')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('medicine.category.name')
                    ->label('Category')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('medicine.name', 'asc')
            ->filters([
                Tables\Filters\Filter::make('out_of_stock')
                    ->label('Out of Stock')
                    ->query(fn (Builder $query) => $query->where('stock_quantity', '<=', 0)),

                Tables\Filters\Filter::make('low_stock')
                    ->label('Low Stock')
                    ->query(fn (Builder $query) => $query->whereRaw('stock_quantity <= reorder_level')->where('stock_quantity', '>', 0)),

                Tables\Filters\Filter::make('in_stock')
                    ->label('In Stock')
                    ->query(fn (Builder $query) => $query->whereRaw('stock_quantity > reorder_level')),

                Tables\Filters\SelectFilter::make('medicine.medicine_category_id')
                    ->label('Category')
                    ->relationship('medicine.category', 'name')
                    ->preload(),

                Tables\Filters\SelectFilter::make('dosage_form')
                    ->label('Dosage Form')
                    ->options(\App\Models\Medicine::DOSAGE_FORMS)
                    ->query(function (Builder $query, array $data) {
                        if ($data['value']) {
                            $query->whereHas('medicine', fn ($q) => $q->where('dosage_form', $data['value']));
                        }
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Medicine Information')
                    ->schema([
                        Infolists\Components\TextEntry::make('medicine.name')
                            ->label('Medicine Name'),
                        Infolists\Components\TextEntry::make('medicine.generic_name')
                            ->label('Generic Name')
                            ->placeholder('-'),
                        Infolists\Components\TextEntry::make('medicine.strength')
                            ->label('Strength')
                            ->placeholder('-'),
                        Infolists\Components\TextEntry::make('medicine.dosage_form')
                            ->label('Dosage Form')
                            ->badge()
                            ->formatStateUsing(fn (?string $state): string => \App\Models\Medicine::DOSAGE_FORMS[$state] ?? $state ?? '-'),
                        Infolists\Components\TextEntry::make('medicine.manufacturer')
                            ->label('Manufacturer')
                            ->placeholder('-'),
                        Infolists\Components\TextEntry::make('medicine.category.name')
                            ->label('Category')
                            ->placeholder('-'),
                    ])
                    ->columns(3),

                Infolists\Components\Section::make('Variant Details')
                    ->schema([
                        Infolists\Components\TextEntry::make('variant_name')
                            ->label('Variant'),
                        Infolists\Components\TextEntry::make('pack_size')
                            ->label('Pack Size')
                            ->formatStateUsing(fn ($record) => $record->pack_size . ' ' . $record->unit),
                        Infolists\Components\TextEntry::make('unit')
                            ->label('Unit'),
                    ])
                    ->columns(3),

                Infolists\Components\Section::make('Stock Information')
                    ->schema([
                        Infolists\Components\TextEntry::make('stock_quantity')
                            ->label('Current Stock (Units)')
                            ->color(fn (MedicineVariant $record): string =>
                                $record->stock_quantity <= 0 ? 'danger' :
                                ($record->stock_quantity <= $record->reorder_level ? 'warning' : 'success')
                            )
                            ->weight('bold')
                            ->size(Infolists\Components\TextEntry\TextEntrySize::Large),
                        Infolists\Components\TextEntry::make('packs_in_stock')
                            ->label('Current Stock (Packs)')
                            ->getStateUsing(fn (MedicineVariant $record) =>
                                $record->pack_size > 0 ? round($record->stock_quantity / $record->pack_size, 1) . ' packs' : '-'
                            ),
                        Infolists\Components\TextEntry::make('reorder_level')
                            ->label('Reorder Level'),
                        Infolists\Components\TextEntry::make('stock_status')
                            ->label('Status')
                            ->badge()
                            ->getStateUsing(function (MedicineVariant $record): string {
                                if ($record->stock_quantity <= 0) {
                                    return 'Out of Stock';
                                } elseif ($record->stock_quantity <= $record->reorder_level) {
                                    return 'Low Stock';
                                }
                                return 'In Stock';
                            })
                            ->color(fn (string $state): string => match ($state) {
                                'Out of Stock' => 'danger',
                                'Low Stock' => 'warning',
                                'In Stock' => 'success',
                                default => 'gray',
                            }),
                    ])
                    ->columns(4),

                Infolists\Components\Section::make('Pricing')
                    ->schema([
                        Infolists\Components\TextEntry::make('unit_price')
                            ->label('Unit Price')
                            ->money('LKR'),
                        Infolists\Components\TextEntry::make('pack_price')
                            ->label('Pack Price')
                            ->money('LKR'),
                        Infolists\Components\TextEntry::make('stock_value')
                            ->label('Stock Value')
                            ->money('LKR')
                            ->weight('bold'),
                    ])
                    ->columns(3),

                Infolists\Components\Section::make('Storage')
                    ->schema([
                        Infolists\Components\TextEntry::make('medicine.storage_conditions')
                            ->label('Storage Conditions')
                            ->placeholder('No special conditions'),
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
            'index' => Pages\ListMedicineStock::route('/'),
            'view' => Pages\ViewMedicineStock::route('/{record}'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $lowStockCount = MedicineVariant::where('is_active', true)
            ->whereRaw('stock_quantity <= reorder_level')
            ->count();

        return $lowStockCount > 0 ? (string) $lowStockCount : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }
}
