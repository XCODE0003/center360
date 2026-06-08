<?php

namespace App\Filament\Resources\Programs\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProgramForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Название')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (?string $state, callable $set): void {
                        if (blank($state)) {
                            return;
                        }

                        $set('slug', Str::slug($state));
                    }),
                TextInput::make('slug')
                    ->label('Slug (URL)')
                    ->required()
                    ->maxLength(255)
                    ->helperText('Генерируется автоматически, при необходимости можно изменить вручную.'),
                Select::make('type')
                    ->label('Тип')
                    ->options([
                        'intensive' => 'Интенсив',
                        'annual' => 'Годовая программа',
                    ])
                    ->required(),
                Textarea::make('description')
                    ->label('Описание')
                    ->required()
                    ->maxLength(1000)
                    ->columnSpanFull(),
                Textarea::make('target_audience')
                    ->label('Целевая аудитория')
                    ->maxLength(1000)
                    ->columnSpanFull(),
                TagsInput::make('included_items')
                    ->label('Что включено')
                    ->placeholder('Введите пункт и нажмите Enter')
                    ->helperText('Каждый пункт добавляется как отдельный тег.'),
                Repeater::make('pricing_rows')
                    ->label('Тарифы')
                    ->addActionLabel('Добавить тариф')
                    ->defaultItems(1)
                    ->schema([
                        TextInput::make('tier_key')
                            ->label('Ключ тарифа')
                            ->required()
                            ->helperText('Например: basic, optimal, premium, full')
                            ->rule('alpha_dash'),
                        TextInput::make('name')
                            ->label('Название тарифа')
                            ->required(),
                        TextInput::make('price')
                            ->label('Цена (₽)')
                            ->required()
                            ->numeric()
                            ->minValue(0),
                        TagsInput::make('features')
                            ->label('Что входит в тариф')
                            ->placeholder('Добавьте преимущества тарифа'),
                        TextInput::make('installment')
                            ->label('Комментарий по оплате')
                            ->placeholder('Например: Доступна рассрочка'),
                    ])
                    ->columnSpanFull(),
                DatePicker::make('start_date')
                    ->label('Дата начала'),
                TextInput::make('available_slots')
                    ->label('Доступных мест')
                    ->numeric(),
                TextInput::make('duration_months')
                    ->label('Длительность (месяцев)')
                    ->numeric(),
                Toggle::make('is_active')
                    ->label('Активна')
                    ->required(),
                TextInput::make('sort_order')
                    ->label('Порядок сортировки')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
