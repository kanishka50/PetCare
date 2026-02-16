<?php

namespace App\Filament\Pharmacy\Resources\DispensingHistoryResource\Pages;

use App\Filament\Pharmacy\Resources\DispensingHistoryResource;
use Filament\Resources\Pages\ViewRecord;

class ViewDispensingHistory extends ViewRecord
{
    protected static string $resource = DispensingHistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
