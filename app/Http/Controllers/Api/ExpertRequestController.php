<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExpertRequestRequest;
use App\Models\ExpertRequest;
use App\Notifications\ExpertRequestReceived;
use Illuminate\Support\Facades\Notification;

class ExpertRequestController extends Controller
{
    public function store(StoreExpertRequestRequest $request)
    {
        $expertRequest = ExpertRequest::create($request->validated());

        // Отправка уведомления в Telegram
        Notification::route('telegram', config('services.telegram-bot-api.chat_id'))
            ->notify(new ExpertRequestReceived($expertRequest));

        return response()->json([
            'success' => true,
            'message' => 'Ваша заявка успешно отправлена! Мы свяжемся с вами в ближайшее время.',
            'data' => $expertRequest,
        ], 201);
    }
}
