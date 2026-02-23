<?php

namespace CoreBank\Forex\Routing;

use CoreBank\Forex\Http\JsonResponse;
use CoreBank\Forex\Controllers\ForexController;

class Router
{
    public function handle(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';

        if ($path === '/api/v1/forex/health') {
            (new JsonResponse(['status' => 'ok', 'service' => 'forex-service']))->send();
            return;
        }

        if ($path === '/api/v1/forex/rates' && $method === 'GET') {
            (new ForexController())->rates();
            return;
        }

        if ($path === '/api/v1/forex/convert' && $method === 'POST') {
            (new ForexController())->convert();
            return;
        }

        (new JsonResponse(['error' => 'Not Found'], 404))->send();
    }
}

