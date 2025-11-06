<?php

namespace App\Console\Commands;

use App\Models\TradingViewWebhook;
use Illuminate\Console\Command;

class ViewWebhooks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'webhook:view {--limit=10 : Number of webhooks to display} {--signal= : Filter by signal type (BUY/SELL)} {--symbol= : Filter by trading symbol}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'View recent TradingView webhook logs';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $limit = $this->option('limit');
        $signal = $this->option('signal');
        $symbol = $this->option('symbol');

        $query = TradingViewWebhook::query();

        if ($signal) {
            $query->where('signal', strtoupper($signal));
        }

        if ($symbol) {
            $query->forSymbol(strtoupper($symbol));
        }

        $webhooks = $query->latest()->limit($limit)->get();

        if ($webhooks->isEmpty()) {
            $this->info('No webhooks found.');
            return;
        }

        $this->info("Showing {$webhooks->count()} most recent webhooks:");
        $this->newLine();

        $headers = ['ID', 'Signal', 'Symbol', 'Price', 'IP Address', 'Received At'];
        $rows = [];

        foreach ($webhooks as $webhook) {
            $rows[] = [
                $webhook->id,
                $webhook->signal ?? 'N/A',
                $webhook->symbol ?? 'N/A',
                $webhook->price ?? 'N/A',
                $webhook->ip_address ?? 'N/A',
                $webhook->created_at->format('Y-m-d H:i:s'),
            ];
        }

        $this->table($headers, $rows);

        $this->newLine();
        $this->info('Total webhooks in database: ' . TradingViewWebhook::count());

        if ($signal || $symbol) {
            $this->comment('Filters applied: ' .
                ($signal ? "Signal={$signal} " : '') .
                ($symbol ? "Symbol={$symbol}" : '')
            );
        }
    }
}
