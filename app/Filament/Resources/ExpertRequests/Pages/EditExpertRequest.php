<?php

namespace App\Filament\Resources\ExpertRequests\Pages;

use App\Filament\Resources\ExpertRequests\ExpertRequestResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditExpertRequest extends EditRecord
{
    protected static string $resource = ExpertRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
