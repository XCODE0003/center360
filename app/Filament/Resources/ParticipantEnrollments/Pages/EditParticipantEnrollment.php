<?php

namespace App\Filament\Resources\ParticipantEnrollments\Pages;

use App\Filament\Resources\ParticipantEnrollments\ParticipantEnrollmentResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditParticipantEnrollment extends EditRecord
{
    protected static string $resource = ParticipantEnrollmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
