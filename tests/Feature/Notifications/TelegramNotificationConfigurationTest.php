<?php

use App\Models\InvestorRequest;
use App\Models\ParticipantEnrollment;
use App\Models\Program;
use App\Models\Setting;
use App\Notifications\InvestorRequestReceived;
use App\Notifications\ParticipantEnrolled;

it('uses telegram token and chat id from settings', function () {
    Setting::set('telegram_enabled', '1');
    Setting::set('telegram_bot_token', 'test-bot-token');
    Setting::set('telegram_chat_id', '@center360');

    $request = InvestorRequest::create([
        'name' => 'Иван Петров',
        'company' => 'ООО Тест',
        'email' => 'ivan@example.com',
        'phone' => '+79990001122',
        'investment_amount' => 1500000,
        'message' => 'Готов обсудить условия.',
    ]);

    $notification = new InvestorRequestReceived($request);

    expect($notification->via(new stdClass()))->toBe(['telegram']);

    $telegramMessage = $notification->toTelegram(new stdClass());

    expect($telegramMessage->hasToken())->toBeTrue()
        ->and($telegramMessage->token)->toBe('test-bot-token')
        ->and($telegramMessage->getPayloadValue('chat_id'))->toBe('@center360');
});

it('disables telegram channel when token is not configured', function () {
    Setting::set('telegram_enabled', '1');
    Setting::set('telegram_bot_token', '');
    Setting::set('telegram_chat_id', '@center360');

    $request = InvestorRequest::create([
        'name' => 'Иван Петров',
        'company' => 'ООО Тест',
        'email' => 'ivan@example.com',
        'phone' => '+79990001122',
    ]);

    $notification = new InvestorRequestReceived($request);

    expect($notification->via(new stdClass()))->toBe([]);
});

it('builds participant telegram message when notes are empty', function () {
    Setting::set('telegram_enabled', '1');
    Setting::set('telegram_bot_token', 'test-bot-token');
    Setting::set('telegram_chat_id', '@center360');

    $program = Program::create([
        'title' => 'Тестовая программа',
        'slug' => 'testovaya-programma',
        'type' => 'intensive',
        'description' => 'Описание',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $enrollment = ParticipantEnrollment::create([
        'program_id' => $program->id,
        'name' => 'Анна Смирнова',
        'email' => 'anna@example.com',
        'phone' => '+79998887766',
        'selected_tier' => 'basic',
        'notes' => null,
    ]);

    $notification = new ParticipantEnrolled($enrollment->fresh('program'));

    expect($notification->via(new stdClass()))->toBe(['telegram']);

    $telegramMessage = $notification->toTelegram(new stdClass());

    expect($telegramMessage->hasToken())->toBeTrue()
        ->and($telegramMessage->token)->toBe('test-bot-token')
        ->and($telegramMessage->getPayloadValue('chat_id'))->toBe('@center360');
});
