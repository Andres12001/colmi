<?php

namespace App\Http\Controllers;

use App\Services\DeepSeekService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function send(Request $request, DeepSeekService $deepSeek): JsonResponse
    {
        $request->validate([
            'message' => 'required|string|max:500',
            'history' => 'array|max:20',
            'history.*.role' => 'required|string|in:user,assistant',
            'history.*.content' => 'required|string|max:1000',
        ]);

        $message = $request->input('message');
        $history = $request->input('history', []);

        $reply = $deepSeek->chat($history, $message);

        if ($reply) {
            return response()->json(['reply' => $reply]);
        }

        return response()->json([
            'reply' => 'Lo siento, no pude procesar tu mensaje. Intenta de nuevo en un momento. 🙏'
        ], 500);
    }
}
