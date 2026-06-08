<?php

namespace App\Notifications;

use App\Models\ParticipantEnrollment;
use App\Notifications\Concerns\InteractsWithTelegramSettings;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use NotificationChannels\Telegram\TelegramMessage;

class ParticipantEnrolled extends Notification implements ShouldQueue
{
    use Queueable;
    use InteractsWithTelegramSettings;

    public function __construct(
        public ParticipantEnrollment $enrollment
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
        $tier = match ($this->enrollment->selected_tier) {
            'basic' => 'Базовый',
            'optimal' => 'Оптимальный',
            'premium' => 'Премиум',
            'full' => 'Полная программа',
            default => 'Не указан'
        };

        return TelegramMessage::create()
            ->token($this->requiredTelegramBotToken())
            ->to($this->requiredTelegramChatId())
            ->content("📝 *Новая запись на программу*\n\n")
            ->line("📚 *Программа:* {$this->enrollment->program->title}")
            ->line("👤 *Имя:* {$this->enrollment->name}")
            ->line("📧 *Email:* {$this->enrollment->email}")
            ->line("📞 *Телефон:* {$this->enrollment->phone}")
            ->line("🎯 *Тариф:* {$tier}")
            ->lineIf(filled($this->enrollment->notes), "💬 *Заметки:* {$this->enrollment->notes}")
            ->button('Открыть в админке', route('filament.admin.resources.participant-enrollments.edit', $this->enrollment));
    }
}
