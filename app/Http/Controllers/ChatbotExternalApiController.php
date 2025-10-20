<?php

namespace App\Http\Controllers;

use App\Enums\AuthTypeEnum;
use App\Enums\HttpParamEnum;
use App\Helper\Constant;
use App\Helper\Layout;
use App\Http\Resources\ChatbotResource;
use App\Http\Resources\ExternalApiResource;
use App\Service\ChatbotService;
use App\Service\ExternalApiService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ChatbotExternalApiController extends Controller {
    private string $main = Constant::MENU_CHATBOT;

    public function __construct(
        protected ExternalApiService $service,
        protected ChatbotService $chatbotService,
    ){}

    public function index(Request $request, $id): \Inertia\Response{
        $cari = $this->chatbotService->find($id);
        $data['chatbot']    = new ChatbotResource($cari);
        $data['tab']        = Constant::TAB_EXTERNAL_API;

        $query = $request->query();
        $result = $this->service->pagination($query, $id)?->appends($request->query());

        $data['data']       = ExternalApiResource::collection($result);

        return Layout::render('Chatbot/ExternalApi/Index', $cari->name, $data, $this->main);
    }

    public function form($id, $key = null): \Inertia\Response{
        $cari = $this->chatbotService->find($id);
        $data['chatbot']    = new ChatbotResource($cari);
        $data['auth_types'] = AuthTypeEnum::options();
        $data['methods']    = \App\Enums\HttpMethodEnum::options();
        $data['params']     = HttpParamEnum::options();
        $data['form']       = null;

        if ($key){
            $data['form']   = $this->service->find($key);
        }

        return Layout::render('Chatbot/ExternalApi/Form', $cari->name, $data, $this->main);
    }

    public function store(Request $request, $id): \Illuminate\Http\RedirectResponse{
        $body = $request->validate([
            'api_name'         => 'required|string|max:100',
            'base_url'         => 'required|string|max:200',
            'auth_type'        => ['required', Rule::in(AuthTypeEnum::cases())],
            'credentials'      => 'required_unless:auth_type,' . AuthTypeEnum::NONE->value,
            'is_active'        => 'required|boolean',
            'endpoints_config' => 'required|array',
            'endpoints_config.*.name' => 'required|string|max:100',
            'endpoints_config.*.method' => ['required', Rule::in(\App\Enums\HttpMethodEnum::cases())],
            'endpoints_config.*.url' => 'required|string|max:150',
            'endpoints_config.*.param_map' => 'required|array',
            'endpoints_config.*.param_map.*.type' => 'required|string',
            'endpoints_config.*.param_map.*.field' => 'required|string',
            'endpoints_config.*.description' => 'required|string',
        ]);

        $cari = $this->chatbotService->find($id);

        $body['chatbot_id'] = $id;
        $body['team_id']    = $cari->team_id;
        $result = $this->service->create($body);

        return redirect()->route('chatbot.detail.externalApi', $id)->with([
            'type'      => 'success',
            'message'   => 'Simpan Berhasil!',
        ]);
    }

    public function update(Request $request, $id, $apiId): \Illuminate\Http\RedirectResponse{
        $body = $request->validate([
            'api_name'         => 'required|string|max:100',
            'base_url'         => 'required|string|max:200',
            'is_active'        => 'required|boolean',
            'endpoints_config' => 'required|array',
            'endpoints_config.*.name' => 'required|string|max:100',
            'endpoints_config.*.method' => ['required', Rule::in(\App\Enums\HttpMethodEnum::cases())],
            'endpoints_config.*.url' => 'required|string|max:150',
            'endpoints_config.*.param_map' => 'required|array',
            'endpoints_config.*.param_map.*.type' => 'required|string',
            'endpoints_config.*.param_map.*.field' => 'required|string',
            'endpoints_config.*.description' => 'required|string',
        ]);

        $result = $this->service->update($apiId, $body);

        return redirect()->route('chatbot.detail.externalApi', $id)->with([
            'type'      => 'success',
            'message'   => 'Update Berhasil!',
        ]);
    }

    public function delete($id, $apiId): \Illuminate\Http\RedirectResponse{
        $this->service->delete($apiId);

        return redirect()->route('chatbot.detail.externalApi', $id)->with([
            'type'      => 'success',
            'message'   => 'Update Berhasil!',
        ]);
    }
}
