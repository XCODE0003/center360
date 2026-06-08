<?php

namespace App\Filament\Resources\ExpertRequests\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ExpertRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Имя')
                    ->required(),
                TextInput::make('academic_degree')
                    ->label('Учёная степень'),
                TextInput::make('expertise_area')
                    ->label('Область экспертизы')
                    ->required(),
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required(),
                TextInput::make('phone')
                    ->label('Телефон')
                    ->tel()
                    ->required(),
                Textarea::make('research_interests')
                    ->label('Научные интересы')
                    ->columnSpanFull(),
                Textarea::make('message')
                    ->label('Сообщение')
                    ->columnSpanFull(),
                Select::make('status')
                    ->label('Статус')
                    ->options([
                        'new' => 'Новая',
                        'reviewed' => 'Рассмотрена',
                        'approved' => 'Одобрена',
                        'rejected' => 'Отклонена',
                    ])
                    ->required()
                    ->default('new'),
                Textarea::make('admin_notes')
                    ->label('Заметки администратора')
                    ->columnSpanFull(),
                DateTimePicker::make('reviewed_at')
                    ->label('Рассмотрено в'),
            ]);
    }
}
