<?php

namespace CoreBank\Customer\Routing;

use CoreBank\Customer\Http\JsonResponse;
use CoreBank\Customer\Controllers\CustomerController;

class Router
{
    public function handle(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';

        if ($path === '/api/v1/customers/health') {
            (new JsonResponse(['status' => 'ok', 'service' => 'customer-service']))->send();
            return;
        }

        if ($path === '/api/v1/customers' && $method === 'POST') {
            (new CustomerController())->create();
            return;
        }

        // Match /api/v1/customers/{id}
        if (preg_match('#^/api/v1/customers/(\d+)$#', $path, $matches) && $method === 'GET') {
            $id = (int)$matches[1];
            (new CustomerController())->show($id);
            return;
        }

        (new JsonResponse(['error' => 'Not Found'], 404))->send();
    }
}

