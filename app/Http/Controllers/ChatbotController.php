<?php

namespace App\Http\Controllers;

use App\Helper\Constant;
use App\Helper\Layout;
use App\Http\Resources\ChatbotResource;
use App\Service\ChatbotService;
use App\Service\SubscriptionPlanService;
use Illuminate\Http\Request;

class ChatbotController extends Controller {
    private string $main = Constant::MENU_CHATBOT;

    public function __construct(
        protected ChatbotService $service,
        protected SubscriptionPlanService $subscriptionPlanService,
    ) { }

    public function index(Request $request): \Inertia\Response{
        $query = $request->query();
        $result = $this->service->pagination($query)?->appends($request->query());

        $data['data']   = ChatbotResource::collection($result);
        $data['plans']  = $this->subscriptionPlanService->show();

        return Layout::render('Chatbot/Index', 'Chatbot', $data, $this->main);
    }

    public function show($id): \Inertia\Response{
        $cari = $this->service->find($id);
        $data['chatbot']    = new ChatbotResource($cari);
        $data['tab']        = Constant::TAB_INSTRUCTIONS;

        return Layout::render('Chatbot/Detail', $cari->name, $data, $this->main);
    }

    public function store(Request $request): \Illuminate\Http\RedirectResponse{
        $body = $request->validate([
            'name'  => 'required|string|min:3|max:50',
            'subscription_plan_id' => 'required|uuid|exists:subscription_plans,id',
        ]);

        $this->service->create($body);

        return redirect()->route('chatbot.index')->with([
            'type'      => 'success',
            'message'   => 'Tambah Berhasil!',
        ]);
    }

    public function update(Request $request, $id): \Illuminate\Http\RedirectResponse{
        $body = $request->validate([
            'name'  => 'required|string|min:3|max:50',
            'assistant_name'  => 'required|string|min:3|max:50',
            'roles_and_objectives' => 'required|string|min:10',
            'language_style' => 'required|string|min:10',
            'response_rules' => 'required|string|min:10',
            'example_output' => 'required|string|min:10',
        ]);

        $this->service->update($id, $body);

        return redirect()->route('chatbot.detail.show', $id)->with([
            'type'      => 'success',
            'message'   => 'Update Berhasil!',
        ]);
    }

    public function delete($id): \Illuminate\Http\RedirectResponse{
        $this->service->delete($id);

        return redirect()->route('chatbot.index')->with([
            'type'      => 'success',
            'message'   => 'Hapus Berhasil!',
        ]);
    }
}
