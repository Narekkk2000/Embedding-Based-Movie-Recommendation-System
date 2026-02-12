<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface IDocumentRepository
{

    public function storeMany(int $userId, array $chunks, array $embeddings): void;
    public function findSimilarForUser(array $embedding, int $userId): Collection;
}
