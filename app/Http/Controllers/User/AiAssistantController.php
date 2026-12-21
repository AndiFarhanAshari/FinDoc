<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\AiAssistantService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AiAssistantController extends Controller
{
    /**
     * Endpoint untuk kotak AI di Dashboard — menjawab pertanyaan umum
     * seputar pertanggungan tanpa konteks submission spesifik.
     */
    public function ask(Request $request, AiAssistantService $aiService): JsonResponse
    {
        $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $reply = $aiService->generateGeneralResponse(
            auth()->user(),
            $request->string('message')->trim()->toString()
        );

        return response()->json(['reply' => $reply]);
    }
}
