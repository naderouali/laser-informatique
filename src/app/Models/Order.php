<?php
declare(strict_types=1);

namespace App\Models;

final class Order
{
    public int $id;
    /** @var int[] */
    public array $products;
    public float $total_price;
}


