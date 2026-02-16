<?php

namespace App\Filament\Admin\Resources\VetResource\Pages;

use App\Filament\Admin\Resources\VetResource;
use Filament\Resources\Pages\CreateRecord;

class CreateVet extends CreateRecord
{
    protected static string $resource = VetResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['role'] = 'vet';
        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
