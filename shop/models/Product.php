<?php
require_once __DIR__ . '/../config/database.php';

class Product
{
    public static function all(): array
    {
        return Database::connect()->query('SELECT * FROM products ORDER BY id')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connect()->prepare('SELECT * FROM products WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }
}
