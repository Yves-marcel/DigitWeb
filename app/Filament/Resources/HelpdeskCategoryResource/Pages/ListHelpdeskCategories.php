<?php

namespace App\Filament\Resources\HelpdeskCategoryResource\Pages;

use App\Filament\Resources\HelpdeskCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHelpdeskCategories extends ListRecords
{
    protected static string $resource = HelpdeskCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
