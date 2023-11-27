<?php

namespace App\Filament\Resources\HelpdeskQuestionResource\Pages;

use App\Filament\Resources\HelpdeskQuestionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHelpdeskQuestion extends EditRecord
{
    protected static string $resource = HelpdeskQuestionResource::class;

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
