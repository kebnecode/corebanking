<?php

namespace CoreBank\Audit\Routing;

use CoreBank\Audit\Http\JsonResponse;
use CoreBank\Audit\Controllers\AuditController;

class Router
{
    public function handle(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';

        if ($path === '/api/v1/audit/health') {
            (new JsonResponse(['status' => 'ok', 'service' => 'audit-service']))->send();
            return;
        }

        if ($path === '/api/v1/audit/log' && $method === 'POST') {
            (new AuditController())->log();
            return;
        }

        if (preg_match('#^/api/v1/audit/entity/([^/]+)/([^/]+)$#', $path, $matches) && $method === 'GET') {
            (new AuditController())->forEntity($matches[1], $matches[2]);
            return;
        }

        (new JsonResponse(['error' => 'Not Found'], 404))->send();
    }
}

