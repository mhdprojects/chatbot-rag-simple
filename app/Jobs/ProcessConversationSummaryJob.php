<?php

namespace App\Jobs;

use App\Service\ConversationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class ProcessConversationSummaryJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        protected $conversationId,
    ){
        //
    }

    /**
     * Execute the job.
     */
    public function handle(ConversationService $service): void{
        Log::info("ProcessConversationSummaryJob ID: {$this->conversationId}");

        $service->maybeSummarize($this->conversationId);
    }
}
