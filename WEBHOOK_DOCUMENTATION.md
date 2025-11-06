# TradingView Webhook Integration

This Laravel application handles TradingView webhook alerts, logs them to a database, and sends notifications to Telegram.

## Features

- ✅ Receives webhook alerts from TradingView
- ✅ Logs all incoming payloads to database
- ✅ Sends formatted notifications to Telegram
- ✅ Tracks signal type (BUY/SELL), price, symbol, and timestamp
- ✅ Logs IP addresses and full request headers
- ✅ Error handling and logging

## Setup Instructions

### 1. Configure Telegram Bot

1. Create a Telegram bot using [@BotFather](https://t.me/botfather)
   - Send `/newbot` to BotFather
   - Follow the instructions to create your bot
   - Copy the **Bot Token**

2. Get your Chat ID:
   - Send a message to your bot
   - Visit: `https://api.telegram.org/bot<YOUR_BOT_TOKEN>/getUpdates`
   - Look for `"chat":{"id":` in the response
   - Copy the **Chat ID**

3. Update your `.env` file:
```env
TELEGRAM_BOT_TOKEN=123456789:ABCdefGHIjklMNOpqrsTUVwxyz
TELEGRAM_CHAT_ID=123456789
```

### 2. Database Setup

The migrations have already been run. The `tradingview_webhooks` table includes:
- `id`: Primary key
- `payload`: Full JSON payload from TradingView
- `signal`: BUY/SELL signal
- `price`: Price at alert time
- `symbol`: Trading pair (e.g., XAUUSD)
- `ip_address`: Request IP address
- `timestamps`: Created and updated timestamps

## Usage

### Webhook Endpoint

```
POST /api/webhook/tradingview
```

### TradingView Alert Message Format

In your TradingView alert, use this JSON format in the **Message** field:

```json
{"signal":"{{strategy.order.action}}","price":"{{close}}","symbol":"{{ticker}}"}
```

Or for manual signals:

```json
{"signal":"BUY","price":"{{close}}","symbol":"{{ticker}}"}
```

### Example Payload

```json
{
  "signal": "BUY",
  "price": "2050.50",
  "symbol": "XAUUSD"
}
```

### Webhook URL Setup in TradingView

1. Create or edit an alert in TradingView
2. In the **Notifications** tab, check **Webhook URL**
3. Enter your webhook URL:
   ```
   https://yourdomain.com/api/webhook/tradingview
   ```
4. In the **Message** field, paste the JSON format above
5. Click **Create** or **Update**

## Telegram Notification Format

When a webhook is received, you'll get a Telegram message like:

```
🟢 TradingView Alert

Signal: BUY
Symbol: XAUUSD
Price: 2050.50
Time: 2025-11-06 12:34:56

Additional Data:
timeframe: 1H
```

- 🟢 Green circle for BUY signals
- 🔴 Red circle for SELL signals
- ⚪️ White circle for other signals

## Logs

All webhook requests are logged in:
1. **Database**: `tradingview_webhooks` table
2. **Laravel Logs**: `storage/logs/laravel.log`

View recent logs:
```bash
tail -f storage/logs/laravel.log
```

## Testing

You can test the webhook using curl:

```bash
curl -X POST http://yourdomain.com/api/webhook/tradingview \
  -H "Content-Type: application/json" \
  -d '{"signal":"BUY","price":"2050.50","symbol":"XAUUSD"}'
```

Expected response:
```json
{
  "success": true,
  "message": "Webhook received and processed",
  "timestamp": "2025-11-06 12:34:56"
}
```

## Checking Webhook Data

View all received webhooks:
```bash
php artisan tinker
> DB::table('tradingview_webhooks')->latest()->limit(10)->get();
```

## Security Considerations

For production use, consider:
1. Adding webhook authentication (shared secret token)
2. Rate limiting the webhook endpoint
3. Validating incoming payload structure
4. Using HTTPS for webhook URL
5. Restricting webhook access by IP (if TradingView provides static IPs)

## Troubleshooting

### Telegram messages not sending
- Check `TELEGRAM_BOT_TOKEN` and `TELEGRAM_CHAT_ID` in `.env`
- Verify bot has permission to send messages to the chat
- Check logs: `tail -f storage/logs/laravel.log`

### Webhooks not received
- Verify your server is accessible from the internet
- Check Laravel logs for errors
- Ensure the route is registered: `php artisan route:list | grep webhook`
- Test with curl first before using TradingView

### Database errors
- Run migrations: `php artisan migrate`
- Check database connection in `.env`

## API Response Codes

- `200`: Webhook received and processed successfully
- `500`: Server error (check logs)

## Files Created

- `app/Http/Controllers/TradingViewWebhookController.php` - Main webhook controller
- `routes/api.php` - API routes
- `database/migrations/2025_11_06_005327_create_tradingview_webhooks_table.php` - Database migration

## License

MIT
