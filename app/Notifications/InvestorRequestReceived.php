<?php

namespace App\Notifications;

use App\Models\InvestorRequest;
use App\Notifications\Concerns\InteractsWithTelegramSettings;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use NotificationChannels\Telegram\TelegramMessage;

class InvestorRequestReceived extends Notification implements ShouldQueue
{
    use Queueable;
    use InteractsWithTelegramSettings;

    public function __construct(
        public InvestorRequest $request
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
        $amount = $this->request->investment_amount
            ? number_format((float) $this->request->investment_amount, 0, ',', ' ').' ₽'
            : 'Не указано';

        return TelegramMessage::create()
            ->token($this->requiredTelegramBotToken())
            ->to($this->requiredTelegramChatId())
            ->content("🔔 *Новая заявка от инвестора*\n\n")
            ->line("👤 *Имя:* {$this->request->name}")
            ->lineIf(filled($this->request->company), "🏢 *Компания:* {$this->request->company}")
            ->line("📧 *Email:* {$this->request->email}")
            ->line("📞 *Телефон:* {$this->request->phone}")
            ->line("💰 *Сумма инвестиций:* {$amount}")
            ->lineIf(filled($this->request->message), "💬 *Сообщение:* {$this->request->message}")
            ->button('Открыть в админке', route('filament.admin.resources.investor-requests.edit', $this->request));
    }
}
