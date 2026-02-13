<?php

namespace Database\Seeders;

use App\Models\Movie;
use Illuminate\Database\Seeder;
use Laravel\Ai\Embeddings;
use Illuminate\Support\Facades\Log;

class MovieSeeder extends Seeder
{
    public function run(): void
    {
        Log::info('Starting movie seeding...');

        // Create movies without embeddings first
        $movies = Movie::factory()->count(15)->create();

        Log::info('Movies created, generating embeddings...');

        // Generate embeddings in batches
        $texts = $movies->map(fn($movie) => $movie->getEmbeddingText())->toArray();

        $batchSize = 50;
        $chunks = array_chunk($texts, $batchSize);
        $allEmbeddings = [];

        foreach ($chunks as $index => $batch) {
            Log::info("Processing embedding batch " . ($index + 1) . "/" . count($chunks));

            $response = Embeddings::for($batch)
                ->generate('cohere', 'embed-english-v3.0');

            foreach ($response->embeddings as $embedding) {
                $allEmbeddings[] = $embedding;
            }

            // Rate limiting
            if ($index < count($chunks) - 1) {
                sleep(2);
            }
        }

        // Update movies with embeddings
        foreach ($movies as $index => $movie) {
            $movie->update(['embedding' => $allEmbeddings[$index]]);
            Log::info("Updated embedding for: {$movie->title}");
        }

        Log::info('Movie seeding complete!');
    }
}
