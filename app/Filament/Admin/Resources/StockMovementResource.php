<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\StockMovementResource\Pages;
use App\Models\StockMovement;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class StockMovementResource extends Resource
{
    protected static ?string $model = StockMovement::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrows-right-left';

    protected static ?string $navigationGroup = 'Inventory';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Stock Movements';

    public static function canCreate(): bool
    {
        return false; // Read-only resource - movements are auto-created
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Movement Details')
                    ->schema([
                        Forms\Components\TextInput::make('variant.product.name')
                            ->label('Product')
                            ->disabled(),

                        Forms\Components\TextInput::make('variant.variant_name')
                            ->label('Variant')
                            ->disabled(),

                        Forms\Components\TextInput::make('movement_type')
                            ->label('Type')
                            ->disabled()
                            ->formatStateUsing(fn ($state) => match ($state) {
                                'stock_in' => 'Stock In',
                                'sale' => 'Sale',
                                'adjustment' => 'Adjustment',
                                'return' => 'Return',
                                'damaged' => 'Damaged',
                                'expired' => 'Expired',
                                default => ucfirst($state),
                            }),

                        Forms\Components\TextInput::make('quantity')
                            ->disabled(),

                        Forms\Components\TextInput::make('quantity_before')
                            ->label('Stock Before')
                            ->disabled(),

                        Forms\Components\TextInput::make('quantity_after')
                            ->label('Stock After')
                            ->disabled(),

                        Forms\Components\TextInput::make('unit_cost')
                            ->label('Unit Cost')
                            ->prefix('Rs.')
                            ->disabled(),

                        Forms\Components\TextInput::make('reference_type')
                            ->label('Reference Type')
                            ->disabled()
                            ->formatStateUsing(fn ($state) => $state ? ucfirst(str_replace('_', ' ', $state)) : 'N/A'),

                        Forms\Components\TextInput::make('reference_id')
                            ->label('Reference ID')
                            ->disabled(),

                        Forms\Components\Textarea::make('notes')
                            ->disabled()
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('createdBy.name')
                            ->label('Created By')
                            ->disabled(),

                        Forms\Components\DateTimePicker::make('created_at')
                            ->label('Date/Time')
                            ->disabled(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date/Time')
                    ->dateTime('M j, Y H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('variant.product.name')
                    ->label('Product')
                    ->searchable()
                    ->sortable()
                    ->limit(25),

                Tables\Columns\TextColumn::make('variant.variant_name')
                    ->label('Variant')
                    ->searchable(),

                Tables\Columns\TextColumn::make('movement_type')
                    ->label('Type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'stock_in' => 'success',
                        'sale' => 'info',
                        'adjustment' => 'warning',
                        'return' => 'primary',
                        'damaged' => 'danger',
                        'expired' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'stock_in' => 'Stock In',
                        'sale' => 'Sale',
                        'adjustment' => 'Adjustment',
                        'return' => 'Return',
                        'damaged' => 'Damaged',
                        'expired' => 'Expired',
                        default => ucfirst($state),
                    }),

                Tables\Columns\TextColumn::make('quantity')
                    ->label('Qty')
                    ->alignCenter()
                    ->color(fn (StockMovement $record): string => $record->quantity > 0 ? 'success' : 'danger')
                    ->formatStateUsing(fn (int $state): string => $state > 0 ? '+' . $state : (string)$state),

                Tables\Columns\TextColumn::make('quantity_before')
                    ->label('Before')
                    ->alignCenter()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('quantity_after')
                    ->label('After')
                    ->alignCenter()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('unit_cost')
                    ->label('Cost')
                    ->money('LKR')
                    ->placeholder('-')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('reference_type')
                    ->label('Reference')
                    ->placeholder('Manual')
                    ->formatStateUsing(fn (?string $state): string => $state ? ucfirst(str_replace('_', ' ', $state)) : 'Manual')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('createdBy.name')
                    ->label('By')
                    ->placeholder('System')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('notes')
                    ->limit(30)
                    ->tooltip(fn ($state) => $state)
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('movement_type')
                    ->label('Movement Type')
                    ->options([
                        'stock_in' => 'Stock In',
                        'sale' => 'Sale',
                        'adjustment' => 'Adjustment',
                        'return' => 'Return',
                        'damaged' => 'Damaged',
                        'expired' => 'Expired',
                    ]),

                Tables\Filters\SelectFilter::make('product')
                    ->label('Product')
                    ->options(Product::query()->where('is_active', true)->pluck('name', 'id'))
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['value'],
                            fn (Builder $query, $productId): Builder => $query->whereHas('variant', fn ($q) => $q->where('product_id', $productId))
                        );
                    })
                    ->searchable(),

                Tables\Filters\SelectFilter::make('reference_type')
                    ->label('Reference Type')
                    ->options([
                        'stock_entry' => 'Stock Entry',
                        'order' => 'Order',
                        'appointment' => 'Appointment',
                    ]),

                Tables\Filters\Filter::make('created_at')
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
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    }),

                Tables\Filters\Filter::make('incoming')
                    ->label('Incoming Only')
                    ->query(fn (Builder $query): Builder => $query->whereIn('movement_type', ['stock_in', 'return'])),

                Tables\Filters\Filter::make('outgoing')
                    ->label('Outgoing Only')
                    ->query(fn (Builder $query): Builder => $query->whereIn('movement_type', ['sale', 'damaged', 'expired'])),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                // No bulk actions for read-only resource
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
            'index' => Pages\ListStockMovements::route('/'),
            'view' => Pages\ViewStockMovement::route('/{record}'),
        ];
    }
}
