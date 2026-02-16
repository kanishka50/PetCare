<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\ProductResource\Pages;
use App\Filament\Admin\Resources\ProductResource\RelationManagers;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?string $navigationGroup = 'Shop Management';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Product')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Basic Information')
                            ->schema([
                                Forms\Components\Section::make()
                                    ->schema([
                                        Forms\Components\TextInput::make('name')
                                            ->required()
                                            ->maxLength(255),

                                        Forms\Components\Select::make('category_id')
                                            ->label('Category')
                                            ->options(function () {
                                                return Category::query()
                                                    ->with('parent')
                                                    ->get()
                                                    ->mapWithKeys(function ($category) {
                                                        $name = $category->parent
                                                            ? $category->parent->name . ' → ' . $category->name
                                                            : $category->name;
                                                        return [$category->id => $name];
                                                    });
                                            })
                                            ->required()
                                            ->searchable(),

                                        Forms\Components\Select::make('brand_id')
                                            ->label('Brand')
                                            ->options(Brand::query()->where('is_active', true)->pluck('name', 'id'))
                                            ->searchable()
                                            ->preload()
                                            ->placeholder('Select brand (optional)'),

                                        Forms\Components\Toggle::make('is_active')
                                            ->label('Active')
                                            ->default(true)
                                            ->helperText('Inactive products will not be shown in shop'),

                                        Forms\Components\Textarea::make('description')
                                            ->rows(4)
                                            ->maxLength(2000)
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(2),
                            ]),

                        Forms\Components\Tabs\Tab::make('Variants & Pricing')
                            ->schema([
                                Forms\Components\Section::make('Product Variants')
                                    ->description('Each product must have at least one variant. Variants store price, cost, and stock.')
                                    ->schema([
                                        Forms\Components\Repeater::make('variants')
                                            ->relationship()
                                            ->schema([
                                                Forms\Components\TextInput::make('variant_name')
                                                    ->label('Variant Name')
                                                    ->required()
                                                    ->placeholder('e.g., 1kg, 5kg, Small, Large')
                                                    ->maxLength(100),

                                                Forms\Components\TextInput::make('price')
                                                    ->label('Selling Price')
                                                    ->required()
                                                    ->numeric()
                                                    ->prefix('Rs.')
                                                    ->minValue(0),

                                                Forms\Components\TextInput::make('cost_price')
                                                    ->label('Cost Price')
                                                    ->numeric()
                                                    ->prefix('Rs.')
                                                    ->minValue(0)
                                                    ->default(0)
                                                    ->helperText('Updated via stock entries'),

                                                Forms\Components\TextInput::make('stock_quantity')
                                                    ->label('Stock')
                                                    ->required()
                                                    ->numeric()
                                                    ->default(0)
                                                    ->minValue(0),

                                                Forms\Components\TextInput::make('reorder_level')
                                                    ->label('Reorder Level')
                                                    ->numeric()
                                                    ->default(10)
                                                    ->minValue(0)
                                                    ->helperText('Alert when stock falls below'),

                                                Forms\Components\Grid::make(3)
                                                    ->schema([
                                                        Forms\Components\TextInput::make('discount_percentage')
                                                            ->label('Discount %')
                                                            ->numeric()
                                                            ->suffix('%')
                                                            ->minValue(0)
                                                            ->maxValue(100),

                                                        Forms\Components\DatePicker::make('discount_start_date')
                                                            ->label('Discount Start'),

                                                        Forms\Components\DatePicker::make('discount_end_date')
                                                            ->label('Discount End'),
                                                    ]),

                                                Forms\Components\Toggle::make('is_active')
                                                    ->label('Active')
                                                    ->default(true),
                                            ])
                                            ->columns(2)
                                            ->defaultItems(1)
                                            ->minItems(1)
                                            ->reorderable(false)
                                            ->collapsible()
                                            ->itemLabel(fn (array $state): ?string => $state['variant_name'] ?? 'New Variant'),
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
                    ->limit(30),

                Tables\Columns\TextColumn::make('category.name')
                    ->sortable()
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('brand.name')
                    ->sortable()
                    ->placeholder('No Brand')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('price_range')
                    ->label('Price')
                    ->getStateUsing(fn (Product $record) => $record->price_range),

                Tables\Columns\TextColumn::make('total_stock')
                    ->label('Stock')
                    ->getStateUsing(fn (Product $record) => $record->total_stock)
                    ->color(fn (Product $record): string => match (true) {
                        $record->total_stock === 0 => 'danger',
                        $record->hasLowStock() => 'warning',
                        default => 'success',
                    }),

                Tables\Columns\TextColumn::make('variants_count')
                    ->counts('variants')
                    ->label('Variants')
                    ->toggleable(),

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
                Tables\Filters\SelectFilter::make('category_id')
                    ->label('Category')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload(),

                Tables\Filters\SelectFilter::make('brand_id')
                    ->label('Brand')
                    ->relationship('brand', 'name')
                    ->searchable()
                    ->preload(),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active Status'),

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
            RelationManagers\ImagesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $lowStockCount = Product::whereHas('variants', function ($q) {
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
