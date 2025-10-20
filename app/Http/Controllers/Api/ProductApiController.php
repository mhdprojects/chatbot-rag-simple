<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductApiController extends ApiController {

    public function index(Request $request): \Illuminate\Http\JsonResponse{
        $path = 'product.json';

        if (!Storage::disk('dummy')->exists($path)) {
            return response()->json([
                'status' => false,
                'message' => 'File tidak ditemukan'
            ], 404);
        }

        $jsonContent = Storage::disk('dummy')->get($path);

        $dataArray = json_decode($jsonContent, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return response()->json([
                'status' => false,
                'message' => 'Format JSON tidak valid'
            ], 400);
        }

        $keyword = strtolower($request->query('q', ''));
        if ($keyword !== '') {
            $dataArray = array_filter($dataArray, function ($item) use ($keyword) {
                return str_contains(Str::lower($item['name']), $keyword) ||
                    str_contains(Str::lower($item['brand']), $keyword) ||
                    str_contains(Str::lower($item['category']), $keyword);
            });
        }

        return response()->json([
            'status'   => true,
            'count'    => count($dataArray),
            'products' => $dataArray,
        ]);
    }
}
