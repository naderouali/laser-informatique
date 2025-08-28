<?php
declare(strict_types=1);

namespace App;

use App\Http\Request;
use App\Response;

final class Router
{
    public function dispatch(): void
    {
        $request = new Request();

        $path = $request->path();
        $method = $request->method();

        // Public health
        if ($path === '/' && $method === 'GET') {
            Response::json(['status' => 'ok']);
            return;
        }

        // API prefix (allow running under a subdirectory like /laser-order-management/src/public)
        $apiPos = strpos($path, '/api');
        if ($apiPos === false) {
            Response::error('Not Found', 404);
            return;
        }
        $subpath = substr($path, $apiPos + 4) ?: '/';

        // Authenticate API routes only if AUTH_TOKEN is explicitly set
        $authHeader = $request->header('Authorization') ?? '';
        $token = trim(str_ireplace('Bearer', '', $authHeader));
        $expected = getenv('AUTH_TOKEN');
        if ($expected && $token !== $expected) {
            Response::error('Unauthorized', 401);
            return;
        }

        // Routes
        if ($subpath === '/products' && $method === 'GET') {
            (new \App\Controllers\ProductController())->index();
            return;
        }
        if ($subpath === '/products' && $method === 'POST') {
            (new \App\Controllers\ProductController())->store($request);
            return;
        }

        if ($subpath === '/orders' && $method === 'GET') {
            (new \App\Controllers\OrderController())->index();
            return;
        }
        if ($subpath === '/orders' && $method === 'POST') {
            (new \App\Controllers\OrderController())->store($request);
            return;
        }

        Response::error('Not Found', 404);
    }
}


