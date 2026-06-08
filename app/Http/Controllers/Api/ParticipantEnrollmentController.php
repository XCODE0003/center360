<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreParticipantEnrollmentRequest;
use App\Models\ParticipantEnrollment;
use App\Notifications\ParticipantEnrolled;
use Illuminate\Support\Facades\Notification;

class ParticipantEnrollmentController extends Controller
{
    public function store(StoreParticipantEnrollmentRequest $request)
    {
        $enrollment = ParticipantEnrollment::create(
            array_merge(
                $request->validated(),
                ['enrolled_at' => now()]
            )
        );

        // Отправка уведомления в Telegram
        Notification::route('telegram', config('services.telegram-bot-api.chat_id'))
            ->notify(new ParticipantEnrolled($enrollment));

        return response()->json([
            'success' => true,
            'message' => 'Вы успешно записались на программу! Мы свяжемся с вами в ближайшее время.',
            'data' => $enrollment->load('program'),
        ], 201);
    }
}
