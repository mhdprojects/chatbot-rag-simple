<?php

namespace App\Service;

use App\Repository\Chatbot\ChatbotRepositoryInterface;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class TelegramService{
    protected string $baseUrl;

    public function __construct(
        protected string $token,
    ){
        $this->baseUrl = env('TELEGRAM_BASE_URL') . "/bot{$token}";
    }

    /**
     * @throws ConnectionException
     */
    protected function api(string $method, array $params = []){
        $resp = Http::asForm()->post("{$this->baseUrl}/{$method}", $params);
        if (!$resp->ok() || !$resp->json('ok')) {

            report(new \Exception("Telegram API error ({$method}): ".$resp->body()));
        }

        return $resp->json();
    }

    /**
     * @throws ConnectionException
     */
    public function sendMessage(int|string $chatId, string $text, array $opts = []){
        return $this->api('sendMessage', array_merge([
            'chat_id' => $chatId,
            'text' => $text,
            'parse_mode' => 'HTML',
            'disable_web_page_preview' => true,
        ], $opts));
    }

    /**
     * @throws ConnectionException
     */
    public function answerCallbackQuery(string $callbackId, string $text = '', bool $alert = false){
        return $this->api('answerCallbackQuery', [
            'callback_query_id' => $callbackId,
            'text' => $text,
            'show_alert' => $alert,
        ]);
    }

    /**
     * @throws ConnectionException
     */
    public function setWebhook(string $url, ?string $secret = null){
        return $this->api('setWebhook', array_filter([
            'url' => $url,
            'secret_token' => $secret,
            'drop_pending_updates' => true,
        ]));
    }
}
