<?php
// app/controllers/admin/AdminInventoryController.php
class AdminInventoryController extends AdminController
{
    private const LOW_STOCK_THRESHOLD = 5;

    public function index(): void
    {
        $lowStockOnly = isset($_GET['low_stock']);

        $sql = "SELECT p.*, pi.file_name AS image
                FROM products p
                LEFT JOIN product_images pi ON pi.product_id = p.id AND pi.is_primary = 1
                WHERE p.status = 'active'";
        if ($lowStockOnly) {
            $sql .= ' AND p.stock < ' . self::LOW_STOCK_THRESHOLD;
        }
        $sql .= ' ORDER BY p.stock ASC';

        $products = Database::getInstance()->query($sql)->fetchAll();

        $this->view('admin/inventory/index', [
            'pageTitle'    => 'Quản lý tồn kho',
            'products'     => $products,
            'lowStockOnly' => $lowStockOnly,
            'threshold'    => self::LOW_STOCK_THRESHOLD,
        ]);
    }

    /** Nhap them hang - CONG THEM vao ton kho hien co (khong ghi de), kem ghi nhat ky trong 1 transaction */
    public function update(): void
    {
        verify_csrf($_POST['csrf_token'] ?? '');

        $id     = (int) ($_POST['id'] ?? 0);
        $addQty = (int) ($_POST['add_quantity'] ?? 0);

        if ($addQty > 0 && Product::find($id)) {
            $db = Database::getInstance();
            $db->beginTransaction();
            try {
                $db->prepare('UPDATE products SET stock = stock + :qty WHERE id = :id')
                   ->execute(['qty' => $addQty, 'id' => $id]);
                InventoryLog::record($db, $id, 'import', $addQty, null, Auth::id(), 'Nhập thêm hàng');
                $db->commit();
                flash('success', 'Đã nhập thêm ' . $addQty . ' sản phẩm vào kho.');
            } catch (Throwable $e) {
                $db->rollBack();
                flash('error', 'Không thể nhập kho: ' . e($e->getMessage()));
            }
        } else {
            flash('error', 'Số lượng nhập phải lớn hơn 0.');
        }

        $this->redirect('admin/inventory');
    }

    /** Bai tap mo rong Buoi 8: xem so nhat ky bien dong ton kho */
    public function logs(): void
    {
        $this->view('admin/inventory/logs', [
            'pageTitle' => 'Nhật ký tồn kho',
            'logs'      => InventoryLog::recent(200),
        ]);
    }
}
