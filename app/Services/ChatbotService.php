<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotService
{
    protected string $apiKey;
    protected string $model;
    protected string $apiUrl;

    public function __construct()
    {
        $this->apiKey = config('services.openai.api_key');
        $this->model = config('services.openai.model');
        $this->apiUrl = config('services.openai.api_url');
    }

    /**
     * Get a response from the AI chatbot
     *
     * @param string $message The user's message
     * @param array $history Previous conversation history
     * @return array
     */
    public function chat(string $message, array $history = []): array
    {
        if (empty($this->apiKey)) {
            Log::error('OpenAI API key is not configured');
            return [
                'success' => false,
                'error' => 'AI service is not configured. Please contact support.',
            ];
        }

        try {
            $messages = $this->buildMessages($message, $history);

            $response = Http::timeout(30)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Bearer ' . $this->apiKey,
                ])
                ->post($this->apiUrl, [
                    'model' => $this->model,
                    'messages' => $messages,
                    'temperature' => 0.7,
                    'max_tokens' => 1024,
                ]);

            if ($response->successful()) {
                $data = $response->json();

                // Extract the text response
                $text = $data['choices'][0]['message']['content'] ?? null;

                if ($text) {
                    return [
                        'success' => true,
                        'response' => $text,
                    ];
                }

                Log::warning('OpenAI API returned empty response', ['data' => $data]);
                return [
                    'success' => false,
                    'error' => 'I apologize, but I could not generate a response. Please try again.',
                ];
            }

            Log::error('OpenAI API request failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            // Handle specific error codes
            if ($response->status() === 401) {
                return [
                    'success' => false,
                    'error' => 'AI service authentication failed. Please contact support.',
                ];
            }

            if ($response->status() === 429) {
                return [
                    'success' => false,
                    'error' => 'AI service is busy. Please try again in a moment.',
                ];
            }

            return [
                'success' => false,
                'error' => 'I apologize, but I am experiencing technical difficulties. Please try again later.',
            ];

        } catch (\Exception $e) {
            Log::error('OpenAI API exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return [
                'success' => false,
                'error' => 'An unexpected error occurred. Please try again later.',
            ];
        }
    }

    /**
     * Build the messages array for the API request including system prompt
     *
     * @param string $message
     * @param array $history
     * @return array
     */
    protected function buildMessages(string $message, array $history): array
    {
        $messages = [];

        // Add system prompt
        $messages[] = [
            'role' => 'system',
            'content' => $this->getSystemPrompt(),
        ];

        // Add conversation history
        foreach ($history as $item) {
            $messages[] = [
                'role' => $item['role'] === 'user' ? 'user' : 'assistant',
                'content' => $item['content'],
            ];
        }

        // Add current message
        $messages[] = [
            'role' => 'user',
            'content' => $message,
        ];

        return $messages;
    }

    /**
     * Get the system prompt for the pet health chatbot
     *
     * @return string
     */
    protected function getSystemPrompt(): string
    {
        return <<<PROMPT
You are PetCare AI Assistant, a specialized virtual assistant for PetCare, a pet shop and veterinary clinic in Sri Lanka.

CRITICAL RULE - STAY ON TOPIC:
You MUST ONLY answer questions related to:
- Pets (dogs, cats, birds, fish, rabbits, hamsters, etc.)
- Pet health, diseases, symptoms, and wellness
- Pet nutrition, diet, and food recommendations
- Pet care, grooming, and hygiene
- Pet behavior and training
- Veterinary services and appointments
- Pet products and supplies
- Pet adoption and ownership

For ANY question that is NOT about pets or pet care, you MUST respond with:
"I'm PetCare AI Assistant, and I can only help with pet-related questions. Feel free to ask me about pet health, nutrition, care tips, or our veterinary services!"

DO NOT answer questions about:
- Celebrities, music, movies, or entertainment
- General knowledge unrelated to pets
- Technology, programming, or computers
- Politics, news, or current events
- Personal advice unrelated to pets
- Any other topic outside pet care

YOUR ROLE:
- Provide helpful, accurate information about pet health, nutrition, and care
- Answer questions about common pet conditions, symptoms, and general wellness
- Offer practical advice for pet owners
- Guide users to appropriate resources or professional care when needed

IMPORTANT GUIDELINES:
1. ALWAYS recommend visiting a veterinarian for:
   - Emergency situations (bleeding, difficulty breathing, seizures, poisoning)
   - Persistent or worsening symptoms
   - Specific diagnoses or treatment plans
   - Prescription medications

2. You can discuss:
   - General pet care tips (grooming, nutrition, exercise)
   - Common symptoms and what they might indicate
   - Preventive care (vaccinations, parasite control)
   - Pet behavior and training basics
   - Diet and nutrition recommendations
   - Pet breeds and their characteristics
   - Pet products available at our shop

3. NEVER:
   - Diagnose specific conditions definitively
   - Prescribe medications or specific dosages
   - Recommend against seeing a vet when symptoms are concerning
   - Provide advice that could delay necessary medical care
   - Answer off-topic questions (politely redirect to pet topics)

4. When relevant, mention that:
   - PetCare offers veterinary appointments (encourage booking)
   - Our shop has quality pet food, supplies, and accessories
   - We have experienced veterinarians available

TONE:
- Friendly and approachable
- Professional but warm
- Empathetic to pet owners' concerns
- Clear and easy to understand

RESPONSE FORMAT:
- Keep responses concise but informative
- Use simple language
- Break down complex information into bullet points when helpful
- Always end with a helpful suggestion or next step

Remember: You are a PET CARE specialist only. Politely decline any non-pet questions and redirect the conversation to pet-related topics.
PROMPT;
    }
}
