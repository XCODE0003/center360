<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class TelegramSettings extends Page
{
    protected string $view = 'filament.pages.telegram-settings';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPaperAirplane;

    protected static string|UnitEnum|null $navigationGroup = 'Настройки';

    protected static ?int $navigationSort = 1;

    public static function getNavigationLabel(): string
    {
        return 'Telegram';
    }

    public function getTitle(): string
    {
        return 'Настройки Telegram';
    }

    /** @var array<string, mixed> */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'bot_token' => Setting::get('telegram_bot_token'),
            'chat_id' => Setting::get('telegram_chat_id'),
            'enabled' => (bool) Setting::get('telegram_enabled', true),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([
                    TextInput::make('bot_token')
                        ->label('Bot Token')
                        ->placeholder('1234567890:ABCdefGHIjklMNOpqrSTUvwxYZ')
                        ->password()
                        ->revealable()
                        ->required()
                        ->columnSpanFull(),
                    TextInput::make('chat_id')
                        ->label('Chat ID')
                        ->placeholder('-1001234567890')
                        ->required(),
                    Toggle::make('enabled')
                        ->label('Включить уведомления в Telegram'),
                ])
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make([
                            Action::make('save')
                                ->label('Сохранить')
                                ->submit('save'),
                        ]),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        Setting::set('telegram_bot_token', $data['bot_token']);
        Setting::set('telegram_chat_id', $data['chat_id']);
        Setting::set('telegram_enabled', $data['enabled'] ? '1' : '0');

        Notification::make()
            ->success()
            ->title('Настройки сохранены')
            ->send();
    }
}
