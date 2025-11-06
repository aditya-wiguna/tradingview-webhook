#!/bin/bash

# TradingView Webhook Test Script
# This script tests the webhook endpoint with sample data

# Default values
HOST="http://localhost"
PORT=""

# Color codes
GREEN='\033[0;32m'
RED='\033[0;31m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

echo -e "${BLUE}╔══════════════════════════════════════════╗${NC}"
echo -e "${BLUE}║   TradingView Webhook Test Script       ║${NC}"
echo -e "${BLUE}╔══════════════════════════════════════════╗${NC}"
echo ""

# Prompt for host if needed
read -p "Enter webhook URL (default: http://localhost): " input_host
if [ ! -z "$input_host" ]; then
    HOST=$input_host
fi

# Build URL
URL="${HOST}/api/webhook/tradingview"

echo ""
echo -e "${BLUE}Testing webhook at:${NC} ${URL}"
echo ""

# Test 1: BUY Signal
echo -e "${GREEN}Test 1: BUY Signal${NC}"
curl -X POST "$URL" \
  -H "Content-Type: application/json" \
  -d '{
    "signal":"BUY",
    "price":"2050.50",
    "symbol":"XAUUSD"
  }' \
  -w "\nHTTP Status: %{http_code}\n\n"

sleep 2

# Test 2: SELL Signal
echo -e "${RED}Test 2: SELL Signal${NC}"
curl -X POST "$URL" \
  -H "Content-Type: application/json" \
  -d '{
    "signal":"SELL",
    "price":"2048.75",
    "symbol":"XAUUSD"
  }' \
  -w "\nHTTP Status: %{http_code}\n\n"

sleep 2

# Test 3: BUY Signal with additional data
echo -e "${GREEN}Test 3: BUY Signal with Extra Data${NC}"
curl -X POST "$URL" \
  -H "Content-Type: application/json" \
  -d '{
    "signal":"BUY",
    "price":"1.0850",
    "symbol":"EURUSD",
    "timeframe":"1H",
    "strategy":"RSI Crossover",
    "rsi":"35.5"
  }' \
  -w "\nHTTP Status: %{http_code}\n\n"

echo ""
echo -e "${BLUE}═══════════════════════════════════════════${NC}"
echo -e "${GREEN}✓ Tests completed!${NC}"
echo ""
echo -e "Check your Telegram for messages and run:"
echo -e "${BLUE}php artisan tinker${NC}"
echo -e "Then execute: ${BLUE}DB::table('tradingview_webhooks')->latest()->get()${NC}"
echo ""
