<?php

namespace App\Notifications;

use App\Models\ExpertRequest;
use App\Notifications\Concerns\InteractsWithTelegramSettings;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use NotificationChannels\Telegram\TelegramMessage;

class ExpertRequestReceived extends Notification implements ShouldQueue
{
    use Queueable;
    use InteractsWithTelegramSettings;

    public function __construct(
        public ExpertRequest $request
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
        return TelegramMessage::create()
            ->token($this->requiredTelegramBotToken())
            ->to($this->requiredTelegramChatId())
            ->content("🔬 *Новая заявка от эксперта*\n\n")
            ->line("👤 *Имя:* {$this->request->name}")
            ->lineIf(filled($this->request->academic_degree), "🎓 *Учёная степень:* {$this->request->academic_degree}")
            ->line("🔭 *Область экспертизы:* {$this->request->expertise_area}")
            ->line("📧 *Email:* {$this->request->email}")
            ->line("📞 *Телефон:* {$this->request->phone}")
            ->lineIf(filled($this->request->research_interests), "📚 *Научные интересы:* {$this->request->research_interests}")
            ->lineIf(filled($this->request->message), "💬 *Сообщение:* {$this->request->message}")
            ->button('Открыть в админке', route('filament.admin.resources.expert-requests.edit', $this->request));
    }
}
