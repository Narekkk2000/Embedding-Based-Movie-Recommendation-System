<?php

namespace App\Http\Controllers\Ai;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Ai\Services\DocumentService;
use App\Jobs\ProcessPdfDocument;
use Laravel\Ai\Exceptions\FailoverableException;

class AiController extends Controller
{
    /**
     * @throws FailoverableException
     */
    public function upload(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:pdf', 'max:51200'],
        ]);

        $path = $request->file('file')->store('temp-pdfs');
        $fullPath = storage_path('app/private/' . $path); // ← Add 'private/'

        if (!file_exists($fullPath)) {
            return response()->json(['error' => 'File save failed'], 500);
        }

        ProcessPdfDocument::dispatch($fullPath, auth()->id());

        return response()->json([
            'message' => 'PDF uploaded! Processing in background.'
        ]);
    }

    public function chat(Request $request, DocumentService $service)
    {
        $request->validate([
            'prompt' => ['required', 'string', 'min:5', 'max:100'],
        ]);

        $answer = $service->semanticSearch($request->prompt, auth()->id());

        return response()->json(['answer' => $answer]);
    }
}
