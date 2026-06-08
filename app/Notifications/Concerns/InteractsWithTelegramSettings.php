<?php

namespace App\Notifications\Concerns;

use App\Models\Setting;

trait InteractsWithTelegramSettings
{
    protected function telegramEnabled(): bool
    {
        return filter_var(Setting::get('telegram_enabled', true), FILTER_VALIDATE_BOOL);
    }

    protected function telegramBotToken(): ?string
    {
        $token = Setting::get('telegram_bot_token', config('services.telegram-bot-api.token'));

        if (! is_string($token)) {
            return null;
        }

        $token = trim($token);

        return $token !== '' ? $token : null;
    }

    protected function telegramChatId(): int|string|null
    {
        $chatId = Setting::get('telegram_chat_id', config('services.telegram-bot-api.chat_id'));

        if (is_int($chatId)) {
            return $chatId;
        }

        if (! is_string($chatId)) {
            return null;
        }

        $chatId = trim($chatId);

        return $chatId !== '' ? $chatId : null;
    }

    protected function telegramIsConfigured(): bool
    {
        return $this->telegramEnabled()
            && $this->telegramBotToken() !== null
            && $this->telegramChatId() !== null;
    }

    protected function requiredTelegramBotToken(): string
    {
        return (string) $this->telegramBotToken();
    }

    protected function requiredTelegramChatId(): int|string
    {
        return $this->telegramChatId() ?? '';
    }
}
