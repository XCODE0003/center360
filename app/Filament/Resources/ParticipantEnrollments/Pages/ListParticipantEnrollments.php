<?php

namespace App\Filament\Resources\ParticipantEnrollments\Pages;

use App\Filament\Resources\ParticipantEnrollments\ParticipantEnrollmentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListParticipantEnrollments extends ListRecords
{
    protected static string $resource = ParticipantEnrollmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
