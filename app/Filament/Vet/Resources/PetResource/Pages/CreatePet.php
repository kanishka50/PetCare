<?php

namespace App\Filament\Vet\Resources\PetResource\Pages;

use App\Filament\Vet\Resources\PetResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePet extends CreateRecord
{
    protected static string $resource = PetResource::class;
}
