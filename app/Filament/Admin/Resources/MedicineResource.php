<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\MedicineResource\Pages;
use App\Models\Medicine;
use App\Models\MedicineCategory;
use App\Models\MedicineVariant;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MedicineResource extends Resource
{
    protected static ?string $model = Medicine::class;

    protected static ?string $navigationIcon = 'heroicon-o-beaker';

    protected static ?string $navigationGroup = 'Clinic Management';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Medicines';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Medicine')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Basic Information')
                            ->schema([
                                Forms\Components\Section::make()
                                    ->schema([
                                        Forms\Components\TextInput::make('name')
                                            ->required()
                                            ->maxLength(255)
                                            ->placeholder('e.g., Amoxicillin'),

                                        Forms\Components\TextInput::make('generic_name')
                                            ->maxLength(255)
                                            ->placeholder('e.g., Amoxicillin Trihydrate'),

                                        Forms\Components\Select::make('medicine_category_id')
                                            ->label('Category')
                                            ->relationship('category', 'name')
                                            ->searchable()
                                            ->preload()
                                            ->createOptionForm([
                                                Forms\Components\TextInput::make('name')
                                                    ->required()
                                                    ->maxLength(255),
                                                Forms\Components\TextInput::make('slug')
                                                    ->required()
                                                    ->maxLength(255),
                                            ])
                                            ->required(),

                                        Forms\Components\Select::make('dosage_form')
                                            ->options(Medicine::DOSAGE_FORMS)
                                            ->required()
                                            ->default('tablet')
                                            ->searchable(),

                                        Forms\Components\TextInput::make('strength')
                                            ->maxLength(50)
                                            ->placeholder('e.g., 250mg, 500mg'),

                                        Forms\Components\TextInput::make('manufacturer')
                                            ->maxLength(255)
                                            ->placeholder('Manufacturer name'),

                                        Forms\Components\Toggle::make('requires_prescription')
                                            ->label('Requires Prescription')
                                            ->default(true)
                                            ->helperText('Most medicines require a prescription'),

                                        Forms\Components\Toggle::make('is_active')
                                            ->label('Active')
                                            ->default(true)
                                            ->helperText('Inactive medicines will not appear in prescriptions'),

                                        Forms\Components\TextInput::make('storage_conditions')
                                            ->maxLength(255)
                                            ->placeholder('e.g., Store below 25°C, Keep refrigerated')
                                            ->columnSpanFull(),

                                        Forms\Components\Textarea::make('description')
                                            ->rows(3)
                                            ->maxLength(2000)
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(2),
                            ]),

                        Forms\Components\Tabs\Tab::make('Variants')
                            ->schema([
                                Forms\Components\Section::make('Medicine Variants')
                                    ->description('Each variant tracks stock in individual units (tablets, ml, etc.). Enter unit price for accurate dispensing.')
                                    ->schema([
                                        Forms\Components\Repeater::make('variants')
                                            ->relationship()
                                            ->schema([
                                                Forms\Components\TextInput::make('variant_name')
                                                    ->label('Variant Name')
                                                    ->required()
                                                    ->placeholder('e.g., Strip of 10, Bottle 100ml')
                                                    ->maxLength(100),

                                                Forms\Components\Grid::make(3)
                                                    ->schema([
                                                        Forms\Components\TextInput::make('pack_size')
                                                            ->label('Pack Size')
                                                            ->numeric()
                                                            ->minValue(1)
                                                            ->default(1)
                                                            ->required()
                                                            ->live(onBlur: true)
                                                            ->afterStateUpdated(function (Forms\Get $get, Forms\Set $set) {
                                                                $packSize = (int) $get('pack_size') ?: 1;
                                                                $unitPrice = (float) $get('unit_price') ?: 0;
                                                                $unitCost = (float) $get('unit_cost') ?: 0;
                                                                $set('pack_price', round($unitPrice * $packSize, 2));
                                                                $set('pack_cost', round($unitCost * $packSize, 2));
                                                            })
                                                            ->helperText('Units per pack'),

                                                        Forms\Components\TextInput::make('unit')
                                                            ->required()
                                                            ->placeholder('e.g., tablets, ml')
                                                            ->maxLength(50)
                                                            ->helperText('Unit type'),

                                                        Forms\Components\Toggle::make('is_active')
                                                            ->label('Active')
                                                            ->default(true),
                                                    ]),

                                                Forms\Components\Fieldset::make('Unit Pricing')
                                                    ->schema([
                                                        Forms\Components\TextInput::make('unit_price')
                                                            ->label('Selling Price / Unit')
                                                            ->required()
                                                            ->numeric()
                                                            ->prefix('Rs.')
                                                            ->minValue(0)
                                                            ->live(onBlur: true)
                                                            ->afterStateUpdated(function (Forms\Get $get, Forms\Set $set) {
                                                                $packSize = (int) $get('pack_size') ?: 1;
                                                                $unitPrice = (float) $get('unit_price') ?: 0;
                                                                $set('pack_price', round($unitPrice * $packSize, 2));
                                                            })
                                                            ->helperText('Price per single tablet/ml'),

                                                        Forms\Components\TextInput::make('unit_cost')
                                                            ->label('Cost / Unit')
                                                            ->numeric()
                                                            ->prefix('Rs.')
                                                            ->minValue(0)
                                                            ->default(0)
                                                            ->live(onBlur: true)
                                                            ->afterStateUpdated(function (Forms\Get $get, Forms\Set $set) {
                                                                $packSize = (int) $get('pack_size') ?: 1;
                                                                $unitCost = (float) $get('unit_cost') ?: 0;
                                                                $set('pack_cost', round($unitCost * $packSize, 2));
                                                            })
                                                            ->helperText('Your cost per unit'),
                                                    ])
                                                    ->columns(2),

                                                Forms\Components\Fieldset::make('Pack Pricing (Auto-calculated)')
                                                    ->schema([
                                                        Forms\Components\TextInput::make('pack_price')
                                                            ->label('Pack Selling Price')
                                                            ->numeric()
                                                            ->prefix('Rs.')
                                                            ->disabled()
                                                            ->dehydrated()
                                                            ->helperText('Unit price x Pack size'),

                                                        Forms\Components\TextInput::make('pack_cost')
                                                            ->label('Pack Cost')
                                                            ->numeric()
                                                            ->prefix('Rs.')
                                                            ->disabled()
                                                            ->dehydrated()
                                                            ->helperText('Unit cost x Pack size'),
                                                    ])
                                                    ->columns(2),

                                                Forms\Components\Fieldset::make('Stock & Inventory')
                                                    ->schema([
                                                        Forms\Components\TextInput::make('stock_quantity')
                                                            ->label('Current Stock (Units)')
                                                            ->required()
                                                            ->numeric()
                                                            ->default(0)
                                                            ->minValue(0)
                                                            ->helperText('Total individual units in stock'),

                                                        Forms\Components\TextInput::make('reorder_level')
                                                            ->label('Reorder Level (Units)')
                                                            ->numeric()
                                                            ->default(10)
                                                            ->minValue(0)
                                                            ->helperText('Alert when stock falls below'),
                                                    ])
                                                    ->columns(2),

                                            ])
                                            ->columns(1)
                                            ->defaultItems(1)
                                            ->minItems(1)
                                            ->reorderable(false)
                                            ->collapsible()
                                            ->itemLabel(function (array $state): ?string {
                                                $name = $state['variant_name'] ?? 'New Variant';
                                                $stock = $state['stock_quantity'] ?? 0;
                                                $unit = $state['unit'] ?? 'units';
                                                return $name . ' (Stock: ' . $stock . ' ' . $unit . ')';
                                            }),
                                    ]),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->description(fn (Medicine $record): string => $record->strength ?? ''),

                Tables\Columns\TextColumn::make('generic_name')
                    ->searchable()
                    ->toggleable()
                    ->placeholder('—'),

                Tables\Columns\TextColumn::make('category.name')
                    ->label('Category')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('dosage_form')
                    ->badge()
                    ->color('gray')
                    ->formatStateUsing(fn (string $state): string => Medicine::DOSAGE_FORMS[$state] ?? $state)
                    ->toggleable(),

                Tables\Columns\TextColumn::make('total_stock')
                    ->label('Stock')
                    ->getStateUsing(fn (Medicine $record) => $record->total_stock)
                    ->color(fn (Medicine $record): string => match (true) {
                        $record->total_stock === 0 => 'danger',
                        $record->hasLowStock() => 'warning',
                        default => 'success',
                    }),

                Tables\Columns\TextColumn::make('min_unit_price')
                    ->label('Unit Price')
                    ->money('LKR')
                    ->placeholder('No variants')
                    ->description(fn (Medicine $record): string => $record->min_pack_price ? 'Pack: Rs. ' . number_format($record->min_pack_price, 2) : ''),

                Tables\Columns\TextColumn::make('variants_count')
                    ->counts('variants')
                    ->label('Variants')
                    ->toggleable(),

                Tables\Columns\IconColumn::make('requires_prescription')
                    ->boolean()
                    ->label('Rx')
                    ->trueIcon('heroicon-o-clipboard-document-check')
                    ->falseIcon('heroicon-o-x-mark'),

                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->label('Active'),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('name')
            ->filters([
                Tables\Filters\SelectFilter::make('medicine_category_id')
                    ->label('Category')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->multiple(),

                Tables\Filters\SelectFilter::make('dosage_form')
                    ->label('Dosage Form')
                    ->options(Medicine::DOSAGE_FORMS)
                    ->multiple(),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active Status'),

                Tables\Filters\TernaryFilter::make('requires_prescription')
                    ->label('Prescription Required'),

                Tables\Filters\Filter::make('low_stock')
                    ->label('Low Stock')
                    ->query(fn (Builder $query) => $query->whereHas('variants', function ($q) {
                        $q->whereColumn('stock_quantity', '<=', 'reorder_level')
                          ->where('stock_quantity', '>', 0)
                          ->where('is_active', true);
                    })),

                Tables\Filters\Filter::make('out_of_stock')
                    ->label('Out of Stock')
                    ->query(fn (Builder $query) => $query->whereDoesntHave('variants', function ($q) {
                        $q->where('stock_quantity', '>', 0)->where('is_active', true);
                    })),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListMedicines::route('/'),
            'create' => Pages\CreateMedicine::route('/create'),
            'edit' => Pages\EditMedicine::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $lowStockCount = Medicine::whereHas('variants', function ($q) {
            $q->whereColumn('stock_quantity', '<=', 'reorder_level')
              ->where('is_active', true);
        })->count();

        return $lowStockCount > 0 ? (string) $lowStockCount : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}
