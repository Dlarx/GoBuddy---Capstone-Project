<?php

namespace App\Filament\BusinessPanel\Resources\BusinessResource\Pages;

use App\Filament\BusinessPanel\Resources\BusinessResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBusiness extends EditRecord
{
    protected static string $resource = BusinessResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        return BusinessResource::mutateFormDataBeforeFill($data);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return BusinessResource::mutateFormDataBeforeSave($data);
    }
    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
