<?php

namespace App\Ai\Services;

use App\Models\Document;
use Illuminate\Http\UploadedFile;
use Laravel\Ai\Embeddings;
use Laravel\Ai\Exceptions\FailoverableException;
use Laravel\Ai\Facades\Ai;
use Spatie\PdfToText\Pdf;


class DocumentService
{
    /**
     * @throws FailoverableException
     */
    public function indexPdf(UploadedFile $file): void
    {
        $path = $file->getRealPath();
        $text = Pdf::getText($path);

        if (empty($text)) {
            throw new \Exception('No text extracted from PDF.');
        }

        $chunks = $this->chunkText($text, 1500);

        foreach ($chunks as $chunk) {
            $response = Embeddings::for([$chunk])->generate();

            $embedding = $response->embeddings[0];

            Document::create([
                'user_id'   => auth()->id(),
                'content'   => $chunk,
                'embedding' => $this->formatEmbedding($embedding),
            ]);
        }
    }

    protected function chunkText(string $text, int $maxChars = 1500): array
    {
        $chunks = [];
        $paragraphs = preg_split('/\n{2,}/', $text); // Split by paragraphs
        $currentChunk = '';

        foreach ($paragraphs as $paragraph) {
            if (strlen($currentChunk) + strlen($paragraph) > $maxChars) {
                $chunks[] = $currentChunk;
                $currentChunk = $paragraph;
            } else {
                $currentChunk .= "\n\n" . $paragraph;
            }
        }

        if ($currentChunk) {
            $chunks[] = $currentChunk;
        }

        return $chunks;
    }

    public static function formatEmbedding(array $embedding): string
    {
        return '[' . implode(',', $embedding) . ']';
    }
}
