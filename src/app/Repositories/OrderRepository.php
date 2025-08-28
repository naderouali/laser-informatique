<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Database\Connection;
use PDO;

class OrderRepository
{
    public function all(): array
    {
        $pdo = Connection::get();
        $orders = $pdo->query('SELECT id, total_price FROM orders ORDER BY id DESC')->fetchAll();
        foreach ($orders as &$order) {
            $stmt = $pdo->prepare('SELECT product_id FROM order_products WHERE order_id = ?');
            $stmt->execute([(int)$order['id']]);
            $order['products'] = array_map('intval', array_column($stmt->fetchAll(), 'product_id'));
        }
        return $orders;
    }

    public function create(array $productIds, float $total): int
    {
        $pdo = Connection::get();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('INSERT INTO orders (total_price) VALUES (?)');
            $stmt->execute([$total]);
            $orderId = (int)$pdo->lastInsertId();
            $stmt = $pdo->prepare('INSERT INTO order_products (order_id, product_id) VALUES (?, ?)');
            foreach ($productIds as $pid) {
                $stmt->execute([$orderId, (int)$pid]);
            }
            $pdo->commit();
            return $orderId;
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}


