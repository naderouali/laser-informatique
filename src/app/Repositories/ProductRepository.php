<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Database\Connection;
use App\Models\Product;
use PDO;

class ProductRepository
{
    public function all(): array
    {
        $pdo = Connection::get();
        $stmt = $pdo->query('SELECT id, name, price FROM products ORDER BY id DESC');
        return $stmt->fetchAll();
    }

    public function create(string $name, float $price): int
    {
        $pdo = Connection::get();
        $stmt = $pdo->prepare('INSERT INTO products (name, price) VALUES (:name, :price)');
        $stmt->execute([':name' => $name, ':price' => $price]);
        return (int)$pdo->lastInsertId();
    }

    /** @return array<int,array{id:int,name:string,price:float}> */
    public function findManyByIds(array $ids): array
    {
        if (count($ids) === 0) {
            return [];
        }
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $pdo = Connection::get();
        $stmt = $pdo->prepare("SELECT id, name, price FROM products WHERE id IN ($placeholders)");
        $stmt->execute($ids);
        return $stmt->fetchAll();
    }
}


