<?php

namespace App\Filament\Resources\ParticipantEnrollments\Schemas;

use App\Models\Program;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ParticipantEnrollmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('program_id')
                    ->label('Программа')
                    ->options(Program::query()->pluck('title', 'id'))
                    ->searchable()
                    ->required(),
                TextInput::make('name')
                    ->label('Имя')
                    ->required(),
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required(),
                TextInput::make('phone')
                    ->label('Телефон')
                    ->tel()
                    ->required(),
                Select::make('selected_tier')
                    ->label('Тариф')
                    ->options([
                        'basic' => 'Базовый',
                        'optimal' => 'Оптимальный',
                        'premium' => 'Премиум',
                        'full' => 'Полная программа',
                    ]),
                TextInput::make('paid_amount')
                    ->label('Оплачено (₽)')
                    ->numeric(),
                Select::make('payment_status')
                    ->label('Статус оплаты')
                    ->options([
                        'pending' => 'Ожидает',
                        'paid' => 'Оплачено',
                        'partially_paid' => 'Частично оплачено',
                        'cancelled' => 'Отменено',
                    ])
                    ->required()
                    ->default('pending'),
                Select::make('enrollment_status')
                    ->label('Статус записи')
                    ->options([
                        'active' => 'Активна',
                        'completed' => 'Завершена',
                        'cancelled' => 'Отменена',
                    ])
                    ->required()
                    ->default('active'),
                Textarea::make('notes')
                    ->label('Заметки участника')
                    ->columnSpanFull(),
                Textarea::make('admin_notes')
                    ->label('Заметки администратора')
                    ->columnSpanFull(),
                DateTimePicker::make('enrolled_at')
                    ->label('Дата записи'),
                DateTimePicker::make('completed_at')
                    ->label('Дата завершения'),
            ]);
    }
}
