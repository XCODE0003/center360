<?php

namespace App\Filament\Resources\ExpertRequests;

use App\Filament\Resources\ExpertRequests\Pages\CreateExpertRequest;
use App\Filament\Resources\ExpertRequests\Pages\EditExpertRequest;
use App\Filament\Resources\ExpertRequests\Pages\ListExpertRequests;
use App\Filament\Resources\ExpertRequests\Schemas\ExpertRequestForm;
use App\Filament\Resources\ExpertRequests\Tables\ExpertRequestsTable;
use App\Models\ExpertRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ExpertRequestResource extends Resource
{
    protected static ?string $model = ExpertRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static string|UnitEnum|null $navigationGroup = 'Заявки';

    protected static ?int $navigationSort = 2;

    public static function getModelLabel(): string
    {
        return 'заявка эксперта';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Заявки экспертов';
    }

    public static function getNavigationLabel(): string
    {
        return 'Эксперты';
    }

    public static function form(Schema $schema): Schema
    {
        return ExpertRequestForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ExpertRequestsTable::configure($table);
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
            'index' => ListExpertRequests::route('/'),
            'create' => CreateExpertRequest::route('/create'),
            'edit' => EditExpertRequest::route('/{record}/edit'),
        ];
    }
}
