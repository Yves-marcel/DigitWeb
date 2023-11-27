<?php

namespace App\Filament\Resources\HelpdeskCategoryResource\Pages;

use App\Filament\Resources\HelpdeskCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHelpdeskCategory extends EditRecord
{
    protected static string $resource = HelpdeskCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
            Actions\ForceDeleteAction::make(),
            Actions\RestoreAction::make(),
        ];
    }
}
