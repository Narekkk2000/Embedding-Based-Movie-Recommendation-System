<?php

namespace App\Ai\Services;

use App\Ai\Services\Support\PdfProcessor;
use App\Ai\Repositories\DocumentRepository;
use App\Contracts\IDocumentRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Database\Eloquent\Collection;
use App\Ai\Agents\DocumentAnswerer;
use Laravel\Ai\Exceptions\FailoverableException;

class DocumentService
{
    private const LLM_PROVIDER = 'groq';

    public function __construct(
        private readonly PdfProcessor $pdfProcessor,
        private readonly IDocumentRepository $repository,
        private readonly EmbeddingService $embeddingService
    ) {
    }

    /**
     * @throws FailoverableException
     */
    public function indexPdf(UploadedFile $file, int $userId): void
    {
        $chunks = $this->pdfProcessor->extractAndChunk($file);
        $embeddings = $this->embeddingService->generateForTexts($chunks);

        $this->repository->storeMany($userId, $chunks, $embeddings);
    }

    public function semanticSearch(string $question, int $userId): string
    {
        $queryEmbedding = $this->embeddingService->generateForSingle($question);
        $documents = $this->repository->findSimilarForUser($queryEmbedding, $userId);

        if ($documents->isEmpty()) {
            return "I couldn't find any relevant information in your documents to answer that question.";
        }

        return $this->generateAnswer($question, $documents);
    }

    private function generateAnswer(string $question, Collection $documents): string
    {
        $context = $documents->pluck('content')->implode("\n\n---\n\n");

        $response = DocumentAnswerer::make(
            context: $context,
            question: $question
        )->prompt($question, provider: self::LLM_PROVIDER);

        return (string) $response;
    }
}
