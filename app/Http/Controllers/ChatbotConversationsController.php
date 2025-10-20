<?php

namespace App\Http\Controllers;

use App\Helper\Constant;
use App\Helper\Layout;
use App\Http\Resources\ChatbotResource;
use App\Http\Resources\ConversationResource;
use App\Http\Resources\MessageResource;
use App\Service\ChatbotService;
use App\Service\ConversationService;

class ChatbotConversationsController extends Controller {
    private string $main = Constant::MENU_CHATBOT;

    public function __construct(
        protected ChatbotService $chatbotService,
        protected ConversationService $conversationService,
    ){}

    public function index($id): \Inertia\Response{
        $cari = $this->chatbotService->find($id);
        $data['chatbot']        = new ChatbotResource($cari);
        $data['tab']            = Constant::TAB_CONVERSATIONS;

        $conversations = ConversationResource::collection(
            $this->conversationService->getConversationsByChatbotId($id)
        );

        $data['conversations']  = $conversations;

        return Layout::render('Chatbot/Conversations/Index', $cari->name, $data, $this->main);
    }

    public function message($id, $key): \Illuminate\Http\JsonResponse{
        $this->chatbotService->find($id);
        $messages   = $this->conversationService->getChatConversationById($key);

        return response()->json(MessageResource::collection($messages));
    }
}
