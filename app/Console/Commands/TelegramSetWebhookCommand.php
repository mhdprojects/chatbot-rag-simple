<?php

namespace App\Console\Commands;

use App\Enums\ChannelEnum;
use App\Service\ChatbotService;
use App\Service\TelegramService;
use Illuminate\Console\Command;
use Illuminate\Http\Client\ConnectionException;

class TelegramSetWebhookCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'telegram:set-webhook {chatbotId}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(ChatbotService $chatbotService): int{
        $chatbotId = $this->argument('chatbotId');
        $this->info($chatbotId);

        $chatbot = $chatbotService->find($chatbotId);
        if (!$chatbot) {

            return self::FAILURE;
        }

        $telegramChannel = $this->checkTelegramExist($chatbot->channel_list);

        if (!$telegramChannel) {

            return self::FAILURE;
        }

        if (!$telegramChannel['config']){

            return self::FAILURE;
        }

        if (!$telegramChannel['config']['api_key']){

            return self::FAILURE;
        }

        $tg = new TelegramService($telegramChannel['config']['api_key']);

        $secret = env('TELEGRAM_WEBHOOK_SECRET');
        $url    = route('webhook.telegram', $chatbot->id);

        try {
            $res = $tg->setWebhook($url, $secret);

            $this->info('Webhook set: '.json_encode($res));
        } catch (ConnectionException $e) {

            $this->error('ConnectionException: '.$e->getMessage());
        }

        return self::SUCCESS;
    }

    private function checkTelegramExist(array $channelList): ?array{
        foreach ($channelList as $item) {
            if ($item['channel'] == ChannelEnum::TELEGRAM->value){

                return $item;
            }
        }

        return null;
    }
}
