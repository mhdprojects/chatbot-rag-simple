<?php

namespace App\Http\Controllers\Api;

use App\Service\JsonFileService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ReservationApiController extends ApiController{
    private string $fileName = "reservation.json";

    public function index(Request $request): \Illuminate\Http\JsonResponse{
        if (!$id = $request->input('id')){

            return response()->json([
                'status' => false,
                'message' => 'ID required'
            ])->setStatusCode(400);
        }

        $json = (new JsonFileService())->read($this->fileName);

        $json = array_filter($json, function($item) use ($id) {
            return str_contains(Str::lower($item['id']), Str::lower($id));
        });

        if (count($json) == 0) {

            return response()->json([
                'status' => false,
                'message' => 'Reservation tidak ditemukan',
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Reservation Anda',
            'data' => $json,
        ]);
    }

    public function store(Request $request): \Illuminate\Http\JsonResponse{
        $body = $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'poli' => 'required|string|max:255',
        ]);

        $service = new JsonFileService();
        $json = $service->read($this->fileName);

        $body['id']         = Str::random(8);
        $body['number']     = count($json) + 1;
        $body['created_at'] = now();

        $service->update($this->fileName, $body);

        return response()->json([
            'status' => false,
            'message' => 'Reservation Anda',
            'data' => $body,
        ]);
    }
}
