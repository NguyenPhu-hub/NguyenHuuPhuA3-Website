<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="text-center py-5">
    <div class="display-1 text-success">✔</div>
    <h2 class="mt-3">Đặt hàng thành công!</h2>
    <p class="lead mb-1">Cảm ơn <strong><?= htmlspecialchars($order['customer_name']) ?></strong>.</p>
    <p class="mb-1">Mã đơn hàng: <strong>#<?= (int) $order['id'] ?></strong></p>
    <p class="mb-1">Tổng tiền: <strong class="text-danger"><?= number_format($order['total_amount'], 0, ',', '.') ?> ₫</strong></p>
    <p class="text-muted">Thời gian đặt: <?= htmlspecialchars($order['created_at']) ?></p>
    <a href="index.php?c=product&a=index" class="btn btn-primary mt-3">Tiếp tục mua sắm</a>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
