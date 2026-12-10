<?php
require_once __DIR__ . '/../config/database.php';

class Order
{
    public static function create(string $customerName, float $totalAmount): int
    {
        $pdo  = Database::connect();
        $stmt = $pdo->prepare(
            'INSERT INTO orders (customer_name, total_amount) VALUES (:name, :total)'
        );
        $stmt->execute([':name' => $customerName, ':total' => $totalAmount]);
        return (int) $pdo->lastInsertId();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connect()->prepare('SELECT * FROM orders WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }
}
