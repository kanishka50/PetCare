<?php

namespace App\Filament\Admin\Resources\StockEntryResource\Pages;

use App\Filament\Admin\Resources\StockEntryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListStockEntries extends ListRecords
{
    protected static string $resource = StockEntryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
