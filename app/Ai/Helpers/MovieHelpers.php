<?php

namespace App\Ai\Helpers;

use Illuminate\Support\Collection;

class MovieHelpers
{
    public static function formatData(string $userRequest, Collection $movies, Collection $preferences): string
    {
        $data = [
            'user_request' => $userRequest,
            'preferences' => $preferences,
            'recommended_movies' => $movies->map(fn($movie) => [
                'title' => $movie->title,
                'rating' => $movie->rating,
                'genres' => $movie->genres,
                'director' => $movie->director,
                'plot' => $movie->plot,
            ])->toArray()
        ];

        return json_encode($data, JSON_PRETTY_PRINT);
    }

}
