<?php

namespace App\Ai\Services\Support;

use Illuminate\Http\UploadedFile;
use Spatie\PdfToText\Pdf;

class PdfProcessor
{
    private const CHUNK_SIZE = 1000;
    private const CHUNK_OVERLAP = 200;

    public function extractAndChunk(UploadedFile $file): array
    {
        $text = $this->extractText($file);
        return $this->createChunks($text);
    }

    private function extractText(UploadedFile $file): string
    {
        $text = Pdf::getText($file->getRealPath());
        return TextChunker::cleanText($text);
    }

    private function createChunks(string $text): array
    {
        return TextChunker::chunkBySentences($text, self::CHUNK_SIZE, self::CHUNK_OVERLAP);
    }
}
