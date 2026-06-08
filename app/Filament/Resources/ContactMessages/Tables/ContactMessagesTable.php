<?php

namespace App\Filament\Resources\ContactMessages\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ContactMessagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Имя')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),
                TextColumn::make('phone')
                    ->label('Телефон')
                    ->searchable(),
                TextColumn::make('subject')
                    ->label('Тема')
                    ->searchable(),
                TextColumn::make('type')
                    ->label('Тип')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'general' => 'Общее',
                        'partnership' => 'Партнёрство',
                        'question' => 'Вопрос',
                        'feedback' => 'Отзыв',
                        default => $state,
                    })
                    ->badge(),
                TextColumn::make('status')
                    ->label('Статус')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'new' => 'Новое',
                        'read' => 'Прочитано',
                        'replied' => 'Отвечено',
                        'closed' => 'Закрыто',
                        default => $state,
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'new' => 'warning',
                        'read' => 'info',
                        'replied' => 'success',
                        'closed' => 'gray',
                        default => 'gray',
                    }),
                TextColumn::make('read_at')
                    ->label('Прочитано')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
                TextColumn::make('replied_at')
                    ->label('Отвечено')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Создано')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Обновлено')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Статус')
                    ->options([
                        'new' => 'Новое',
                        'read' => 'Прочитано',
                        'replied' => 'Отвечено',
                        'closed' => 'Закрыто',
                    ]),
                SelectFilter::make('type')
                    ->label('Тип')
                    ->options([
                        'general' => 'Общее',
                        'partnership' => 'Партнёрство',
                        'question' => 'Вопрос',
                        'feedback' => 'Отзыв',
                    ]),
            ])
            ->recordActions([
                EditAction::make()->label('Редактировать'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Удалить'),
                ]),
            ]);
    }
}
