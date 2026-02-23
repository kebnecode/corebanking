<?php

namespace CoreBank\AiAssistant\Routing;

use CoreBank\AiAssistant\Http\JsonResponse;
use CoreBank\AiAssistant\Controllers\ChatController;

class Router
{
    public function handle(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';

        if ($path === '/api/v1/ai-assistant/health') {
            (new JsonResponse(['status' => 'ok', 'service' => 'ai-assistant-service']))->send();
            return;
        }

        if ($path === '/api/v1/ai-assistant/chat' && $method === 'POST') {
            (new ChatController())->chat();
            return;
        }

        (new JsonResponse(['error' => 'Not Found'], 404))->send();
    }
}

