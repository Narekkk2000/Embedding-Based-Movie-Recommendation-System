<?php

namespace App\Ai\Repositories;

use App\Contracts\IDocumentRepository;
use App\Models\Document;
use Illuminate\Database\Eloquent\Collection;

class DocumentRepository implements IDocumentRepository
{
    private const MIN_SIMILARITY = 0.4;
    private const MAX_RESULTS = 5;

    public function __construct(
        private readonly Document $model
    ) {}

    public function storeMany(int $userId, array $chunks, array $embeddings): void
    {
        foreach ($embeddings as $index => $embedding) {
            $this->model->create([
                'user_id' => $userId,
                'content' => $chunks[$index],
                'embedding' => $embedding,
            ]);
        }
    }

    public function findSimilarForUser(array $embedding, int $userId): Collection
    {
        return $this->model->query()
            ->where('user_id', $userId)
            ->whereVectorSimilarTo('embedding', $embedding, minSimilarity: self::MIN_SIMILARITY)
            ->limit(self::MAX_RESULTS)
            ->get();
    }
}
