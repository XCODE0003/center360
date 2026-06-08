<?php

namespace App\Filament\Resources\Programs;

use App\Filament\Resources\Programs\Pages\CreateProgram;
use App\Filament\Resources\Programs\Pages\EditProgram;
use App\Filament\Resources\Programs\Pages\ListPrograms;
use App\Filament\Resources\Programs\Schemas\ProgramForm;
use App\Filament\Resources\Programs\Tables\ProgramsTable;
use App\Models\Program;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use UnitEnum;

class ProgramResource extends Resource
{
    protected static ?string $model = Program::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static string|UnitEnum|null $navigationGroup = 'Контент';

    protected static ?int $navigationSort = 1;

    public static function getModelLabel(): string
    {
        return 'программа';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Программы';
    }

    public static function getNavigationLabel(): string
    {
        return 'Программы';
    }

    public static function form(Schema $schema): Schema
    {
        return ProgramForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProgramsTable::configure($table);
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
            'index' => ListPrograms::route('/'),
            'create' => CreateProgram::route('/create'),
            'edit' => EditProgram::route('/{record}/edit'),
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>|null  $rows
     * @return array<string, array<string, mixed>>
     */
    public static function normalizePricingRows(?array $rows): array
    {
        return collect($rows ?? [])
            ->filter(fn (array $row): bool => filled($row['tier_key'] ?? null) && filled($row['name'] ?? null))
            ->mapWithKeys(function (array $row): array {
                $tierKey = (string) $row['tier_key'];

                $tier = [
                    'name' => (string) $row['name'],
                    'price' => (int) ($row['price'] ?? 0),
                    'features' => collect(Arr::wrap($row['features'] ?? []))
                        ->filter(fn (mixed $feature): bool => filled($feature))
                        ->values()
                        ->all(),
                ];

                if (filled($row['installment'] ?? null)) {
                    $tier['installment'] = (string) $row['installment'];
                }

                return [$tierKey => $tier];
            })
            ->all();
    }

    /**
     * @param  mixed  $pricing
     * @return array<int, array<string, mixed>>
     */
    public static function pricingRowsFromStoredPricing(mixed $pricing): array
    {
        if (is_string($pricing)) {
            $decoded = json_decode($pricing, true);
            $pricing = is_array($decoded) ? $decoded : [];
        }

        if (! is_array($pricing)) {
            $pricing = [];
        }

        return collect($pricing ?? [])
            ->filter(fn (mixed $tier): bool => is_array($tier))
            ->map(function (array $tier, int|string $key): array {
                $fallbackKey = filled($tier['name'] ?? null)
                    ? Str::slug((string) $tier['name'])
                    : 'tier_'.(is_int($key) ? $key + 1 : 1);

                return [
                    'tier_key' => is_string($key) ? $key : $fallbackKey,
                    'name' => (string) ($tier['name'] ?? ''),
                    'price' => $tier['price'] ?? null,
                    'features' => collect(Arr::wrap($tier['features'] ?? []))
                        ->filter(fn (mixed $feature): bool => filled($feature))
                        ->values()
                        ->all(),
                    'installment' => $tier['installment'] ?? null,
                ];
            })
            ->values()
            ->all();
    }
}
