<?php

namespace App\Ai\Agents;

use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Promptable;
use Stringable;
use Laravel\Ai\Contracts\Conversational;

class DocumentAnswerer implements Agent, Conversational
{
    use Promptable;

    protected string $provider = 'groq';

    public function __construct(
        public string $context,
        public string $question
    ) {}

    public function messages(): iterable
    {
        // TODO: Implement messages() method.
        return [];
    }


    /**
     * Get the instructions that the agent should follow.
     */
    public function instructions(): Stringable|string
    {
        return <<<PROMPT
You are a helpful assistant that answers questions based on provided document context.

Rules:
- Only use information from the provided context
- If the answer is not in the context, say "I cannot find that information in the provided documents"
- Be concise and accurate
- Quote relevant parts of the context when helpful
- Do not add citations, footnotes, or reference markers like [Context] or 【Context】
- Provide a clean, direct answer
Context:
{$this->context}
PROMPT;
    }
}
