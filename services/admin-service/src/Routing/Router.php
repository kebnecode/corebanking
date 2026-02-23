<?php

namespace CoreBank\Admin\Routing;

use CoreBank\Admin\Http\JsonResponse;
use CoreBank\Admin\Controllers\AdminController;

class Router
{
    public function handle(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';

        if ($path === '/api/v1/admin/health') {
            (new JsonResponse(['status' => 'ok', 'service' => 'admin-service']))->send();
            return;
        }

        if ($path === '/api/v1/admin/users' && $method === 'POST') {
            (new AdminController())->createUser();
            return;
        }

        if ($path === '/api/v1/admin/users' && $method === 'GET') {
            (new AdminController())->listUsers();
            return;
        }

        if (preg_match('#^/api/v1/admin/users/(\\d+)/role$#', $path, $matches) && $method === 'POST') {
            (new AdminController())->updateRole((int)$matches[1]);
            return;
        }

        if (preg_match('#^/api/v1/admin/users/(\\d+)/status$#', $path, $matches) && $method === 'POST') {
            (new AdminController())->updateStatus((int)$matches[1]);
            return;
        }

        (new JsonResponse(['error' => 'Not Found'], 404))->send();
    }
}

