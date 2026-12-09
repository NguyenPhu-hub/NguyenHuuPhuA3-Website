<?php
require_once __DIR__ . '/Database.php';

class Product
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // Yêu cầu 3 + 4: danh sách sản phẩm kèm tên danh mục (JOIN), có thể lọc theo danh mục
    public function getAll(?int $categoryId = null): array
    {
        $sql = 'SELECT p.id, p.name, p.price, p.quantity, p.category_id, c.name AS category_name
                FROM products p
                INNER JOIN categories c ON p.category_id = c.id';
        $params = [];

        if ($categoryId !== null && $categoryId > 0) {
            $sql .= ' WHERE p.category_id = :category_id';
            $params[':category_id'] = $categoryId;
        }

        $sql .= ' ORDER BY p.id DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Yêu cầu 2: lưu sản phẩm mới bằng PDO (prepared statement)
    public function create(string $name, float $price, int $quantity, int $categoryId): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO products (name, price, quantity, category_id)
             VALUES (:name, :price, :quantity, :category_id)'
        );
        return $stmt->execute([
            ':name'        => $name,
            ':price'       => $price,
            ':quantity'    => $quantity,
            ':category_id' => $categoryId,
        ]);
    }

    // Yêu cầu 5: xóa sản phẩm
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM products WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }
}
