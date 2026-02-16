<?php

namespace App\Filament\Vet\Resources\PrescriptionResource\Pages;

use App\Filament\Vet\Resources\PrescriptionResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;

class CreatePrescription extends CreateRecord
{
    protected static string $resource = PrescriptionResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['prescription_number'] = 'RX-' . strtoupper(Str::random(8));
        $data['status'] = 'active';

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
