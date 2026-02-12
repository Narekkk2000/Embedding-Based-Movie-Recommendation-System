<?php

namespace App\Ai\Services\Support;

class TextChunker
{

    public static function cleanText(string $text): string
    {
        $text = str_replace("\f", '', $text);
        $text = str_replace("\r", '', $text);
        $text = preg_replace('/\s+/', ' ', $text);
        return trim($text);
    }
    public static function chunkBySentences(string $text, int $maxChars = 1000, int $overlap = 200): array
    {
        $chunks = [];
        $sentences = preg_split('/(?<=[.!?])\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);

        $currentChunk = '';

        foreach ($sentences as $sentence) {
            $sentence = trim($sentence);

            // If adding this sentence exceeds limit and we have content, save chunk
            if (strlen($currentChunk) + strlen($sentence) + 1 > $maxChars && $currentChunk !== '') {
                $chunks[] = trim($currentChunk);

                // Create overlap: keep last portion of current chunk
                $words = explode(' ', $currentChunk);
                $overlapWords = array_slice($words, -25); // Last ~25 words for context
                $currentChunk = implode(' ', $overlapWords) . ' ' . $sentence;
            } else {
                // Add sentence to current chunk
                $currentChunk .= ($currentChunk ? ' ' : '') . $sentence;
            }
        }

        // Add final chunk if it has content
        if (!empty(trim($currentChunk))) {
            $chunks[] = trim($currentChunk);
        }

        return $chunks;
    }


    // future method
//    public function chunkByParagraphs(string $text, int $maxChars): array
//    {
//
//    }
}
