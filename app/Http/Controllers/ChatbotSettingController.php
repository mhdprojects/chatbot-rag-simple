<?php

namespace App\Http\Controllers;

use App\Enums\ChannelEnum;
use App\Helper\Constant;
use App\Helper\Layout;
use App\Http\Resources\ChatbotResource;
use App\Service\ChatbotService;
use App\Service\TelegramService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ChatbotSettingController extends Controller {
    private string $main = Constant::MENU_CHATBOT;

    public function __construct(
        protected ChatbotService $chatbotService,
    ){}

    public function index($id): \Inertia\Response{
        $cari = $this->chatbotService->find($id);
        $data['chatbot']    = new ChatbotResource($cari);
        $data['tab']        = Constant::TAB_SETTINGS;
        $data['telegram']   = null;

        foreach ($cari->channel_list as $item) {
            $enum = ChannelEnum::from($item['channel']);
            if ($enum === ChannelEnum::TELEGRAM){
                $data['telegram'] = [
                    'channel' => [
                        'value' => $enum->value,
                        'label' => $enum->label(),
                        'color' => $enum->color(),
                        'icon'  => $enum->icon(),
                    ],
                    'api_key' => $item['config']['api_key'],
                    'is_active' => $item['config']['is_active'],
                ];
            }
        }

        return Layout::render('Chatbot/Setting/Index', $cari->name, $data, $this->main);
    }

    public function telegram(Request $request, $id): \Illuminate\Http\RedirectResponse{
        $body = $request->validate([
            'api_key' => 'required|string'
        ]);

        $chatbot = $this->chatbotService->find($id);

        $index = -1;
        $channel = null;

        $i = 0;
        foreach ($chatbot->channel_list as $item) {
            if ($item['channel'] === ChannelEnum::TELEGRAM->value){
                $index = $i;
                $channel = $item;
                break;
            }
            $i++;
        }

        $channel['config']['api_key'] = $body['api_key'];
        $channel['config']['is_active'] = false;

        $tg = new TelegramService($body['api_key']);
        $secret = env('TELEGRAM_WEBHOOK_SECRET');
        $url    = route('webhook.telegram', $chatbot->id);

        try {
            $tg->setWebhook($url, $secret);

            $channel['config']['is_active'] = true;
        } catch (ConnectionException $e) {
            Log::error("Telegram set webhook error: ".$e->getMessage());
        }

        $param['channel_list'] = $chatbot->channel_list;
        $param['channel_list'][$index] = $channel;

        $this->chatbotService->update($id, $param);

        return redirect()->route('chatbot.detail.settings', $id)->with([
            'type'      => 'success',
            'message'   => 'Update Telegram Success!',
        ]);
    }
}
