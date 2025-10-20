<?php

namespace App\Jobs;

use App\AiAgent\ChatGPT;
use App\Enums\KnowledgeStatusEnum;
use App\Enums\KnowledgeTypeEnum;
use App\Enums\MimeTypeEnum;
use App\Helper\ExtractFileDocs;
use App\Helper\ExtractFileExcel;
use App\Helper\ExtractFilePdf;
use App\Helper\ExtractFileTxt;
use App\Service\KnowledgeService;
use App\Service\ParagraphChunkerService;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProcessPdfDocumentJob implements ShouldQueue{
    use Queueable;

    public function __construct(
        protected string $documentId,
    ){}

    /**
     * Execute the job.
     */
    public function handle(KnowledgeService $knowledgeService): void{
        $document = $knowledgeService->find($this->documentId);

        Log::info("ID: {$this->documentId} - type : ".KnowledgeTypeEnum::DOCUMENT->value);

        if (! $document) {
            Log::error("Dokumen tidak ditemukan untuk ID: {$this->documentId}");

            return;
        }

        Log::info("Knowledge type: {$document->type->value}");
        if ($document->type == KnowledgeTypeEnum::DOCUMENT) {
            if (! $document->media) {
                Log::error("Media tidak ditemukan untuk ID Document: {$this->documentId}");

                $knowledgeService->update($this->documentId, [
                    'status' => KnowledgeStatusEnum::FAILED->value,
                    'error_message' => "Media tidak ditemukan untuk ID Document: {$this->documentId}"
                ]);

                return;
            }
        }

        try {
            Log::info("Starting Extract Knowledge.");
            $document->update(['status' => KnowledgeStatusEnum::PROCESSING->value]);

            $text = "";

            if ($document->type == KnowledgeTypeEnum::DOCUMENT) {
                Log::info("Memproses dokumen: {$document->media->original_filename} ID: {$this->documentId}");

                $filePath = Storage::disk($document->media->disk)->path($document->media->file_path);
                Log::info($filePath);

                switch ($document->media->mime_type){
                    case MimeTypeEnum::FILE_PDF->value:
                        $text = ExtractFilePdf::extractTextDirectly($filePath);
                        if (! $text){
                            $text = ExtractFilePdf::extractTextUsingOcr($filePath);
                        }

                        break;

                    case MimeTypeEnum::FILE_DOCX->value:
                        $text = ExtractFileDocs::extractTextFromWord($filePath);

                        break;

                    case MimeTypeEnum::FILE_XLSX->value:
                        $text = ExtractFileExcel::extractTextFromExcel($filePath);

                        break;

                    case MimeTypeEnum::FILE_TEXT->value:
                        $text = ExtractFileTxt::extractText($filePath);

                        break;

                    default:
                        throw new \Exception("Unsupported file type: {$document->media->mime_type}");
                }

            }else if ($document->type == KnowledgeTypeEnum::TEXT) {

                $text = $document->content;
            }

            $chunker = new ParagraphChunkerService();
            $chunks = $chunker->chunk($text, $document->chunk_method->value);
            $totalChunks = count($chunks);

            Log::info("Total chunks: " . $totalChunks);
            $knowledgeService->update($this->documentId, ['total_chunks' => $totalChunks]);

            $embeddingClient = new ChatGPT();

            $knowledgeService->clearChunks($document->id);

            $i = 1;
            foreach ($chunks as $chunk) {
                Log::info("Preparing to embed chunk {$i}/{$totalChunks}");
                $embeddingData = $embeddingClient->getEmbedding(
                    input: $chunk['text'],
                    model: env('EMBEDDING_MODEL', 'text-embedding-3-small')
                );

                $vector = $embeddingData['data'][0]['embedding'];

                $knowledgeService->createChunk([
                    'knowledge_id' => $document->id,
                    'text' => $chunk['text'],
                    'vector' => $vector,
                    'token_count' => $embeddingData['usage'],
                    'chunk_index' => ($i -1),
                    'meta' => $chunk['meta']
                ]);

                $i++;
            }

            $knowledgeService->update($this->documentId, ['status' => KnowledgeStatusEnum::COMPLETED->value]);
            Log::info("Dokumen berhasil diproses: {$document->original_filename}");

        }catch (\Exception $exception){
            $knowledgeService->update($this->documentId, [
                'status' => KnowledgeStatusEnum::FAILED->value,
                'error_message' => $exception->getMessage()
            ]);

            Log::error("Exception document: {$document->id}: {$exception->getMessage()}");
        } catch (GuzzleException $exception) {
            $knowledgeService->update($this->documentId, [
                'status' => KnowledgeStatusEnum::FAILED->value,
                'error_message' => $exception->getMessage()
            ]);

            Log::error("GuzzleException document: {$document->id}: {$exception->getMessage()}");
        }
    }
}
