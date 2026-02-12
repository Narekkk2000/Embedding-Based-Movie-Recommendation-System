<?php

namespace App\Jobs;

use App\Ai\Services\DocumentService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;

class ProcessPdfDocument implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 300; // 5 minutes max
    public $tries = 3; // Retry 3 times if fails

    public function __construct(
        public string $filePath,
        public int $userId
    ) {}

    public function handle(DocumentService $service): void
    {
        $file = new UploadedFile($this->filePath, basename($this->filePath));
        $service->indexPdf($file, $this->userId);

        // Clean up temp file
        @unlink($this->filePath);
    }

    public function failed(\Throwable $exception): void
    {
        // Log the failure
        Log::error('PDF processing failed', [
            'userId' => $this->userId,
            'filePath' => $this->filePath,
            'error' => $exception->getMessage()
        ]);

        // Clean up temp file even on failure
        @unlink($this->filePath);

        // TODO: Notify user that processing failed
        // You could dispatch a notification here
    }
}
