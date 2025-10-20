<?php

namespace App\Http\Controllers;

use App\Service\MediaService;
use Illuminate\Http\Request;

class MediaController extends Controller {

    public function __construct(
        protected MediaService $service,
    ){}

    public function upload(Request $request){
        $request->validate([
            'file' => 'required|file|mimes:docs,docx,xlsx,pdf|max:2048',
        ]);

        try {
            $file = $request->file('file');
            $media = $this->service->uploadFile($file);

            return response()->json([
                'success' => true,
                'message' => 'File berhasil diunggah',
                'data' => [
                    'id' => $media->id,
                    'original_filename' => $media->original_filename,
                    'file_path' => $media->file_path,
                    'file_size' => $media->file_size,
                    'mime_type' => $media->mime_type,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengunggah file: ' . $e->getMessage(),
                'data' => null,
            ])->setStatusCode(500);
        }
    }

    public function show($id): \Symfony\Component\HttpFoundation\StreamedResponse{

        return $this->service->streamFile($id);
    }

    public function delete($id){
        $result = $this->service->delete($id);

        if (!$result) {
            return response()->json([
                'success' => false,
                'message' => 'File tidak ditemukan atau gagal dihapus',
            ])->setStatusCode(404);
        }

        return response()->json([
            'success' => true,
            'message' => 'File berhasil dihapus',
        ]);
    }
}
