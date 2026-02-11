<?php

namespace App\Ai\Services;

use App\Ai\Agents\NoteAssistant;
use App\Ai\Agents\NoteActionAssistant;
use App\Ai\Interpreters\AgentJsonInterpreter;
use Illuminate\Support\Facades\Auth;
use App\Models\Note;

class NoteAiService
{
    public function __construct(
        protected NoteActionAssistant $assistant,
        protected AgentJsonInterpreter $interpreter
    ) {}

    public function process(string $prompt): Note|bool
    {
        $response = $this->assistant->prompt($prompt);
        $data = $this->interpreter->interpret($response);

        return match ($data['action']) {
            'create' => $this->create($data),
            'update' => $this->update($data),
            'delete' => $this->delete($data),
        };
    }

    protected function create(array $data): Note
    {
        return Note::create([
            'user_id' => Auth::id(),
            'title' => $data['title'],
            'content' => $data['content'] ?? '',
        ]);
    }

    protected function update(array $data): Note
    {
        $note = Note::where('user_id', Auth::id())
            ->where('title', $data['title'])
            ->firstOrFail();

        $note->update([
            'content' => $data['content'] ?? $note->content,
        ]);

        return $note;
    }

    protected function delete(array $data): bool
    {
        $note = $this->resolveTargetNote($data['query']);
        return (bool) $note->delete();
    }

    protected function resolveTargetNote(string $query): ?Note
    {
        // Split query into individual keywords
        $keywords = preg_split('/\s+/', strtolower(trim($query)));
        $keywords = array_filter($keywords, fn($word) => strlen($word) > 2); // Filter out short words

        return Note::where('user_id', Auth::id())
            ->where(function ($q) use ($keywords) {
                foreach ($keywords as $keyword) {
                    $q->where(function ($subQuery) use ($keyword) {
                        $subQuery->where('title', 'LIKE', "%{$keyword}%")
                            ->orWhere('content', 'LIKE', "%{$keyword}%");
                    });
                }
            })
            ->orderByDesc('updated_at')
            ->first();
    }

}
