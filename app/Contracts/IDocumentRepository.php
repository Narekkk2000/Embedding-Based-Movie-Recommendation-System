<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface IDocumentRepository
{

    public function storeMany(int $userId, array $chunks, array $embeddings): void;
    public function findSimilarForUser(array $embedding, int $userId): Collection;
}
