<?php

namespace App\Filament\Admin\Resources\StockEntryResource\Pages;

use App\Filament\Admin\Resources\StockEntryResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewStockEntry extends ViewRecord
{
    protected static string $resource = StockEntryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
