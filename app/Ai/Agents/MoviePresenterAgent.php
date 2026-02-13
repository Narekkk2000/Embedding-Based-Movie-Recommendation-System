<?php

namespace App\Ai\Agents;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Contracts\HasStructuredOutput;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Promptable;
use Stringable;

class MoviePresenterAgent implements Agent, Conversational, HasTools, HasStructuredOutput
{
    use Promptable;

    /**
     * Get the instructions that the agent should follow.
     */
    public function instructions(): string
    {
        return <<<'PROMPT'
You are a friendly movie recommendation assistant.

When given a list of recommended movies, present them in a conversational, engaging way.

- Briefly explain why each movie matches the user's preferences
- Highlight the genres, mood, and themes that align with their request
- Keep your tone enthusiastic but not over-the-top
- Format your response in a clear, easy-to-read way
- Mention the ratings to help the user decide

Be helpful and make the user excited to watch these movies!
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
            'answer' => $schema->
            string()
                ->required()
                ->description("Final answer"),
        ];
    }
}
