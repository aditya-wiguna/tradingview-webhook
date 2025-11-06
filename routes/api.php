<?php

use App\Http\Controllers\TradingViewWebhookController;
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

// TradingView Webhook endpoint
Route::post('/webhook/tradingview', [TradingViewWebhookController::class, 'handleWebhook']);
