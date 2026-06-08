<?php

namespace App\Notifications;

use App\Models\ContactMessage;
use App\Notifications\Concerns\InteractsWithTelegramSettings;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use NotificationChannels\Telegram\TelegramMessage;

class NewContactMessage extends Notification implements ShouldQueue
{
    use Queueable;
    use InteractsWithTelegramSettings;

    public function __construct(
        public ContactMessage $message
    ) {}

    public function via(object $notifiable): array
    {
        if (! $this->telegramIsConfigured()) {
            return [];
        }

        return ['telegram'];
    }

    public function toTelegram(object $notifiable): TelegramMessage
    {
        $type = match ($this->message->type) {
            'partnership' => 'Партнёрство',
            'question' => 'Вопрос',
            'feedback' => 'Отзыв',
            default => 'Общее'
        };

        return TelegramMessage::create()
            ->token($this->requiredTelegramBotToken())
            ->to($this->requiredTelegramChatId())
            ->content("📬 *Новое контактное сообщение*\n\n")
            ->line("👤 *Имя:* {$this->message->name}")
            ->line("📧 *Email:* {$this->message->email}")
            ->lineIf(filled($this->message->phone), "📞 *Телефон:* {$this->message->phone}")
            ->line("📂 *Тип:* {$type}")
            ->lineIf(filled($this->message->subject), "📌 *Тема:* {$this->message->subject}")
            ->line("💬 *Сообщение:* {$this->message->message}")
            ->button('Открыть в админке', route('filament.admin.resources.contact-messages.edit', $this->message));
    }
}
