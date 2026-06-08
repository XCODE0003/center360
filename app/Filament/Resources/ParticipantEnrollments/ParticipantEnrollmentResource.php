<?php

namespace App\Filament\Resources\ParticipantEnrollments;

use App\Filament\Resources\ParticipantEnrollments\Pages\CreateParticipantEnrollment;
use App\Filament\Resources\ParticipantEnrollments\Pages\EditParticipantEnrollment;
use App\Filament\Resources\ParticipantEnrollments\Pages\ListParticipantEnrollments;
use App\Filament\Resources\ParticipantEnrollments\Schemas\ParticipantEnrollmentForm;
use App\Filament\Resources\ParticipantEnrollments\Tables\ParticipantEnrollmentsTable;
use App\Models\ParticipantEnrollment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ParticipantEnrollmentResource extends Resource
{
    protected static ?string $model = ParticipantEnrollment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|UnitEnum|null $navigationGroup = 'Заявки';

    protected static ?int $navigationSort = 3;

    public static function getModelLabel(): string
    {
        return 'запись на программу';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Записи на программы';
    }

    public static function getNavigationLabel(): string
    {
        return 'Участники';
    }

    public static function form(Schema $schema): Schema
    {
        return ParticipantEnrollmentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ParticipantEnrollmentsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListParticipantEnrollments::route('/'),
            'create' => CreateParticipantEnrollment::route('/create'),
            'edit' => EditParticipantEnrollment::route('/{record}/edit'),
        ];
    }
}
