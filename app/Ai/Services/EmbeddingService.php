<?php

namespace App\Ai\Services;

use Laravel\Ai\Embeddings;
use Laravel\Ai\Exceptions\FailoverableException;

class EmbeddingService
{
    private const EMBEDDING_MODEL = 'cohere';
    private const EMBEDDING_VERSION = 'embed-english-v3.0';
    private const BATCH_SIZE = 50; // ← Add this

    private const DELAY_BETWEEN_BATCHES_MS = 8000;

    /**
     * @throws FailoverableException
     */
    public function generateForTexts(array $texts): array
    {
        $allEmbeddings = [];
        $batches = array_chunk($texts, self::BATCH_SIZE);

        foreach ($batches as $index => $batch) {
            $response = Embeddings::for($batch)
                ->generate(self::EMBEDDING_MODEL, self::EMBEDDING_VERSION);

            $allEmbeddings = array_merge($allEmbeddings, $response->embeddings);

            // Sleep between batches (except after the last one)
            if ($index < count($batches) - 1) {
                usleep(self::DELAY_BETWEEN_BATCHES_MS * 1000);
            }
        }

        return $allEmbeddings;
    }

    /**
     * @throws FailoverableException
     */
    public function generateForSingle(string $text): array
    {
        $response = Embeddings::for([$text])
            ->generate(self::EMBEDDING_MODEL, self::EMBEDDING_VERSION);

        return $response->embeddings[0];
    }
}
