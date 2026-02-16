<?php

namespace App\Filament\Cashier\Resources\PaymentHistoryResource\Pages;

use App\Filament\Cashier\Resources\PaymentHistoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPaymentHistory extends ListRecords
{
    protected static string $resource = PaymentHistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
