<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class TestTelegramCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'telegram:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test Telegram bot integration';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $botToken = config('services.telegram.bot_token');
        $chatId = config('services.telegram.chat_id');

        if (!$botToken || !$chatId) {
            $this->error('Telegram bot token or chat ID not configured in config/services.php');
            $this->info('Please set TELEGRAM_BOT_TOKEN and TELEGRAM_CHAT_ID in your .env file');
            return 1;
        }

        $this->info('Testing Telegram bot connection...');

        $message = "🧪 **Test Message from Meta Form Backend**\n\n" .
            "✅ Bot token configured\n" .
            "✅ Chat ID configured\n" .
            "⏰ **Test sent at:** " . now()->format('Y-m-d H:i:s');

        try {
            $response = Http::withoutVerifying()->post("https://api.telegram.org/bot{$botToken}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $message,
                'parse_mode' => 'Markdown',
            ]);

            if ($response->successful()) {
                $this->info('✅ Test message sent successfully!');
                return 0;
            } else {
                $this->error('❌ Failed to send test message:');
                $this->error($response->body());
                return 1;
            }
        } catch (\Exception $e) {
            $this->error('❌ Exception occurred: ' . $e->getMessage());
            return 1;
        }
    }
}
