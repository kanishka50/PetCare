<?php

namespace App\Filament\Pharmacy\Resources\DispensingHistoryResource\Pages;

use App\Filament\Pharmacy\Resources\DispensingHistoryResource;
use Filament\Resources\Pages\ListRecords;

class ListDispensingHistory extends ListRecords
{
    protected static string $resource = DispensingHistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
