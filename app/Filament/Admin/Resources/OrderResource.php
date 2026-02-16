<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\OrderResource\Pages;
use App\Filament\Admin\Resources\OrderResource\RelationManagers;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

    protected static ?string $navigationGroup = 'Orders & Appointments';

    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'pending')->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Order Information')
                    ->schema([
                        Forms\Components\TextInput::make('order_number')
                            ->disabled(),

                        Forms\Components\Select::make('status')
                            ->options(function ($record) {
                                if (!$record) {
                                    return [
                                        'pending' => 'Pending',
                                        'confirmed' => 'Confirmed',
                                        'processing' => 'Processing',
                                        'shipped' => 'Shipped',
                                        'delivered' => 'Delivered',
                                        'cancelled' => 'Cancelled',
                                    ];
                                }

                                // Define valid transitions based on current status
                                $validTransitions = match ($record->status) {
                                    'pending' => ['pending', 'confirmed', 'cancelled'],
                                    'confirmed' => ['confirmed', 'processing', 'cancelled'],
                                    'processing' => ['processing', 'shipped', 'cancelled'],
                                    'shipped' => ['shipped', 'delivered'], // Cannot cancel after shipped
                                    'delivered' => ['delivered'], // Final state - no changes
                                    'cancelled' => ['cancelled'], // Final state - no changes
                                    default => ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'],
                                };

                                $allStatuses = [
                                    'pending' => 'Pending',
                                    'confirmed' => 'Confirmed',
                                    'processing' => 'Processing',
                                    'shipped' => 'Shipped',
                                    'delivered' => 'Delivered',
                                    'cancelled' => 'Cancelled',
                                ];

                                return array_intersect_key($allStatuses, array_flip($validTransitions));
                            })
                            ->required()
                            ->live()
                            ->helperText(function ($record) {
                                if (!$record) return null;
                                return match ($record->status) {
                                    'shipped' => 'Order has been shipped. Cannot be cancelled.',
                                    'delivered' => 'Order delivered. Status cannot be changed.',
                                    'cancelled' => 'Order cancelled. Status cannot be changed.',
                                    default => null,
                                };
                            }),

                        Forms\Components\Select::make('payment_status')
                            ->options([
                                'pending' => 'Pending',
                                'paid' => 'Paid',
                                'failed' => 'Failed',
                                'refunded' => 'Refunded',
                            ])
                            ->required(),

                        Forms\Components\Select::make('payment_method')
                            ->options([
                                'cod' => 'Cash on Delivery',
                                'card' => 'Credit/Debit Card',
                                'bank_transfer' => 'Bank Transfer',
                            ])
                            ->disabled(),

                        Forms\Components\TextInput::make('tracking_info')
                            ->label('Tracking Number')
                            ->placeholder('Enter tracking number when shipped')
                            ->maxLength(100),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Delivery Details')
                    ->schema([
                        Forms\Components\Textarea::make('delivery_address')
                            ->rows(2)
                            ->disabled(),

                        Forms\Components\TextInput::make('delivery_phone')
                            ->disabled(),

                        Forms\Components\Textarea::make('delivery_notes')
                            ->rows(2)
                            ->disabled(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Cancellation')
                    ->schema([
                        Forms\Components\Textarea::make('cancellation_reason')
                            ->rows(2)
                            ->required(fn (Forms\Get $get) => $get('status') === 'cancelled'),
                    ])
                    ->visible(fn (Forms\Get $get) => $get('status') === 'cancelled'),

                Forms\Components\Section::make('Financial Summary')
                    ->schema([
                        Forms\Components\TextInput::make('subtotal')
                            ->prefix('Rs.')
                            ->disabled(),

                        Forms\Components\TextInput::make('delivery_fee')
                            ->prefix('Rs.')
                            ->disabled(),

                        Forms\Components\TextInput::make('total_amount')
                            ->prefix('Rs.')
                            ->disabled(),
                    ])
                    ->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order_number')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('Order number copied'),

                Tables\Columns\TextColumn::make('customer.name')
                    ->searchable()
                    ->sortable()
                    ->description(fn (Order $record) => $record->customer?->email),

                Tables\Columns\TextColumn::make('items_count')
                    ->counts('items')
                    ->label('Items')
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('total_amount')
                    ->money('LKR')
                    ->sortable()
                    ->alignRight(),

                Tables\Columns\TextColumn::make('payment_method')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'cod' => 'COD',
                        'card' => 'Card',
                        'bank_transfer' => 'Bank',
                        default => ucfirst($state),
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'cod' => 'gray',
                        'card' => 'info',
                        'bank_transfer' => 'warning',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'confirmed' => 'info',
                        'processing' => 'primary',
                        'shipped' => 'success',
                        'delivered' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('payment_status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'paid' => 'success',
                        'failed' => 'danger',
                        'refunded' => 'gray',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('M j, Y H:i')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime('M j, Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'confirmed' => 'Confirmed',
                        'processing' => 'Processing',
                        'shipped' => 'Shipped',
                        'delivered' => 'Delivered',
                        'cancelled' => 'Cancelled',
                    ])
                    ->multiple(),

                Tables\Filters\SelectFilter::make('payment_status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'failed' => 'Failed',
                        'refunded' => 'Refunded',
                    ]),

                Tables\Filters\SelectFilter::make('payment_method')
                    ->options([
                        'cod' => 'Cash on Delivery',
                        'card' => 'Card',
                        'bank_transfer' => 'Bank Transfer',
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

                Tables\Filters\TernaryFilter::make('has_tracking')
                    ->label('Has Tracking')
                    ->queries(
                        true: fn (Builder $query) => $query->whereNotNull('tracking_info'),
                        false: fn (Builder $query) => $query->whereNull('tracking_info'),
                    ),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),

                    // Quick status update actions
                    Tables\Actions\Action::make('confirm')
                        ->label('Confirm Order')
                        ->icon('heroicon-o-check-circle')
                        ->color('info')
                        ->visible(fn (Order $record) => $record->status === 'pending')
                        ->requiresConfirmation()
                        ->action(function (Order $record) {
                            $record->update(['status' => 'confirmed']);
                            Notification::make()
                                ->title('Order confirmed')
                                ->success()
                                ->send();
                        }),

                    Tables\Actions\Action::make('process')
                        ->label('Start Processing')
                        ->icon('heroicon-o-cog')
                        ->color('primary')
                        ->visible(fn (Order $record) => $record->status === 'confirmed')
                        ->requiresConfirmation()
                        ->action(function (Order $record) {
                            $record->update(['status' => 'processing']);
                            Notification::make()
                                ->title('Order processing started')
                                ->success()
                                ->send();
                        }),

                    Tables\Actions\Action::make('ship')
                        ->label('Mark as Shipped')
                        ->icon('heroicon-o-truck')
                        ->color('success')
                        ->visible(fn (Order $record) => $record->status === 'processing')
                        ->form([
                            Forms\Components\TextInput::make('tracking_info')
                                ->label('Tracking Number')
                                ->placeholder('Enter tracking number (optional)')
                                ->maxLength(100),
                        ])
                        ->action(function (Order $record, array $data) {
                            $record->update([
                                'status' => 'shipped',
                                'tracking_info' => $data['tracking_info'] ?? $record->tracking_info,
                            ]);
                            Notification::make()
                                ->title('Order marked as shipped')
                                ->success()
                                ->send();
                        }),

                    Tables\Actions\Action::make('deliver')
                        ->label('Mark as Delivered')
                        ->icon('heroicon-o-home')
                        ->color('success')
                        ->visible(fn (Order $record) => $record->status === 'shipped')
                        ->requiresConfirmation()
                        ->action(function (Order $record) {
                            $updateData = ['status' => 'delivered'];
                            // Also mark COD orders as paid when delivered
                            if ($record->payment_method === 'cod' && $record->payment_status === 'pending') {
                                $updateData['payment_status'] = 'paid';
                                $updateData['paid_at'] = now();
                            }
                            $record->update($updateData);
                            Notification::make()
                                ->title('Order marked as delivered')
                                ->success()
                                ->send();
                        }),

                    Tables\Actions\Action::make('markPaid')
                        ->label('Mark as Paid')
                        ->icon('heroicon-o-banknotes')
                        ->color('success')
                        ->visible(fn (Order $record) => $record->payment_status === 'pending' && $record->payment_method === 'bank_transfer')
                        ->requiresConfirmation()
                        ->modalDescription('Confirm that payment has been received for this order?')
                        ->action(function (Order $record) {
                            $record->update([
                                'payment_status' => 'paid',
                                'paid_at' => now(),
                            ]);
                            Notification::make()
                                ->title('Payment confirmed')
                                ->success()
                                ->send();
                        }),

                    Tables\Actions\Action::make('cancel')
                        ->label('Cancel Order')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->visible(fn (Order $record) => in_array($record->status, ['pending', 'confirmed', 'processing']))
                        ->form([
                            Forms\Components\Textarea::make('cancellation_reason')
                                ->label('Reason for Cancellation')
                                ->required()
                                ->rows(3),
                        ])
                        ->action(function (Order $record, array $data) {
                            $record->update([
                                'status' => 'cancelled',
                                'cancellation_reason' => $data['cancellation_reason'],
                            ]);

                            // Restore stock
                            foreach ($record->items as $item) {
                                if ($item->variant) {
                                    $item->variant->increment('stock_quantity', $item->quantity);
                                }
                            }

                            Notification::make()
                                ->title('Order cancelled')
                                ->warning()
                                ->send();
                        }),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('confirm_selected')
                        ->label('Confirm Selected')
                        ->icon('heroicon-o-check-circle')
                        ->color('info')
                        ->requiresConfirmation()
                        ->action(function ($records) {
                            $count = 0;
                            foreach ($records as $record) {
                                if ($record->status === 'pending') {
                                    $record->update(['status' => 'confirmed']);
                                    $count++;
                                }
                            }
                            Notification::make()
                                ->title("$count orders confirmed")
                                ->success()
                                ->send();
                        }),

                    Tables\Actions\DeleteBulkAction::make()
                        ->visible(fn () => auth()->user()->role === 'admin'),
                ]),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Order Details')
                    ->schema([
                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('order_number')
                                    ->label('Order Number')
                                    ->copyable(),

                                Infolists\Components\TextEntry::make('customer.name')
                                    ->label('Customer'),

                                Infolists\Components\TextEntry::make('customer.email')
                                    ->label('Email')
                                    ->copyable(),
                            ]),

                        Infolists\Components\Grid::make(4)
                            ->schema([
                                Infolists\Components\TextEntry::make('status')
                                    ->badge()
                                    ->color(fn (string $state): string => match ($state) {
                                        'pending' => 'warning',
                                        'confirmed' => 'info',
                                        'processing' => 'primary',
                                        'shipped' => 'success',
                                        'delivered' => 'success',
                                        'cancelled' => 'danger',
                                        default => 'gray',
                                    }),

                                Infolists\Components\TextEntry::make('payment_status')
                                    ->badge()
                                    ->color(fn (string $state): string => match ($state) {
                                        'pending' => 'warning',
                                        'paid' => 'success',
                                        'failed' => 'danger',
                                        'refunded' => 'gray',
                                        default => 'gray',
                                    }),

                                Infolists\Components\TextEntry::make('payment_method')
                                    ->formatStateUsing(fn (string $state): string => match ($state) {
                                        'cod' => 'Cash on Delivery',
                                        'card' => 'Credit/Debit Card',
                                        'bank_transfer' => 'Bank Transfer',
                                        default => ucfirst($state),
                                    }),

                                Infolists\Components\TextEntry::make('created_at')
                                    ->dateTime('M j, Y H:i'),
                            ]),
                    ]),

                Infolists\Components\Section::make('Financial Summary')
                    ->schema([
                        Infolists\Components\Grid::make(4)
                            ->schema([
                                Infolists\Components\TextEntry::make('subtotal')
                                    ->money('LKR'),

                                Infolists\Components\TextEntry::make('delivery_fee')
                                    ->money('LKR'),

                                Infolists\Components\TextEntry::make('discount_amount')
                                    ->money('LKR')
                                    ->visible(fn ($record) => $record->discount_amount > 0),

                                Infolists\Components\TextEntry::make('total_amount')
                                    ->money('LKR')
                                    ->weight('bold'),
                            ]),

                        Infolists\Components\TextEntry::make('paid_at')
                            ->dateTime('M j, Y H:i')
                            ->visible(fn ($record) => $record->paid_at),
                    ]),

                Infolists\Components\Section::make('Delivery Information')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('delivery_address')
                                    ->columnSpan(2),

                                Infolists\Components\TextEntry::make('delivery_phone')
                                    ->copyable(),

                                Infolists\Components\TextEntry::make('tracking_info')
                                    ->label('Tracking Number')
                                    ->copyable()
                                    ->placeholder('Not available'),
                            ]),

                        Infolists\Components\TextEntry::make('delivery_notes')
                            ->visible(fn ($record) => $record->delivery_notes),
                    ]),

                Infolists\Components\Section::make('Stripe Payment')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('stripe_payment_intent_id')
                                    ->label('Payment Intent ID')
                                    ->copyable(),

                                Infolists\Components\TextEntry::make('stripe_charge_id')
                                    ->label('Charge ID')
                                    ->copyable(),
                            ]),
                    ])
                    ->visible(fn ($record) => $record->payment_method === 'card' && $record->stripe_payment_intent_id),

                Infolists\Components\Section::make('Cancellation')
                    ->schema([
                        Infolists\Components\TextEntry::make('cancellation_reason')
                            ->columnSpanFull(),
                    ])
                    ->visible(fn ($record) => $record->status === 'cancelled'),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\ItemsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'view' => Pages\ViewOrder::route('/{record}'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
