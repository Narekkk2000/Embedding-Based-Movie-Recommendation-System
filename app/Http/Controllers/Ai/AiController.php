<?php

namespace App\Http\Controllers\Ai;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserPreferencesRequest;
use App\Ai\Agents\MovieRecommenderAgent;
use App\Ai\Services\MovieService;
use Illuminate\Http\JsonResponse;
use Laravel\Ai\Exceptions\FailoverableException;
use App\Ai\Helpers\MovieHelpers;

class AiController extends Controller
{
    /**
     * @throws FailoverableException
     */
    public function getUserMoviePreferences(UserPreferencesRequest $request, MovieService $service): JsonResponse
    {
        $validated = $request->validated();

        $response = MovieRecommenderAgent::make()
            ->prompt(
                prompt: $validated['prompt'],
                provider: 'groq'
            );

        // Extract the first element if it's a nested array
        $preferences = $response['preferences'];
        if (isset($preferences[0]) && is_array($preferences[0])) {
            $preferences = $preferences[0];
        }

        $recommendedMovies = $service->recommendByPreferences($preferences);
        $modelFriendlyData = MovieHelpers::formatData($validated['prompt'], $preferences, $recommendedMovies);


        return response()->json([
            'preferences' => $preferences,
            'recommendedMovies' => $recommendedMovies
        ]);
    }
}
