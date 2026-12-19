<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// WhatsApp Cloud API Routes
use App\Http\Controllers\WhatsAppController;

Route::prefix('whatsapp')->group(function () {
    // Webhook verification (GET) - Meta uses this to verify your webhook endpoint
    Route::get('/webhook', [WhatsAppController::class, 'webhookVerify']);
    
    // Webhook handler (POST) - Meta sends events here
    Route::post('/webhook', [WhatsAppController::class, 'webhook']);
    
    // Send message endpoints (protected routes - add auth middleware if needed)
    Route::post('/send/template', [WhatsAppController::class, 'sendTemplate']);
    Route::post('/send/text', [WhatsAppController::class, 'sendText']);
    Route::post('/test', [WhatsAppController::class, 'testSend']);
});

// Evolution API + Groq AI Chatbot Webhook (OmniPulse Instance)
use App\Http\Controllers\Api\EvolutionBotController;
Route::post('/evolution/webhook', [EvolutionBotController::class, 'handleWebhook']);
