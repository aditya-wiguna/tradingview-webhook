# TradingView Webhook API - Quick Start

## 🚀 Setup Complete!

Your TradingView webhook API is ready to use. Here's what has been created:

### Files Created:
1. ✅ `app/Http/Controllers/TradingViewWebhookController.php` - Handles webhooks
2. ✅ `app/Models/TradingViewWebhook.php` - Database model
3. ✅ `routes/api.php` - API routes
4. ✅ `database/migrations/..._create_tradingview_webhooks_table.php` - Database schema
5. ✅ `test_webhook.sh` - Testing script

### Database:
- ✅ Table `tradingview_webhooks` created with columns:
  - `payload` (full JSON)
  - `signal` (BUY/SELL)
  - `price`
  - `symbol`
  - `ip_address`
  - `timestamps`

## ⚙️ Configuration Required

### 1. Set up Telegram Bot

Edit your `.env` file and add:

```env
TELEGRAM_BOT_TOKEN=your_bot_token_here
TELEGRAM_CHAT_ID=your_chat_id_here
```

**How to get these:**
- Bot Token: Message [@BotFather](https://t.me/botfather) on Telegram → `/newbot`
- Chat ID: Send message to your bot → Visit `https://api.telegram.org/bot<YOUR_TOKEN>/getUpdates`

## 📡 Webhook Endpoint

```
POST /api/webhook/tradingview
```

**Full URL Example:**
```
http://localhost/api/webhook/tradingview
```
Or with Herd:
```
http://tradingview-webhook.test/api/webhook/tradingview
```

## 🔧 TradingView Alert Setup

1. In TradingView, create/edit an alert
2. Go to **Notifications** tab
3. Check **Webhook URL**
4. Enter your webhook URL
5. In **Message** field, paste:

```json
{"signal":"BUY","price":"{{close}}","symbol":"{{ticker}}"}
```

For strategy alerts, use:
```json
{"signal":"{{strategy.order.action}}","price":"{{close}}","symbol":"{{ticker}}"}
```

## 🧪 Testing

Run the test script:
```bash
./test_webhook.sh
```

Or use curl:
```bash
curl -X POST http://localhost/api/webhook/tradingview \
  -H "Content-Type: application/json" \
  -d '{"signal":"BUY","price":"2050.50","symbol":"XAUUSD"}'
```

## 📊 View Received Webhooks

### Using Tinker:
```bash
php artisan tinker
```

```php
// Get last 10 webhooks
TradingViewWebhook::recent(10)->get();

// Get BUY signals
TradingViewWebhook::buySignals()->get();

// Get SELL signals
TradingViewWebhook::sellSignals()->get();

// Get webhooks for specific symbol
TradingViewWebhook::forSymbol('XAUUSD')->get();

// Count all webhooks
TradingViewWebhook::count();
```

### Using Database:
```bash
php artisan tinker
```
```php
DB::table('tradingview_webhooks')->latest()->limit(10)->get();
```

## 📝 Logs

View logs in real-time:
```bash
tail -f storage/logs/laravel.log
```

## 🎯 What Happens When Webhook Receives Data:

1. ✅ Payload is logged to `storage/logs/laravel.log`
2. ✅ Data is saved to `tradingview_webhooks` database table
3. ✅ Formatted message is sent to Telegram
4. ✅ IP address and headers are recorded
5. ✅ JSON response is returned to TradingView

## 📱 Telegram Message Format

```
🟢 TradingView Alert

Signal: BUY
Symbol: XAUUSD
Price: 2050.50
Time: 2025-11-06 12:34:56
```

- 🟢 = BUY signal
- 🔴 = SELL signal

## 🔐 Security Notes

For production:
- Use HTTPS for webhook URL
- Consider adding authentication token
- Add rate limiting
- Restrict by IP if possible

## 📚 Full Documentation

See `WEBHOOK_DOCUMENTATION.md` for complete details.

## ✅ Next Steps

1. Update `.env` with your Telegram credentials
2. Test locally with `./test_webhook.sh`
3. Set up TradingView alert
4. Monitor logs and Telegram messages
5. Deploy to production server

---

**Need help?** Check the full documentation or Laravel logs for troubleshooting.
