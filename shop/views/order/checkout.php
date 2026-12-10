<?php require __DIR__ . '/../layout/header.php'; ?>

<h2 class="mb-4">Đặt hàng</h2>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header">Thông tin khách hàng</div>
            <div class="card-body">
                <form action="index.php?c=order&a=place" method="post" novalidate>
                    <div class="mb-3">
                        <label for="customer_name" class="form-label">Tên khách hàng</label>
                        <input type="text" id="customer_name" name="customer_name"
                               class="form-control <?= isset($errors['customer_name']) ? 'is-invalid' : '' ?>"
                               value="<?= htmlspecialchars($old['customer_name'] ?? '') ?>"
                               placeholder="Nhập họ tên" required>
                        <?php if (isset($errors['customer_name'])): ?>
                            <div class="invalid-feedback"><?= htmlspecialchars($errors['customer_name']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="index.php?c=cart&a=index" class="btn btn-outline-secondary">← Quay lại giỏ hàng</a>
                        <button type="submit" class="btn btn-success">Xác nhận đặt hàng</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header">Tóm tắt đơn hàng</div>
            <ul class="list-group list-group-flush">
                <?php foreach ($cart as $item): ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <span><?= htmlspecialchars($item['name']) ?> × <?= (int) $item['quantity'] ?></span>
                        <span><?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?> ₫</span>
                    </li>
                <?php endforeach; ?>
                <li class="list-group-item d-flex justify-content-between fw-bold fs-5">
                    <span>Tổng tiền</span>
                    <span class="text-danger"><?= number_format($total, 0, ',', '.') ?> ₫</span>
                </li>
            </ul>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
