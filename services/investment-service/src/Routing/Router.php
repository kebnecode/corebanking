<?php

namespace CoreBank\Investment\Routing;

use CoreBank\Investment\Http\JsonResponse;
use CoreBank\Investment\Controllers\InvestmentController;

class Router
{
    public function handle(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';

        if ($path === '/api/v1/investments/health') {
            (new JsonResponse(['status' => 'ok', 'service' => 'investment-service']))->send();
            return;
        }

        if ($path === '/api/v1/investments/fixed-deposits' && $method === 'POST') {
            (new InvestmentController())->createFixedDeposit();
            return;
        }

        if (preg_match('#^/api/v1/investments/fixed-deposits/(\\d+)$#', $path, $matches) && $method === 'GET') {
            (new InvestmentController())->showFixedDeposit((int)$matches[1]);
            return;
        }

        if (preg_match('#^/api/v1/investments/customer/(\\d+)$#', $path, $matches) && $method === 'GET') {
            (new InvestmentController())->forCustomer((int)$matches[1]);
            return;
        }

        (new JsonResponse(['error' => 'Not Found'], 404))->send();
    }
}

