<?php

namespace App\Filament\Resources\HelpdeskQuestionResource\Pages;

use App\Filament\Resources\HelpdeskQuestionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHelpdeskQuestions extends ListRecords
{
    protected static string $resource = HelpdeskQuestionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
