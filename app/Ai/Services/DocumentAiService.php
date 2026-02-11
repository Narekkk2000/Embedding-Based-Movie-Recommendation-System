<?php

namespace App\Ai\Services;

use App\Ai\Agents\DocumentQueryAgent;
use App\Models\Document;
use App\Ai\Services\DocumentService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Laravel\Ai\Embeddings;  // ← only this is needed for indexing (but not here)

class DocumentAiService
{
    public function __construct(
        protected DocumentService $documentService
    ) {}

    public function uploadAndIndex(UploadedFile $file): array
    {
        $this->documentService->indexPdf($file);
        return ['message' => 'Document successfully uploaded and indexed. You can now ask questions about it.'];
    }

    public function query(string $prompt): string
    {
        // ────────────────────────────────────────────────
        // Retrieval using built-in Laravel AI SDK method
        // This automatically embeds the $prompt string for you!
        // No manual Embeddings call needed here anymore
        // ────────────────────────────────────────────────
        $results = Document::query()
            ->whereVectorSimilarTo('embedding', $prompt)
            ->where('user_id', Auth::id())
            ->having('similarity', '>', 0.75)     // adjust if too few results
            ->limit(6)
            ->get(['content']);

        if ($results->isEmpty()) {
            return "No relevant information found in your uploaded documents.\nPlease upload PDFs related to your question or try rephrasing.";
        }

        // Build context from retrieved chunks
        $context = $results->map(function ($row, $i) {
            return "Excerpt #" . ($i + 1) . ":\n" . $row->content;
        })->implode("\n\n──────────────────────────────\n\n");

        $fullPrompt = <<<PROMPT
You are answering questions based **only** on the provided document excerpts.

Context from your documents:
{$context}

Question: {$prompt}

Rules:
- Answer using only information from the context above.
- Be concise and factual.
- If the context does not contain the answer, reply exactly: "I don't have enough information in the documents to answer this."
PROMPT;

        // ────────────────────────────────────────────────
        // Use agent exactly like in your working NoteAiService
        // ────────────────────────────────────────────────
        $agent = new DocumentQueryAgent();

        $response = $agent->prompt($fullPrompt);

        // Extract the structured 'answer' field
        $answer = $response['answer'] ?? 'Sorry, something went wrong while generating the answer.';

        return $answer;
    }
}
