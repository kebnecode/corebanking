<?php

namespace CoreBank\Account\Routing;

use CoreBank\Account\Http\JsonResponse;
use CoreBank\Account\Controllers\AccountController;

class Router
{
    public function handle(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';

        if ($path === '/api/v1/accounts/health') {
            (new JsonResponse(['status' => 'ok', 'service' => 'account-service']))->send();
            return;
        }

        if ($path === '/api/v1/accounts' && $method === 'POST') {
            (new AccountController())->create();
            return;
        }

        if (preg_match('#^/api/v1/accounts/(\\d+)$#', $path, $matches) && $method === 'GET') {
            (new AccountController())->show((int)$matches[1]);
            return;
        }

        if (preg_match('#^/api/v1/accounts/customer/(\\d+)$#', $path, $matches) && $method === 'GET') {
            (new AccountController())->forCustomer((int)$matches[1]);
            return;
        }

        (new JsonResponse(['error' => 'Not Found'], 404))->send();
    }
}

