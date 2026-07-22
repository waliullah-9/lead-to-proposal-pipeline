<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ClaudeAgentService
{
    protected string $apiKey;
    protected string $apiUrl;
    protected string $model;
    protected bool $mockMode;

    public function __construct()
    {
        $this->apiKey = config('services.anthropic.api_key') ?? '';
        $this->apiUrl = config('services.anthropic.api_url') ?? '';
        $this->model = config('services.anthropic.model') ?? '';
        $this->mockMode = config('services.anthropic.mock_mode', false);
    }

    public function sendMessage(array $messages): array
    {
        if ($this->mockMode) {
            return $this->mockResponse($messages);
        }

        $response = Http::withHeaders([
            'x-api-key' => $this->apiKey,
            'anthropic-version' => '2023-06-01',
            'content-type' => 'application/json',
        ])->post($this->apiUrl, [
            'model' => $this->model,
            'max_tokens' => 1024,
            'system' => $this->systemPrompt(),
            'messages' => $messages,
            'tools' => [$this->leadCaptureTool()],
        ]);

        if ($response->failed()) {
            Log::error('Claude API error', ['body' => $response->body()]);
            throw new \Exception('Claude API request failed: ' . $response->body());
        }

        return $response->json();
    }

    /**
     * FREE MOCK MODE — simulates Claude's behavior without calling the real API.
     * Lets you build/test the PDF, email, and DB pipeline at zero cost.
     * On message 1-2: replies with text only.
     * On message 3+: fires the submit_lead_data tool with fake but realistic data.
     */
    protected function mockResponse(array $messages): array
    {
        $userMessageCount = collect($messages)->where('role', 'user')->count();

        if ($userMessageCount < 3) {
            $replies = [
                "Got it! Could you tell me a bit more about the key features you need?",
                "Great, thanks. What's your rough timeline for this project?",
            ];
            $text = $replies[$userMessageCount - 1] ?? "Thanks! Tell me a bit more.";

            return [
                'content' => [
                    ['type' => 'text', 'text' => $text],
                ],
            ];
        }

        // Simulate enough info gathered — trigger the tool call
        return [
            'content' => [
                ['type' => 'text', 'text' => "Perfect, I've got everything I need! Preparing your proposal now."],
                [
                    'type' => 'tool_use',
                    'id' => 'mock_tool_' . uniqid(),
                    'name' => 'submit_lead_data',
                    'input' => [
                        'project_type' => 'e-commerce website',
                        'features' => ['user authentication', 'payment gateway', 'admin dashboard', 'wordpress setup'],
                        'timeline_weeks' => 4,
                        'tech_stack' => 'no preference',
                        'budget_range' => '$1000-$2000',
                        'contact_name' => 'Test User',
                        'contact_email' => 'testuser@example.com',
                        'company_name' => 'Test Cosmetics Co',
                    ],
                ],
            ],
        ];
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
core features, and contact email), call the submit_lead_data tool with the structured data.
Do not call the tool prematurely — make sure you have the minimum required fields first.
PROMPT;
    }

    protected function leadCaptureTool(): array
    {
        return [
            'name' => 'submit_lead_data',
            'description' => 'Submit the structured lead data once enough information has been gathered from the conversation.',
            'input_schema' => [
                'type' => 'object',
                'properties' => [
                    'project_type' => ['type' => 'string', 'description' => 'e.g. website, web app, e-commerce, API'],
                    'features' => [
                        'type' => 'array',
                        'items' => ['type' => 'string'],
                        'description' => 'List of specific features/functionality requested',
                    ],
                    'timeline_weeks' => ['type' => 'integer', 'description' => 'Estimated timeline in weeks, best guess if not exact'],
                    'tech_stack' => ['type' => 'string', 'description' => 'Preferred tech stack, or "no preference"'],
                    'budget_range' => ['type' => 'string', 'description' => 'Budget range if provided, else "not specified"'],
                    'contact_name' => ['type' => 'string'],
                    'contact_email' => ['type' => 'string'],
                    'company_name' => ['type' => 'string'],
                ],
                'required' => ['project_type', 'features', 'contact_email'],
            ],
        ];
    }
}