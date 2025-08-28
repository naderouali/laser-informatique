<?php
declare(strict_types=1);

namespace App\Services;

use App\Repositories\OrderRepository;
use App\Repositories\ProductRepository;

class OrderService
{
    public function __construct(
        private OrderRepository $orders = new OrderRepository(),
        private ProductRepository $products = new ProductRepository()
    ) {}

    public function list(): array
    {
        return $this->orders->all();
    }

    public function create(array $productIds): array
    {
        if (count($productIds) === 0) {
            throw new \InvalidArgumentException('products must be a non-empty array of IDs');
        }
        // validate products exist and compute total
        $rows = $this->products->findManyByIds(array_map('intval', $productIds));
        $foundIds = array_map(fn($r) => (int)$r['id'], $rows);
        sort($foundIds);
        $expected = array_map('intval', $productIds);
        sort($expected);
        if ($foundIds !== $expected) {
            throw new \InvalidArgumentException('one or more products do not exist');
        }
        $total = 0.0;
        foreach ($rows as $r) {
            $total += (float)$r['price'];
        }
        $total = round($total, 2);
        $orderId = $this->orders->create($expected, $total);
        return ['id' => $orderId, 'products' => $expected, 'total_price' => $total];
    }
}


