<?php

namespace CoreBank\AiAssistant\Controllers;

use CoreBank\AiAssistant\Http\JsonResponse;

class ChatController
{
    public function chat(): void
    {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];
        $message = $input['message'] ?? '';

        if ($message === '') {
            (new JsonResponse(['error' => 'Missing message'], 422))->send();
            return;
        }

        // Stubbed logic: echoes back message with a simple rule-based hint.
        $reply = 'This is a stubbed AI assistant. For real AI, integrate with an LLM provider. '
            . 'You said: ' . $message;

        (new JsonResponse([
            'reply' => $reply,
        ]))->send();
    }
}

