<?php

namespace App\Filament\Resources\InvestorRequests\Pages;

use App\Filament\Resources\InvestorRequests\InvestorRequestResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditInvestorRequest extends EditRecord
{
    protected static string $resource = InvestorRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
