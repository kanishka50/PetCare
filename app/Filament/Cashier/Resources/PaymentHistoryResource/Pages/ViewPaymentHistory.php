<?php

namespace App\Filament\Cashier\Resources\PaymentHistoryResource\Pages;

use App\Filament\Cashier\Resources\PaymentHistoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewPaymentHistory extends ViewRecord
{
    protected static string $resource = PaymentHistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('print_receipt')
                ->label('Print Receipt')
                ->icon('heroicon-o-printer')
                ->color('gray'),
        ];
    }
}
