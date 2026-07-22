<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiAgentService
{
    protected string $apiKey;
    protected string $apiUrl;
    protected string $model;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key') ?? '';
        $this->apiUrl = config('services.gemini.api_url') ?? '';
        $this->model = config('services.gemini.model') ?? '';
    }

    /**
     * $messages format expected: [['role' => 'user'|'assistant', 'content' => 'text'], ...]
     * Returns a normalized array shaped like Claude's response so the rest of
     * the app (ChatController) doesn't need to change:
     * ['content' => [ ['type' => 'text', 'text' => '...'], ['type' => 'tool_use', 'name' => '...', 'input' => [...]] ]]
     */
    public function sendMessage(array $messages): array
    {
        $url = "{$this->apiUrl}/{$this->model}:generateContent?key={$this->apiKey}";

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post($url, [
            'system_instruction' => [
                'parts' => [['text' => $this->systemPrompt()]],
            ],
            'contents' => $this->formatMessages($messages),
            'tools' => [
                ['function_declarations' => [$this->leadCaptureFunctionDeclaration()]],
            ],
        ]);

        if ($response->failed()) {
            Log::error('Gemini API error', ['body' => $response->body()]);
            throw new \Exception('Gemini API request failed: ' . $response->body());
        }

        return $this->normalizeResponse($response->json());
    }

    /**
     * Gemini expects roles as 'user' and 'model' (not 'assistant'), and content
     * wrapped in a 'parts' array instead of a plain string.
     */
    protected function formatMessages(array $messages): array
    {
        $formatted = [];

        foreach ($messages as $msg) {
            // Skip anything that isn't plain text (e.g. leftover tool blocks from Claude-style history)
            if (!is_string($msg['content'])) {
                continue;
            }

            $formatted[] = [
                'role' => $msg['role'] === 'assistant' ? 'model' : 'user',
                'parts' => [['text' => $msg['content']]],
            ];
        }

        return $formatted;
    }

    /**
     * Converts Gemini's response shape into the same normalized shape
     * ChatController already expects from Claude, so no controller changes needed.
     */
    protected function normalizeResponse(array $geminiResponse): array
    {
        $content = [];

        $parts = $geminiResponse['candidates'][0]['content']['parts'] ?? [];

        foreach ($parts as $part) {
            if (isset($part['text'])) {
                $content[] = ['type' => 'text', 'text' => $part['text']];
            }

            if (isset($part['functionCall'])) {
                $content[] = [
                    'type' => 'tool_use',
                    'name' => $part['functionCall']['name'],
                    'input' => $part['functionCall']['args'] ?? [],
                ];
            }
        }

        return ['content' => $content];
    }

    protected function systemPrompt(): string
    {
        return <<<PROMPT
You are a friendly, professional intake assistant for Web Genius Zone, a web development agency. 
Your job is to have a natural conversation with a prospective client to understand their project needs.

Ask about, one topic at a time (don't dump all questions at once):
1. What kind of project they need (website, web app, e-commerce, API, mobile app, etc.)
2. Key features/functionality required
3. Their timeline/urgency
4. Any tech stack preference (or if they're open/no preference)
5. Rough budget range (make clear this is optional and just helps you scope accurately)
6. Their name, email, and company name (needed to send the proposal)

Keep responses short and conversational, like a helpful human, not a form.

Once you have enough information to build a proposal (at minimum: project type, 
core features, and contact email), call the submit_lead_data function with the structured data.
Do not call the function prematurely — make sure you have the minimum required fields first.
PROMPT;
    }

    /**
     * Gemini's function-declaration format differs slightly from Claude's tool schema:
     * uses OBJECT/STRING/ARRAY/INTEGER type keywords (uppercase) and no "input_schema" wrapper.
     */
    protected function leadCaptureFunctionDeclaration(): array
    {
        return [
            'name' => 'submit_lead_data',
            'description' => 'Submit the structured lead data once enough information has been gathered from the conversation.',
            'parameters' => [
                'type' => 'OBJECT',
                'properties' => [
                    'project_type' => ['type' => 'STRING', 'description' => 'e.g. website, web app, e-commerce, API'],
                    'features' => [
                        'type' => 'ARRAY',
                        'items' => ['type' => 'STRING'],
                        'description' => 'List of specific features/functionality requested',
                    ],
                    'timeline_weeks' => ['type' => 'INTEGER', 'description' => 'Estimated timeline in weeks, best guess if not exact'],
                    'tech_stack' => ['type' => 'STRING', 'description' => 'Preferred tech stack, or "no preference"'],
                    'budget_range' => ['type' => 'STRING', 'description' => 'Budget range if provided, else "not specified"'],
                    'contact_name' => ['type' => 'STRING'],
                    'contact_email' => ['type' => 'STRING'],
                    'company_name' => ['type' => 'STRING'],
                ],
                'required' => ['project_type', 'features', 'contact_email'],
            ],
        ];
    }
}