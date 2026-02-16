<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\StockEntryResource\Pages;
use App\Models\StockEntry;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Medicine;
use App\Models\MedicineVariant;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class StockEntryResource extends Resource
{
    protected static ?string $model = StockEntry::class;

    protected static ?string $navigationIcon = 'heroicon-o-archive-box-arrow-down';

    protected static ?string $navigationGroup = 'Inventory';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Stock Entries';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Entry Information')
                    ->schema([
                        Forms\Components\TextInput::make('entry_number')
                            ->default(fn () => StockEntry::generateEntryNumber())
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(20)
                            ->disabled(fn ($context) => $context === 'edit'),

                        Forms\Components\Select::make('entry_type')
                            ->label('Entry Type')
                            ->options(StockEntry::ENTRY_TYPES)
                            ->required()
                            ->default(StockEntry::TYPE_PRODUCT)
                            ->live()
                            ->disabled(fn ($context) => $context === 'edit')
                            ->helperText('Select whether this is a product or medicine stock entry'),

                        Forms\Components\DatePicker::make('received_date')
                            ->required()
                            ->default(now()),

                        Forms\Components\TextInput::make('supplier_name')
                            ->maxLength(255)
                            ->placeholder('Supplier name'),

                        Forms\Components\TextInput::make('supplier_contact')
                            ->maxLength(255)
                            ->placeholder('Phone or email'),

                        Forms\Components\Textarea::make('notes')
                            ->rows(2)
                            ->maxLength(1000)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                // Product Stock Items - shown when entry_type is 'product'
                Forms\Components\Section::make('Product Items')
                    ->schema([
                        Forms\Components\Repeater::make('productItems')
                            ->relationship()
                            ->schema([
                                Forms\Components\Select::make('product_id')
                                    ->label('Product')
                                    ->options(Product::query()->where('is_active', true)->pluck('name', 'id'))
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->live()
                                    ->afterStateUpdated(fn (Forms\Set $set) => $set('variant_id', null)),

                                Forms\Components\Select::make('variant_id')
                                    ->label('Variant')
                                    ->options(function (Forms\Get $get) {
                                        $productId = $get('product_id');
                                        if (!$productId) {
                                            return [];
                                        }
                                        return ProductVariant::query()
                                            ->where('product_id', $productId)
                                            ->where('is_active', true)
                                            ->pluck('variant_name', 'id');
                                    })
                                    ->required()
                                    ->searchable()
                                    ->preload(),

                                Forms\Components\TextInput::make('quantity')
                                    ->label('Quantity')
                                    ->required()
                                    ->numeric()
                                    ->minValue(1)
                                    ->default(1),

                                Forms\Components\TextInput::make('unit_cost')
                                    ->label('Unit Cost')
                                    ->required()
                                    ->numeric()
                                    ->prefix('Rs.')
                                    ->minValue(0),
                            ])
                            ->columns(4)
                            ->defaultItems(1)
                            ->minItems(1)
                            ->reorderable(false)
                            ->collapsible()
                            ->itemLabel(function (array $state): ?string {
                                if (!empty($state['product_id'])) {
                                    $product = Product::find($state['product_id']);
                                    $variant = !empty($state['variant_id']) ? ProductVariant::find($state['variant_id']) : null;
                                    $name = $product ? $product->name : 'Unknown';
                                    if ($variant) {
                                        $name .= ' - ' . $variant->variant_name;
                                    }
                                    return $name . ' (Qty: ' . ($state['quantity'] ?? 0) . ')';
                                }
                                return 'New Item';
                            }),
                    ])
                    ->visible(fn (Forms\Get $get): bool => $get('entry_type') === StockEntry::TYPE_PRODUCT),

                // Medicine Stock Items - shown when entry_type is 'medicine'
                Forms\Components\Section::make('Medicine Items')
                    ->schema([
                        Forms\Components\Repeater::make('medicineItems')
                            ->relationship()
                            ->schema([
                                Forms\Components\Select::make('medicine_id')
                                    ->label('Medicine')
                                    ->options(Medicine::query()->where('is_active', true)->pluck('name', 'id'))
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->live()
                                    ->afterStateUpdated(fn (Forms\Set $set) => $set('variant_id', null)),

                                Forms\Components\Select::make('variant_id')
                                    ->label('Variant')
                                    ->options(function (Forms\Get $get) {
                                        $medicineId = $get('medicine_id');
                                        if (!$medicineId) {
                                            return [];
                                        }
                                        return MedicineVariant::query()
                                            ->where('medicine_id', $medicineId)
                                            ->where('is_active', true)
                                            ->get()
                                            ->mapWithKeys(fn ($v) => [$v->id => $v->variant_name . ' (' . $v->pack_size . ' ' . $v->unit . '/pack)']);
                                    })
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->live(),

                                Forms\Components\TextInput::make('packs_received')
                                    ->label('Packs Received')
                                    ->required()
                                    ->numeric()
                                    ->minValue(1)
                                    ->default(1)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (Forms\Get $get, Forms\Set $set) {
                                        $variantId = $get('variant_id');
                                        $packs = (int) $get('packs_received') ?: 0;
                                        if ($variantId) {
                                            $variant = MedicineVariant::find($variantId);
                                            if ($variant) {
                                                $totalUnits = $packs * $variant->pack_size;
                                                $set('units_added', $totalUnits);
                                            }
                                        }
                                    })
                                    ->helperText(function (Forms\Get $get): string {
                                        $variantId = $get('variant_id');
                                        $packs = (int) $get('packs_received') ?: 0;
                                        if ($variantId && $packs > 0) {
                                            $variant = MedicineVariant::find($variantId);
                                            if ($variant) {
                                                $totalUnits = $packs * $variant->pack_size;
                                                return "= {$totalUnits} {$variant->unit} will be added to stock";
                                            }
                                        }
                                        return 'Select variant first';
                                    }),

                                Forms\Components\TextInput::make('units_added')
                                    ->label('Total Units')
                                    ->numeric()
                                    ->disabled()
                                    ->dehydrated()
                                    ->helperText('Auto-calculated from packs'),

                                Forms\Components\TextInput::make('pack_cost')
                                    ->label('Cost / Pack')
                                    ->required()
                                    ->numeric()
                                    ->prefix('Rs.')
                                    ->minValue(0)
                                    ->helperText('Cost per pack from supplier'),
                            ])
                            ->columns(5)
                            ->defaultItems(1)
                            ->minItems(1)
                            ->reorderable(false)
                            ->collapsible()
                            ->itemLabel(function (array $state): ?string {
                                if (!empty($state['medicine_id'])) {
                                    $medicine = Medicine::find($state['medicine_id']);
                                    $variant = !empty($state['variant_id']) ? MedicineVariant::find($state['variant_id']) : null;
                                    $name = $medicine ? $medicine->name : 'Unknown';
                                    if ($variant) {
                                        $name .= ' - ' . $variant->variant_name;
                                    }
                                    $packs = $state['packs_received'] ?? 0;
                                    $units = $state['units_added'] ?? 0;
                                    return $name . " ({$packs} packs = {$units} units)";
                                }
                                return 'New Item';
                            }),
                    ])
                    ->visible(fn (Forms\Get $get): bool => $get('entry_type') === StockEntry::TYPE_MEDICINE),

                Forms\Components\Section::make('Summary')
                    ->schema([
                        Forms\Components\Placeholder::make('total_amount_display')
                            ->label('Total Amount')
                            ->content(function (Forms\Get $get): string {
                                $entryType = $get('entry_type');
                                $total = 0;

                                if ($entryType === StockEntry::TYPE_PRODUCT) {
                                    $items = $get('productItems') ?? [];
                                    foreach ($items as $item) {
                                        $total += ($item['quantity'] ?? 0) * ($item['unit_cost'] ?? 0);
                                    }
                                } else {
                                    $items = $get('medicineItems') ?? [];
                                    foreach ($items as $item) {
                                        $total += ($item['packs_received'] ?? 0) * ($item['pack_cost'] ?? 0);
                                    }
                                }

                                return 'Rs. ' . number_format($total, 2);
                            }),
                    ])
                    ->hidden(fn ($context) => $context === 'create'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('entry_number')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('entry_type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        StockEntry::TYPE_PRODUCT => 'info',
                        StockEntry::TYPE_MEDICINE => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => StockEntry::ENTRY_TYPES[$state] ?? $state),

                Tables\Columns\TextColumn::make('supplier_name')
                    ->searchable()
                    ->placeholder('No supplier')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('received_date')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('item_count')
                    ->label('Items')
                    ->getStateUsing(fn (StockEntry $record): int => $record->item_count),

                Tables\Columns\TextColumn::make('total_amount')
                    ->money('LKR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('receivedBy.name')
                    ->label('Received By')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('entry_type')
                    ->label('Entry Type')
                    ->options(StockEntry::ENTRY_TYPES),

                Tables\Filters\Filter::make('received_date')
                    ->form([
                        Forms\Components\DatePicker::make('from')
                            ->label('From Date'),
                        Forms\Components\DatePicker::make('until')
                            ->label('Until Date'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('received_date', '>=', $date),
                            )
                            ->when(
                                $data['until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('received_date', '<=', $date),
                            );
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStockEntries::route('/'),
            'create' => Pages\CreateStockEntry::route('/create'),
            'view' => Pages\ViewStockEntry::route('/{record}'),
            'edit' => Pages\EditStockEntry::route('/{record}/edit'),
        ];
    }
}
