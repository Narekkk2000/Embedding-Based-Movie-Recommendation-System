<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->text('content');
            $table->timestamps();
        });

        // Add vector column
        DB::statement('ALTER TABLE documents ADD COLUMN embedding vector(1536)');

        // Create HNSW index for cosine similarity
        DB::statement('
            CREATE INDEX documents_embedding_idx
            ON documents
            USING hnsw (embedding vector_cosine_ops)
        ');
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
