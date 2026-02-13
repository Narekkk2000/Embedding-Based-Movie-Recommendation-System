<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'plot',
        'director',
        'genres',
        'mood',
        'release_year',
        'rating',
        'duration_minutes',
        'embedding',
    ];

    protected $casts = [
        'genres' => 'array',
        'embedding' => 'array',
        'rating' => 'decimal:1',
    ];

    public function getEmbeddingText(): string
    {
        $genresText = implode(', ', $this->genres);

        return "Title: {$this->title}. "
            . "Plot: {$this->plot}. "
            . "Director: {$this->director}. "
            . "Genres: {$genresText}. "
            . "Mood: {$this->mood}.";
    }
}
