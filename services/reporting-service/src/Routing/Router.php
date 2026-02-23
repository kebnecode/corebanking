<?php

namespace CoreBank\Reporting\Routing;

use CoreBank\Reporting\Http\JsonResponse;
use CoreBank\Reporting\Controllers\ReportingController;

class Router
{
    public function handle(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';

        if ($path === '/api/v1/reporting/health') {
            (new JsonResponse(['status' => 'ok', 'service' => 'reporting-service']))->send();
            return;
        }

        if (preg_match('#^/api/v1/reporting/accounts/(\\d+)/statement$#', $path, $matches) && $method === 'GET') {
            (new ReportingController())->statementForCustomer((int)$matches[1]);
            return;
        }

        if ($path === '/api/v1/reporting/summary' && $method === 'GET') {
            (new ReportingController())->summary();
            return;
        }

        (new JsonResponse(['error' => 'Not Found'], 404))->send();
    }
}

