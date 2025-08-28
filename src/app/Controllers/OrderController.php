<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Http\Request;
use App\Response;
use App\Services\OrderService;

final class OrderController
{
    public function __construct(private OrderService $service = new OrderService()) {}

    public function index(): void
    {
        Response::json(['data' => $this->service->list()]);
    }

    public function store(Request $request): void
    {
        $body = $request->json();
        $products = $body['products'] ?? [];
        if (!is_array($products)) {
            Response::error('Validation failed', 422, ['products' => 'must be an array']);
            return;
        }
        $products = array_values(array_map('intval', $products));
        try {
            $created = $this->service->create($products);
            Response::json(['data' => $created], 201);
        } catch (\InvalidArgumentException $e) {
            Response::error('Validation failed', 422, ['detail' => $e->getMessage()]);
        }
    }
}


