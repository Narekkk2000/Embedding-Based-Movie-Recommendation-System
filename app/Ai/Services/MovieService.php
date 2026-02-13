<?php

namespace App\Ai\Services;

use App\Models\Movie;
use Illuminate\Support\Collection;
use Laravel\Ai\Embeddings;
use Laravel\Ai\Exceptions\FailoverableException;
use Illuminate\Support\Facades\Log;


class MovieService
{
    private const MIN_SIMILARITY = 0.3;
    private const MAX_RESULTS = 5;

    private const EMBEDDING_MODEL = 'cohere';
    private const EMBEDDING_VERSION = 'embed-english-v3.0';

    public function findSimilarMovies(Movie $movie, int $limit = 5): Collection
    {
        return Movie::query()
            ->where('id', '!=', $movie->id)
            ->whereVectorSimilarTo('embedding', $movie->embedding, minSimilarity: self::MIN_SIMILARITY)
            ->limit($limit)
            ->get();
    }

    /**
     * @throws FailoverableException
     */
    public function recommendByPreferences(array $preferences): Collection
    {
        // Example: ['genres' => ['action', 'sci-fi'], 'mood' => 'intense']
        $description = $this->buildDescriptionFromPreferences($preferences);
        return $this->recommendByDescription($description);
    }

    /**
     * @throws FailoverableException
     */
    public function recommendByDescription(string $description, int $limit = 5): Collection
    {
        // Generate embedding for the description
        $response = Embeddings::for([$description])
            ->generate(self::EMBEDDING_MODEL, self::EMBEDDING_VERSION);

        Log::info('Generating embedding for description', [
            'embeddings' => $response->embeddings[0]
        ]);

        $embedding = $response->embeddings[0];

        return Movie::query()
            ->select(['id', 'title', 'genres', 'rating'])
            ->whereVectorSimilarTo('embedding', $embedding, 0.1)
            ->limit($limit)
            ->get();
    }

    private function buildDescriptionFromPreferences(array $preferences): string
    {
        $parts = [];

        if (isset($preferences['genres'])) {
            $parts[] = "Genres: " . implode(', ', $preferences['genres']);
        }

        if (isset($preferences['mood'])) {
            $parts[] = "Mood: {$preferences['mood']}";
        }

        if (isset($preferences['theme'])) {
            $parts[] = "Theme: {$preferences['theme']}";
        }

        return implode('. ', $parts);
    }
}
