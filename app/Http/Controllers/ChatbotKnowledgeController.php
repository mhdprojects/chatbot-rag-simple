<?php

namespace App\Http\Controllers;

use App\Enums\ChunkMethodEnum;
use App\Enums\KnowledgeStatusEnum;
use App\Enums\KnowledgeTypeEnum;
use App\Helper\Constant;
use App\Helper\Layout;
use App\Http\Resources\ChatbotResource;
use App\Http\Resources\KnowledgeResource;
use App\Jobs\ProcessPdfDocumentJob;
use App\Service\ChatbotService;
use App\Service\KnowledgeService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ChatbotKnowledgeController extends Controller {
    private string $main = Constant::MENU_CHATBOT;

    public function __construct(
        protected KnowledgeService $service,
        protected ChatbotService $chatbotService,
    ){}

    public function index(Request $request, $id): \Inertia\Response{
        $cari = $this->chatbotService->find($id);
        $data['chatbot']    = new ChatbotResource($cari);
        $data['tab']        = Constant::TAB_KNOWLEDGE;

        $query = $request->query();
        $result = $this->service->pagination($query, $id)?->appends($request->query());

        $data['data']       = KnowledgeResource::collection($result);
        $data['statuses']   = KnowledgeStatusEnum::options();

        return Layout::render('Chatbot/Knowledge/Index', $cari->name, $data, $this->main);
    }

    public function form($id, $key = null): \Inertia\Response{
        $cari = $this->chatbotService->find($id);

        $data['chatbot']    = new ChatbotResource($cari);
        $data['types']      = KnowledgeTypeEnum::options();
        $data['methods']    = ChunkMethodEnum::options();

        $data['form']       = null;

        if ($key){
            $data['form']   = $this->service->find($key);
        }

        return Layout::render('Chatbot/Knowledge/Form', $cari->name, $data, $this->main);
    }

    public function store(Request $request, $id): \Illuminate\Http\RedirectResponse{
        $body = $request->validate([
            'title'         => 'required|string|max:255',
            'type'          => ['required', Rule::in(KnowledgeTypeEnum::cases())],
            'chunk_method'  => ['required', Rule::in(ChunkMethodEnum::cases())],
            'media_id'      => 'required_if:type,'.KnowledgeTypeEnum::DOCUMENT->value,
            'content'       => 'required_if:type,'.KnowledgeTypeEnum::TEXT->value,
        ]);

        $body['chatbot_id'] = $id;
        $body['status']     = KnowledgeStatusEnum::PENDING->value;
        $body['user_id']    = auth()->id();

        $result = $this->service->create($body);
        if ($result){

            ProcessPdfDocumentJob::dispatch($result->id);
        }

        return redirect()->route('chatbot.detail.knowledge', $id)->with([
            'type'      => 'success',
            'message'   => 'Simpan Berhasil!',
        ]);
    }

    public function update(Request $request, $id, $key): \Illuminate\Http\RedirectResponse{
        $body = $request->validate([
            'title'         => 'required|string|max:255',
            'type'          => ['required', Rule::in(KnowledgeTypeEnum::cases())],
            'chunk_method'  => ['required', Rule::in(ChunkMethodEnum::cases())],
            'media_id'      => 'required_if:type,'.KnowledgeTypeEnum::DOCUMENT->value,
            'content'       => 'required_if:type,'.KnowledgeTypeEnum::TEXT->value,
            'is_rechunk'    => 'required|boolean',
        ]);

        if ($body['is_rechunk']){
            $body['status']     = KnowledgeStatusEnum::PENDING->value;
        }

        $result = $this->service->update($key, $body);
        if ($body['is_rechunk']){

            ProcessPdfDocumentJob::dispatch($result->id);
        }

        return redirect()->route('chatbot.detail.knowledge', $id)->with([
            'type'      => 'success',
            'message'   => 'Simpan Berhasil!',
        ]);
    }

    public function delete($id, $key): \Illuminate\Http\RedirectResponse{
        $this->service->delete($key);

        return redirect()->route('chatbot.detail.knowledge', $id)->with([
            'type'      => 'success',
            'message'   => 'Simpan Berhasil!',
        ]);
    }
}
