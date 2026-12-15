<?php
// app/models/InventoryLog.php
// Bai tap mo rong Buoi 8: so nhat ky bien dong ton kho.
class InventoryLog extends Model
{
    protected static string $table = 'inventory_logs';

    /**
     * Ghi 1 dong nhat ky. Goi TRONG CUNG transaction voi thao tac doi ton kho
     * (de nhat ky va ton kho luon khop nhau) - tham so $db la ket noi dang mo transaction.
     */
    public static function record(
        PDO $db,
        int $productId,
        string $type,
        int $quantity,
        ?int $orderId = null,
        ?int $createdBy = null,
        ?string $note = null
    ): void {
        $stockStmt = $db->prepare('SELECT stock FROM products WHERE id = :id');
        $stockStmt->execute(['id' => $productId]);
        $stockAfter = $stockStmt->fetchColumn();

        $db->prepare(
            'INSERT INTO inventory_logs (product_id, change_type, quantity, stock_after, order_id, created_by, note, created_at)
             VALUES (:pid, :type, :qty, :after, :oid, :by, :note, CURRENT_TIMESTAMP)'
        )->execute([
            'pid'   => $productId,
            'type'  => $type,
            'qty'   => $quantity,
            'after' => $stockAfter === false ? null : (int) $stockAfter,
            'oid'   => $orderId,
            'by'    => $createdBy,
            'note'  => $note,
        ]);
    }

    /** Nhat ky moi nhat truoc, kem ten san pham va nguoi thuc hien */
    public static function recent(int $limit = 100): array
    {
        $sql = "SELECT l.*, p.name AS product_name, p.sku, u.full_name AS user_name, o.code AS order_code
                FROM inventory_logs l
                JOIN products p ON p.id = l.product_id
                LEFT JOIN users u ON u.id = l.created_by
                LEFT JOIN orders o ON o.id = l.order_id
                ORDER BY l.created_at DESC, l.id DESC
                LIMIT :limit";
        $stmt = static::db()->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
