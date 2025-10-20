<?php

namespace App\Http\Controllers\Api;

use App\Enums\ChannelEnum;
use App\Jobs\HandleIncomeMessageJob;
use App\Service\ChatbotService;
use App\Service\ConversationService;
use App\Service\MemberService;
use App\Service\TelegramService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookTelegramController extends ApiController{

    public function __construct(
        protected ChatbotService $chatbotService,
        protected ConversationService $conversationService,
        protected MemberService $memberService,
    ){}

    public function handle(Request $request, $chatbotId): \Illuminate\Http\Response{
        $update = $request->all();
        $chatbot = $this->chatbotService->find($chatbotId);

        $telegramChannel = $this->checkTelegramExist($chatbot->channel_list);

        if (!$telegramChannel) {

            return response()->noContent();
        }

        if (!$telegramChannel['config']){

            return response()->noContent();
        }

        if (!$telegramChannel['config']['api_key']){

            return response()->noContent();
        }

        $tg = new TelegramService($telegramChannel['config']['api_key']);

        Log::info("Telegram webhook received chatbotId: ".$chatbotId);
        Log::info(json_encode($update));

        try {
            if (isset($update['message'])) {
                $message    = $update['message'];

                $chatId     = $message['chat']['id'];
                $text       = $message['text'] ?? '';
                $fromName   = $message['from']['first_name'];
                $username   = $message['from']['username'];
                $userId     = $message['from']['id'];

                // Handler command sederhana
                if (str_starts_with($text, '/start')) {
                    $member['team_id']      = $chatbot->team_id;
                    $member['chatbot_id']   = $chatbot->id;
                    $member['name']         = $fromName;
                    $member['channel']      = ChannelEnum::TELEGRAM->value;
                    $member['client_id']    = $userId;
                    $member['info']         = $message['from'];

                    $this->memberService->create($member);

                    $tg->sendMessage($chatId, $chatbot->greeting_message);

                    return response()->noContent();
                }

                $member = $this->memberService->findByClientIdChannel($chatbotId, $userId, ChannelEnum::TELEGRAM->value);
                HandleIncomeMessageJob::dispatch(
                    $chatbotId,
                    $member->id,
                    $userId,
                    $text
                );

                return response()->noContent();
            }

            // Callback query (inline keyboard)
            if (isset($update['callback_query'])) {
                $cb = $update['callback_query'];
                $tg->answerCallbackQuery($cb['id'], 'Diterima!');
                $tg->sendMessage($cb['message']['chat']['id'], "Callback data: ".$cb['data']);
            }

        } catch (ConnectionException $e) {

            Log::error("Telegram Webhook Error: ".$e->getMessage());
        }

        return response()->noContent();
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
