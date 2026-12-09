<?php
require_once __DIR__ . '/Database.php';

class Category
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // Lấy tất cả danh mục (dùng cho dropdown ở form thêm và form lọc)
    public function all(): array
    {
        return $this->db->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
    }

    public function exists(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM categories WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn() > 0;
    }
}
