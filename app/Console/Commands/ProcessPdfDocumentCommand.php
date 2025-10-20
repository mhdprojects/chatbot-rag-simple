<?php

namespace App\Console\Commands;

use App\Enums\KnowledgeTypeEnum;
use App\Jobs\ProcessPdfDocumentJob;
use App\Models\Knowledge;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Spatie\PdfToText\Exceptions\PdfNotFound;
use Spatie\PdfToText\Pdf;

class ProcessPdfDocumentCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'process:pdf {documentId}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(){
        $documentId = $this->argument('documentId');

        $this->info($documentId);
        ProcessPdfDocumentJob::dispatch($documentId);
    }
}
