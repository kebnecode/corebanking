<?php

namespace CoreBank\Payment\Routing;

use CoreBank\Payment\Http\JsonResponse;
use CoreBank\Payment\Controllers\PaymentController;

class Router
{
    public function handle(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';

        if ($path === '/api/v1/payments/health') {
            (new JsonResponse(['status' => 'ok', 'service' => 'payment-service']))->send();
            return;
        }

        if ($path === '/api/v1/payments/interswitch/charge' && $method === 'POST') {
            (new PaymentController())->initiateInterswitchPayment();
            return;
        }

        if ($path === '/api/v1/payments/interswitch/callback' && $method === 'POST') {
            (new PaymentController())->handleInterswitchCallback();
            return;
        }

        if (preg_match('#^/api/v1/payments/([A-Za-z0-9\\-]+)$#', $path, $matches) && $method === 'GET') {
            (new PaymentController())->showByReference($matches[1]);
            return;
        }

        (new JsonResponse(['error' => 'Not Found'], 404))->send();
    }
}

