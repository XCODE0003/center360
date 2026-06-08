<?php

namespace App\Filament\Resources\InvestorRequests\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class InvestorRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Имя')
                    ->required(),
                TextInput::make('company')
                    ->label('Компания'),
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required(),
                TextInput::make('phone')
                    ->label('Телефон')
                    ->tel()
                    ->required(),
                TextInput::make('investment_amount')
                    ->label('Сумма инвестиций (₽)')
                    ->numeric(),
                Textarea::make('message')
                    ->label('Сообщение')
                    ->columnSpanFull(),
                Select::make('status')
                    ->label('Статус')
                    ->options([
                        'new' => 'Новая',
                        'contacted' => 'Связались',
                        'qualified' => 'Квалифицирована',
                        'rejected' => 'Отклонена',
                    ])
                    ->required()
                    ->default('new'),
                Textarea::make('admin_notes')
                    ->label('Заметки администратора')
                    ->columnSpanFull(),
                DateTimePicker::make('contacted_at')
                    ->label('Дата контакта'),
            ]);
    }
}
