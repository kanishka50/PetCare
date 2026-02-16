<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ChatbotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class ChatbotController extends Controller
{
    protected ChatbotService $chatbotService;

    public function __construct(ChatbotService $chatbotService)
    {
        $this->chatbotService = $chatbotService;
    }

    /**
     * Handle chat message from the user
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function chat(Request $request): JsonResponse
    {
        // Rate limiting: 30 requests per minute per IP
        $key = 'chatbot:' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 30)) {
            $seconds = RateLimiter::availableIn($key);
            return response()->json([
                'success' => false,
                'error' => "Too many requests. Please wait {$seconds} seconds before trying again.",
            ], 429);
        }

        RateLimiter::hit($key, 60);

        // Validate the request
        $validated = $request->validate([
            'message' => 'required|string|max:1000',
            'history' => 'nullable|array|max:20',
            'history.*.role' => 'required_with:history|string|in:user,assistant',
            'history.*.content' => 'required_with:history|string|max:2000',
        ]);

        $message = trim($validated['message']);
        $history = $validated['history'] ?? [];

        // Check for empty message
        if (empty($message)) {
            return response()->json([
                'success' => false,
                'error' => 'Please enter a message.',
            ], 400);
        }

        // Get response from chatbot service
        $result = $this->chatbotService->chat($message, $history);

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'response' => $result['response'],
            ]);
        }

        return response()->json([
            'success' => false,
            'error' => $result['error'],
        ], 500);
    }
}
