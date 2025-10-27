<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SlackChannelController;
use App\Http\Controllers\SlackMessageController;

Route::middleware('auth:sanctum')->group(function () {
    // 2. 채널/DM 목록 불러오기
    Route::get('/conversations', [SlackChannelController::class, 'index']);

    // 2. 특정 대화의 메시지 불러오기
    Route::get('/conversations/{id}/messages', [SlackMessageController::class, 'index']);
    
    // 4. 메시지 보내기
    Route::post('/messages', [SlackMessageController::class, 'store']);
});

// Slack 이벤트 수신 (인증 미들웨어 불필요)
Route::post('/slack/events', [SlackEventController::class, 'handle']);


Route::get('/hello', function () {
    return response()->json(['message' => 'Hello from API!']);
});