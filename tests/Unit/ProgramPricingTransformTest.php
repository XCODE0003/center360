<?php

use App\Filament\Resources\Programs\ProgramResource;

it('normalizes pricing rows into frontend-compatible pricing object', function () {
    $rows = [
        [
            'tier_key' => 'basic',
            'name' => 'Базовый',
            'price' => 12990,
            'features' => ['Доступ к материалам', ''],
            'installment' => null,
        ],
        [
            'tier_key' => 'premium',
            'name' => 'Премиум',
            'price' => 21990,
            'features' => ['Мини-группа', 'Личная консультация'],
            'installment' => 'Доступна рассрочка',
        ],
    ];

    $normalized = ProgramResource::normalizePricingRows($rows);

    expect($normalized)->toBe([
        'basic' => [
            'name' => 'Базовый',
            'price' => 12990,
            'features' => ['Доступ к материалам'],
        ],
        'premium' => [
            'name' => 'Премиум',
            'price' => 21990,
            'features' => ['Мини-группа', 'Личная консультация'],
            'installment' => 'Доступна рассрочка',
        ],
    ]);
});

it('converts stored pricing object back into editable rows', function () {
    $pricing = [
        'full' => [
            'name' => 'Полная программа',
            'price' => 77990,
            'features' => ['Все материалы', 'Сертификат'],
            'installment' => 'Рассрочка',
        ],
    ];

    $rows = ProgramResource::pricingRowsFromStoredPricing($pricing);

    expect($rows)->toBe([
        [
            'tier_key' => 'full',
            'name' => 'Полная программа',
            'price' => 77990,
            'features' => ['Все материалы', 'Сертификат'],
            'installment' => 'Рассрочка',
        ],
    ]);
});

it('supports legacy pricing stored as json string', function () {
    $legacyPricingJson = json_encode([
        'basic' => [
            'name' => 'Базовый',
            'price' => 12990,
            'features' => ['Материалы'],
        ],
    ], JSON_THROW_ON_ERROR);

    $rows = ProgramResource::pricingRowsFromStoredPricing($legacyPricingJson);

    expect($rows)->toBe([
        [
            'tier_key' => 'basic',
            'name' => 'Базовый',
            'price' => 12990,
            'features' => ['Материалы'],
            'installment' => null,
        ],
    ]);
});
