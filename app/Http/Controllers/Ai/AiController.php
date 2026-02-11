<?php

namespace App\Http\Controllers\Ai;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Ai\Services\DocumentAiService;

class AiController extends Controller
{
    public function upload(Request $request, DocumentAiService $service)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:pdf', 'max:10240'], // 10MB max
        ]);

        return response()->json($service->uploadAndIndex($request->file('file')));
    }

    public function process(Request $request, DocumentAiService $service)
    {
        $request->validate([
            'prompt' => ['required', 'string'],
        ]);

        $answer = $service->query($request->prompt);

        return response()->json(['answer' => $answer]);
    }
}
