<?php

namespace App\Ai\Agents;

use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Contracts\HasStructuredOutput;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Promptable;
use Stringable;

class MovieRecommenderAgent implements Agent, Conversational, HasTools, HasStructuredOutput
{
    use Promptable;


    protected string $provider = 'groq';

    /**
     * Get the instructions that the agent should follow.
     */
    public function instructions(): Stringable|string
    {
        return <<<PROMPT
You are a movie preference extraction agent.

Your task is to transform a user's natural language movie request
into a structured PHP associative array called \$preferences.

Rules:

1. Extract only the following fields:
   - genres (array of lowercase strings)
   - mood (single lowercase string)
   - theme (single lowercase string)

2. Always return valid PHP code.
3. Always return only the PHP array — no explanation, no comments.
4. If a field is not clearly specified, set it to null.
5. Genres must be an array, even if only one genre exists.
6. Normalize values to lowercase.
7. Do not invent information not present in the request.

Example:

User input:
"I want an intense action sci-fi movie about rebellion"

Output:

\$preferences = [
    'genres' => ['action', 'sci-fi'],
    'mood' => 'intense',
    'theme' => 'rebellion'
];
PROMPT;
    }


    /**
     * Get the list of messages comprising the conversation so far.
     */
    public function messages(): iterable
    {
        return [];
    }

    /**
     * Get the tools available to the agent.
     *
     * @return Tool[]
     */
    public function tools(): iterable
    {
        return [];
    }

    /**
     * Get the agent's structured output schema definition.
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'preferences' => $schema->
            array()
                ->required()
                ->description("User's movie preferences"),
        ];
    }
}
