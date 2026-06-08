<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ContactMessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Имя')
                    ->required(),
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required(),
                TextInput::make('phone')
                    ->label('Телефон')
                    ->tel(),
                TextInput::make('subject')
                    ->label('Тема'),
                Textarea::make('message')
                    ->label('Сообщение')
                    ->required()
                    ->columnSpanFull(),
                Select::make('type')
                    ->label('Тип')
                    ->options([
                        'general' => 'Общее',
                        'partnership' => 'Партнёрство',
                        'question' => 'Вопрос',
                        'feedback' => 'Отзыв',
                    ])
                    ->required()
                    ->default('general'),
                Select::make('status')
                    ->label('Статус')
                    ->options([
                        'new' => 'Новое',
                        'read' => 'Прочитано',
                        'replied' => 'Отвечено',
                        'closed' => 'Закрыто',
                    ])
                    ->required()
                    ->default('new'),
                Textarea::make('admin_response')
                    ->label('Ответ администратора')
                    ->columnSpanFull(),
                DateTimePicker::make('read_at')
                    ->label('Прочитано в'),
                DateTimePicker::make('replied_at')
                    ->label('Отвечено в'),
            ]);
    }
}
