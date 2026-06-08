<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInvestorRequestRequest;
use App\Models\InvestorRequest;
use App\Notifications\InvestorRequestReceived;
use Illuminate\Support\Facades\Notification;

class InvestorRequestController extends Controller
{
    public function store(StoreInvestorRequestRequest $request)
    {
        $investorRequest = InvestorRequest::create($request->validated());

        // Отправка уведомления в Telegram
        Notification::route('telegram', config('services.telegram-bot-api.chat_id'))
            ->notify(new InvestorRequestReceived($investorRequest));

        return response()->json([
            'success' => true,
            'message' => 'Ваша заявка успешно отправлена! Мы свяжемся с вами в ближайшее время.',
            'data' => $investorRequest,
        ], 201);
    }
}
