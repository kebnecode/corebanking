<?php

namespace CoreBank\Auth\Routing;

use CoreBank\Auth\Http\JsonResponse;
use CoreBank\Auth\Controllers\AuthController;

class Router
{
    public function handle(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';

        header('Content-Type: application/json');

        if ($path === '/api/v1/auth/health') {
            (new JsonResponse(['status' => 'ok', 'service' => 'auth-service']))->send();
            return;
        }

        if ($path === '/api/v1/auth/register' && $method === 'POST') {
            (new AuthController())->register();
            return;
        }

        if ($path === '/api/v1/auth/login' && $method === 'POST') {
            (new AuthController())->login();
            return;
        }

        (new JsonResponse(['error' => 'Not Found'], 404))->send();
    }
}

