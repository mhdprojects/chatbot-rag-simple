<?php

namespace App\Http\Controllers;

use App\Helper\Constant;
use App\Helper\Layout;
use App\Http\Requests\ChatTestingRequest;
use App\Http\Resources\ChatbotResource;
use App\Jobs\ProcessConversationSummaryJob;
use App\Service\ChatbotConversationProcessor;
use App\Service\ChatbotService;
use App\Service\ConversationService;
use App\Service\MemberService;

class ChatbotTrialChatController extends Controller {
    private string $main = Constant::MENU_CHATBOT;

    public function __construct(
        protected ChatbotService $chatbotService,
        protected MemberService $memberService,
        protected ConversationService $conversationService,
        protected ChatbotConversationProcessor $chatbotConversationProcessor,
    ){}

    public function index($id): \Inertia\Response{
        $cari               = $this->chatbotService->find($id);
        $member             = $this->memberService->findMemberTesting($cari->id);
        $conversation       = $this->conversationService->findConversationByMember($member->id);

        $data['chatbot']        = new ChatbotResource($cari);
        $data['tab']            = Constant::TAB_TESTING;
        $data['member']         = $member;
        $data['conversation']   = $conversation;

        return Layout::render('Chatbot/Testing/Index', 'Testing Bot', $data, $this->main);
    }

    public function create(ChatTestingRequest $request, $id): \Illuminate\Http\JsonResponse{
        $body = $request->validated();

        $config  = $this->chatbotService->find($id);
        $member  = $this->memberService->findMemberTesting($config->id);

        try {
            $conversationProcessor = $this->chatbotConversationProcessor->processConversation(
                chatbotId: $config->id,
                memberId: $member->id,
                params: $body,
            );

            ProcessConversationSummaryJob::dispatch($body['conversation_id']);

            return response()->json($conversationProcessor);
        } catch (\Exception $e) {
            return response()->json([
                'status'    => false,
                'message'   => $e->getMessage(),
                'data'      => $e->getTrace()
            ]);
        }
    }
}
