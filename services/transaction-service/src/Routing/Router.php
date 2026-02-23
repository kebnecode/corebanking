<?php

namespace CoreBank\Transaction\Routing;

use CoreBank\Transaction\Http\JsonResponse;
use CoreBank\Transaction\Controllers\TransactionController;

class Router
{
    public function handle(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';

        if ($path === '/api/v1/transactions/health') {
            (new JsonResponse(['status' => 'ok', 'service' => 'transaction-service']))->send();
            return;
        }

        if ($path === '/api/v1/transactions/transfer/internal' && $method === 'POST') {
            (new TransactionController())->internalTransfer();
            return;
        }

        if (preg_match('#^/api/v1/transactions/(\\d+)$#', $path, $matches) && $method === 'GET') {
            (new TransactionController())->show((int)$matches[1]);
            return;
        }

        if (preg_match('#^/api/v1/transactions/account/(\\d+)$#', $path, $matches) && $method === 'GET') {
            (new TransactionController())->forAccount((int)$matches[1]);
            return;
        }

        (new JsonResponse(['error' => 'Not Found'], 404))->send();
    }
}

