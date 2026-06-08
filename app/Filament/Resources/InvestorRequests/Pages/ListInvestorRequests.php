<?php

namespace App\Filament\Resources\InvestorRequests\Pages;

use App\Filament\Resources\InvestorRequests\InvestorRequestResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListInvestorRequests extends ListRecords
{
    protected static string $resource = InvestorRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
