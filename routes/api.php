<?php

use App\Http\Controllers\Api\ContactMessageController;
use App\Http\Controllers\Api\ExpertRequestController;
use App\Http\Controllers\Api\InvestorRequestController;
use App\Http\Controllers\Api\ParticipantEnrollmentController;
use App\Http\Controllers\Api\ProgramController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Программы
    Route::get('programs', [ProgramController::class, 'index']);
    Route::get('programs/{program}', [ProgramController::class, 'show']);

    // Заявки от инвесторов
    Route::post('investor-requests', [InvestorRequestController::class, 'store']);

    // Заявки от экспертов
    Route::post('expert-requests', [ExpertRequestController::class, 'store']);

    // Записи на программы
    Route::post('enrollments', [ParticipantEnrollmentController::class, 'store']);

    // Контактные сообщения
    Route::post('contact-messages', [ContactMessageController::class, 'store']);
});
