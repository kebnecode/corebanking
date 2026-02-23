<?php

namespace CoreBank\Fraud\Routing;

use CoreBank\Fraud\Http\JsonResponse;
use CoreBank\Fraud\Controllers\FraudController;

class Router
{
    public function handle(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';

        if ($path === '/api/v1/fraud/health') {
            (new JsonResponse(['status' => 'ok', 'service' => 'fraud-service']))->send();
            return;
        }

        if ($path === '/api/v1/fraud/evaluate' && $method === 'POST') {
            (new FraudController())->evaluate();
            return;
        }

        if ($path === '/api/v1/fraud/alerts' && $method === 'GET') {
            (new FraudController())->listAlerts();
            return;
        }

        (new JsonResponse(['error' => 'Not Found'], 404))->send();
    }
}

