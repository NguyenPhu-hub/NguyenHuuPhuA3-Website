<?php
$typeLabel = ['import' => ['bg-primary', 'Nhập hàng'], 'sale' => ['bg-warning text-dark', 'Bán'], 'refund' => ['bg-success', 'Hoàn kho']];
?>
<div class="mb-3">
    <a href="<?= e(base_url('admin/inventory')) ?>" class="btn btn-sm btn-outline-secondary">&larr; Về quản lý tồn kho</a>
</div>

<div class="table-responsive">
    <table class="table table-sm table-bordered bg-white align-middle">
        <thead class="table-light">
            <tr>
                <th>Thời gian</th><th>Sản phẩm</th><th>Loại</th><th>Số lượng</th>
                <th>Tồn sau</th><th>Đơn hàng</th><th>Người thực hiện</th><th>Ghi chú</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($logs as $l): ?>
                <?php [$cls, $lbl] = $typeLabel[$l['change_type']] ?? ['bg-secondary', $l['change_type']]; ?>
                <tr>
                    <td class="small"><?= e(date('d/m/Y H:i', strtotime($l['created_at']))) ?></td>
                    <td class="small"><?= e($l['product_name']) ?> <span class="text-muted">(<?= e($l['sku']) ?>)</span></td>
                    <td><span class="badge <?= $cls ?>"><?= e($lbl) ?></span></td>
                    <td class="small fw-bold <?= (int) $l['quantity'] < 0 ? 'text-danger' : 'text-success' ?>">
                        <?= ((int) $l['quantity'] > 0 ? '+' : '') . (int) $l['quantity'] ?>
                    </td>
                    <td class="small"><?= $l['stock_after'] !== null ? (int) $l['stock_after'] : '' ?></td>
                    <td class="small"><?= e($l['order_code'] ?? '') ?></td>
                    <td class="small"><?= e($l['user_name'] ?? 'Hệ thống') ?></td>
                    <td class="small"><?= e($l['note'] ?? '') ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($logs)): ?>
                <tr><td colspan="8" class="text-center text-muted py-4">Chưa có biến động tồn kho nào được ghi nhận.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
