<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Lead;
use App\Services\ClaudeAgentService;
use App\Jobs\ProcessLeadJob;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChatController extends Controller
{
   public function sendMessage(Request $request, ClaudeAgentService $claude)
    {
        $request->validate([
            'message' => 'required|string',
            'session_id' => 'nullable|string',
        ]);

        $sessionId = $request->input('session_id') ?? (string) Str::uuid();

        $conversation = Conversation::firstOrCreate(
            ['session_id' => $sessionId],
            ['messages' => []]
        );

        $messages = $conversation->messages ?? [];
        $messages[] = ['role' => 'user', 'content' => $request->input('message')];

        $result = $claude->sendMessage($messages);

        $leadCaptured = false;
        $assistantTextParts = [];

        foreach ($result['content'] as $block) {
            if ($block['type'] === 'text') {
                $assistantTextParts[] = $block['text'];
            }

            if ($block['type'] === 'tool_use' && $block['name'] === 'submit_lead_data') {
                $lead = $this->createLeadFromToolInput($block['input'], $messages);
                $conversation->lead_id = $lead->id;
                $leadCaptured = true;

                // Dispatch the background pipeline
                ProcessLeadJob::dispatch($lead);
            }
        }

        $assistantText = implode("\n", $assistantTextParts) ?: "Thanks! I've got what I need — your proposal is being prepared now.";

        $messages[] = ['role' => 'assistant', 'content' => $result['content']];
        $conversation->messages = $messages;
        $conversation->save();

        return response()->json([
            'session_id' => $sessionId,
            'reply' => $assistantText,
            'lead_captured' => $leadCaptured,
        ]);
    }

    protected function createLeadFromToolInput(array $input, array $messages): Lead
    {
        return Lead::create([
            'name' => $input['contact_name'] ?? null,
            'email' => $input['contact_email'],
            'company' => $input['company_name'] ?? null,
            'project_type' => $input['project_type'],
            'features' => $input['features'],
            'tech_stack' => $input['tech_stack'] ?? 'no preference',
            'timeline_weeks' => $input['timeline_weeks'] ?? null,
            'budget_range' => $input['budget_range'] ?? 'not specified',
            'status' => 'processing',
            'raw_conversation' => $messages,
        ]);
    }
}