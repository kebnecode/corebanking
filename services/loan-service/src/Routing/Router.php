<?php

namespace CoreBank\Loan\Routing;

use CoreBank\Loan\Http\JsonResponse;
use CoreBank\Loan\Controllers\LoanController;

class Router
{
    public function handle(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';

        if ($path === '/api/v1/loans/health') {
            (new JsonResponse(['status' => 'ok', 'service' => 'loan-service']))->send();
            return;
        }

        if ($path === '/api/v1/loans' && $method === 'POST') {
            (new LoanController())->apply();
            return;
        }

        if (preg_match('#^/api/v1/loans/(\\d+)$#', $path, $matches) && $method === 'GET') {
            (new LoanController())->show((int)$matches[1]);
            return;
        }

        if (preg_match('#^/api/v1/loans/customer/(\\d+)$#', $path, $matches) && $method === 'GET') {
            (new LoanController())->forCustomer((int)$matches[1]);
            return;
        }

        (new JsonResponse(['error' => 'Not Found'], 404))->send();
    }
}

