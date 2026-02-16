<?php

namespace App\Filament\Admin\Resources\StockMovementResource\Pages;

use App\Filament\Admin\Resources\StockMovementResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListStockMovements extends ListRecords
{
    protected static string $resource = StockMovementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // No create action - movements are auto-created
        ];
    }
}
