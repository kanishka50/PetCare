<?php

use App\Http\Controllers\Api\ChatbotController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application.
|
*/

// Chatbot API (public, rate-limited)
Route::post('/chatbot/chat', [ChatbotController::class, 'chat'])->name('api.chatbot.chat');
