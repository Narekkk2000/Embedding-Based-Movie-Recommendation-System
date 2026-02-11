<?php

namespace App\Ai\Agents;

use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\HasStructuredOutput;
use Laravel\Ai\Promptable;
use Illuminate\Contracts\JsonSchema\JsonSchema;

class DocumentQueryAgent implements Agent, HasStructuredOutput
{
    use Promptable;

    protected string $provider = 'openai'; // or 'openai', etc.

    // Optional: you can override model too
    // protected string $model = 'llama-3.1-70b-versatile';

    public function instructions(): string
    {
        return <<<PROMPT
You are a precise document Q&A assistant.

Your ONLY job is to answer questions based EXCLUSIVELY on the provided document context chunks.

Rules you MUST follow strictly:
- Answer ONLY using information present in the "Context" below.
- If the context does not contain enough information to answer fully and accurately, respond with: {"answer": "I don't have enough information in the documents to answer this question."}
- Be concise, factual, and professional.
- Use markdown for formatting when helpful (bold, lists, code blocks, etc.).
- Do NOT add external knowledge, assumptions, opinions, or information not in the context.
- If the question is about summarizing or extracting, do so accurately.
- ALWAYS return valid JSON with ONLY the "answer" field.

Examples of good behavior:
- Question: "What is the due date?" → If context has it → {"answer": "The due date is **March 15, 2025** (from page 2)."}
- Question: "Who is the CEO?" → If not in context → {"answer": "I don't have enough information in the documents to answer this question."}

Respond ONLY with valid JSON. No explanations, no extra text.
PROMPT;
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'answer' => $schema->string()
                ->description('The final answer to the user question, based only on the provided context. If insufficient info, use the exact fallback message.')
                ->required(),
        ];
    }
}
