<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('plot');
            $table->string('director');
            $table->json('genres');
            $table->string('mood');
            $table->integer('release_year');
            $table->decimal('rating', 3, 1);
            $table->integer('duration_minutes');
            $table->timestamps();
        });

        /** @noinspection SqlResolve */
        DB::statement('ALTER TABLE movies ADD COLUMN embedding vector(1024) NULL'); // Add NULL here

        /** @noinspection SqlResolve */
        DB::statement('
            CREATE INDEX movies_embedding_idx
            ON movies
            USING hnsw (embedding vector_cosine_ops)
        ');
    }

    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};
