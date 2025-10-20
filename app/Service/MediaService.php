<?php

namespace App\Service;

use App\Helper\DefaultTeam;
use App\Repository\Media\MediaRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaService{

    public function __construct(
        protected MediaRepositoryInterface $repository,
    ){}

    public function uploadFile(UploadedFile $file): ?\App\Models\Media{
        $teamId     = DefaultTeam::check();
        $disk       = 'files';

        $extension  = $file->getClientOriginalExtension();
        $newFilename = time() . '-' . Str::random(10) . '.' . $extension;

        $filePath   = Storage::disk($disk)->putFileAs($teamId, $file, $newFilename);

        $mediaData = [
            'original_filename' => $file->getClientOriginalName(),
            'disk' => $disk,
            'file_path' => $filePath,
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
        ];

        return $this->repository->create($mediaData);
    }

    public function streamFile($id): \Symfony\Component\HttpFoundation\StreamedResponse{
        $media = $this->repository->find($id);

        if (!Storage::disk($media->disk)->exists($media->file_path)) {

            abort(404, 'File not found.');
        }

        return Storage::disk($media->disk)->response($media->file_path);
    }

    public function delete(string $id): bool{
        $data = $this->repository->find($id);

        if (Storage::disk($data->disk)->exists($data->file_path)){
            Storage::disk($data->disk)->delete($data->file_path);
        }

        return $this->repository->delete($id);
    }
}
