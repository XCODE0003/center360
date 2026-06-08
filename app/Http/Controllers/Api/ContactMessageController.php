<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use App\Notifications\NewContactMessage;
use Illuminate\Support\Facades\Notification;

class ContactMessageController extends Controller
{
    public function store(StoreContactMessageRequest $request)
    {
        $message = ContactMessage::create($request->validated());

        // Отправка уведомления в Telegram
        Notification::route('telegram', config('services.telegram-bot-api.chat_id'))
            ->notify(new NewContactMessage($message));

        return response()->json([
            'success' => true,
            'message' => 'Ваше сообщение успешно отправлено! Мы свяжемся с вами в ближайшее время.',
            'data' => $message,
        ], 201);
    }
}
