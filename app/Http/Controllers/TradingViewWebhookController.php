<?php

namespace App\Http\Controllers;

use App\Models\TradingViewWebhook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Client;
use Exception;

class TradingViewWebhookController extends Controller
{
    /**
     * Handle TradingView webhook alerts
     */
    public function handleWebhook(Request $request)
    {
        try {
            // Get the raw payload
            $payload = $request->all();

            // Log the incoming webhook payload
            Log::info('TradingView Webhook Received', [
                'payload' => $payload,
                'headers' => $request->headers->all(),
                'ip' => $request->ip(),
                'timestamp' => now()->toDateTimeString()
            ]);

            // Store payload in database
            TradingViewWebhook::create([
                'payload' => $payload,
                'signal' => $payload['signal'] ?? null,
                'price' => $payload['price'] ?? null,
                'symbol' => $payload['symbol'] ?? null,
                'ip_address' => $request->ip(),
            ]);

            // Send message to Telegram
            $this->sendToTelegram($payload);

            return response()->json([
                'success' => true,
                'message' => 'Webhook received and processed',
                'timestamp' => now()->toDateTimeString()
            ], 200);

        } catch (Exception $e) {
            Log::error('TradingView Webhook Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error processing webhook',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Send formatted message to Telegram
     */
    private function sendToTelegram(array $payload)
    {
        $botToken = env('TELEGRAM_BOT_TOKEN');
        $chatId = env('TELEGRAM_CHAT_ID');

        if (empty($botToken) || empty($chatId)) {
            Log::warning('Telegram credentials not configured');
            return;
        }

        // Format the message
        $message = $this->formatTelegramMessage($payload);

        try {
            $client = new Client();
            $response = $client->post("https://api.telegram.org/bot{$botToken}/sendMessage", [
                'json' => [
                    'chat_id' => $chatId,
                    'text' => $message,
                    'parse_mode' => 'HTML'
                ]
            ]);

            Log::info('Telegram message sent successfully', [
                'response' => json_decode($response->getBody()->getContents(), true)
            ]);

        } catch (Exception $e) {
            Log::error('Failed to send Telegram message', [
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Format the payload into a readable Telegram message
     */
    private function formatTelegramMessage(array $payload): string
    {
        $signal = $payload['signal'] ?? 'N/A';
        $price = $payload['price'] ?? 'N/A';
        $symbol = $payload['symbol'] ?? 'N/A';
        $timestamp = now()->format('Y-m-d H:i:s');

        // Determine emoji based on signal
        $emoji = $signal === 'BUY' ? '🟢' : ($signal === 'SELL' ? '🔴' : '⚪️');

        $message = "<b>{$emoji} TradingView Alert</b>\n\n";
        $message .= "<b>Signal:</b> {$signal}\n";
        $message .= "<b>Symbol:</b> {$symbol}\n";
        $message .= "<b>Price:</b> {$price}\n";
        $message .= "<b>Time:</b> {$timestamp}\n";

        // Add any additional fields from payload
        $excludeKeys = ['signal', 'price', 'symbol'];
        $additionalData = array_diff_key($payload, array_flip($excludeKeys));

        if (!empty($additionalData)) {
            $message .= "\n<b>Additional Data:</b>\n";
            foreach ($additionalData as $key => $value) {
                $message .= "<b>{$key}:</b> " . (is_array($value) ? json_encode($value) : $value) . "\n";
            }
        }

        return $message;
    }
}
