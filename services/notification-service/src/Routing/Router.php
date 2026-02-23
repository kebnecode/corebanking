<?php

namespace CoreBank\Notification\Routing;

use CoreBank\Notification\Http\JsonResponse;
use CoreBank\Notification\Controllers\NotificationController;

class Router
{
    public function handle(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';

        if ($path === '/api/v1/notifications/health') {
            (new JsonResponse(['status' => 'ok', 'service' => 'notification-service']))->send();
            return;
        }

        if ($path === '/api/v1/notifications' && $method === 'POST') {
            (new NotificationController())->send();
            return;
        }

        (new JsonResponse(['error' => 'Not Found'], 404))->send();
    }
}

