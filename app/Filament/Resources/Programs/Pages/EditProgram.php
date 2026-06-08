<?php

namespace App\Filament\Resources\Programs\Pages;

use App\Filament\Resources\Programs\ProgramResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProgram extends EditRecord
{
    protected static string $resource = ProgramResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['pricing_rows'] = ProgramResource::pricingRowsFromStoredPricing($data['pricing'] ?? []);
        $data['included_items'] = is_array($data['included_items'] ?? null)
            ? $data['included_items']
            : collect(explode("\n", (string) ($data['included_items'] ?? '')))
                ->map(fn (string $line): string => trim($line))
                ->filter()
                ->values()
                ->all();

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['pricing'] = ProgramResource::normalizePricingRows($data['pricing_rows'] ?? []);
        unset($data['pricing_rows']);

        return $data;
    }
}
