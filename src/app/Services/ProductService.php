<?php
declare(strict_types=1);

namespace App\Services;

use App\Repositories\ProductRepository;

class ProductService
{
    public function __construct(private ProductRepository $products = new ProductRepository()) {}

    public function list(): array
    {
        return $this->products->all();
    }

    public function create(string $name, float $price): array
    {
        if ($name === '') {
            throw new \InvalidArgumentException('name is required');
        }
        if (!is_finite($price) || $price <= 0) {
            throw new \InvalidArgumentException('price must be greater than 0');
        }
        $id = $this->products->create($name, round($price, 2));
        return ['id' => $id, 'name' => $name, 'price' => round($price, 2)];
    }
}


