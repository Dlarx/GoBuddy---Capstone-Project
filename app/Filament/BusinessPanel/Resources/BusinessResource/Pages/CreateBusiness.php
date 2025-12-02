<?php

namespace App\Filament\BusinessPanel\Resources\BusinessResource\Pages;

use App\Filament\BusinessPanel\Resources\BusinessResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBusiness extends CreateRecord
{
    protected static string $resource = BusinessResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return BusinessResource::mutateFormDataBeforeSave($data);
    }
}
