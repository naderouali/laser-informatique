<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Http\Request;
use App\Response;
use App\Services\ProductService;

final class ProductController
{
    public function __construct(private ProductService $service = new ProductService()) {}

    public function index(): void
    {
        Response::json(['data' => $this->service->list()]);
    }

    public function store(Request $request): void
    {
        $body = $request->json();
        $name = (string)($body['name'] ?? '');
        $price = (float)($body['price'] ?? 0);
        try {
            $created = $this->service->create($name, $price);
            Response::json(['data' => $created], 201);
        } catch (\InvalidArgumentException $e) {
            Response::error('Validation failed', 422, ['detail' => $e->getMessage()]);
        }
    }
}


