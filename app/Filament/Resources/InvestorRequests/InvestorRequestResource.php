<?php

namespace App\Filament\Resources\InvestorRequests;

use App\Filament\Resources\InvestorRequests\Pages\CreateInvestorRequest;
use App\Filament\Resources\InvestorRequests\Pages\EditInvestorRequest;
use App\Filament\Resources\InvestorRequests\Pages\ListInvestorRequests;
use App\Filament\Resources\InvestorRequests\Schemas\InvestorRequestForm;
use App\Filament\Resources\InvestorRequests\Tables\InvestorRequestsTable;
use App\Models\InvestorRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class InvestorRequestResource extends Resource
{
    protected static ?string $model = InvestorRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static string|UnitEnum|null $navigationGroup = 'Заявки';

    protected static ?int $navigationSort = 1;

    public static function getModelLabel(): string
    {
        return 'заявка инвестора';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Заявки инвесторов';
    }

    public static function getNavigationLabel(): string
    {
        return 'Инвесторы';
    }

    public static function form(Schema $schema): Schema
    {
        return InvestorRequestForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InvestorRequestsTable::configure($table);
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
            'index' => ListInvestorRequests::route('/'),
            'create' => CreateInvestorRequest::route('/create'),
            'edit' => EditInvestorRequest::route('/{record}/edit'),
        ];
    }
}
