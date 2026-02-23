<?php

namespace CoreBank\Card\Routing;

use CoreBank\Card\Http\JsonResponse;
use CoreBank\Card\Controllers\CardController;

class Router
{
    public function handle(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';

        if ($path === '/api/v1/cards/health') {
            (new JsonResponse(['status' => 'ok', 'service' => 'card-service']))->send();
            return;
        }

        if ($path === '/api/v1/cards' && $method === 'POST') {
            (new CardController())->issue();
            return;
        }

        if (preg_match('#^/api/v1/cards/(\\d+)/block$#', $path, $matches) && $method === 'POST') {
            (new CardController())->block((int)$matches[1]);
            return;
        }

        if (preg_match('#^/api/v1/cards/(\\d+)/unblock$#', $path, $matches) && $method === 'POST') {
            (new CardController())->unblock((int)$matches[1]);
            return;
        }

        if (preg_match('#^/api/v1/cards/customer/(\\d+)$#', $path, $matches) && $method === 'GET') {
            (new CardController())->forCustomer((int)$matches[1]);
            return;
        }

        (new JsonResponse(['error' => 'Not Found'], 404))->send();
    }
}

