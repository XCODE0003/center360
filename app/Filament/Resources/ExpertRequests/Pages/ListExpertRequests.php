<?php

namespace App\Filament\Resources\ExpertRequests\Pages;

use App\Filament\Resources\ExpertRequests\ExpertRequestResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListExpertRequests extends ListRecords
{
    protected static string $resource = ExpertRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
