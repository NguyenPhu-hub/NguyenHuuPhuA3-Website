<?php require __DIR__ . '/../layout/header.php'; ?>

<h2 class="mb-4">Giỏ hàng của bạn</h2>

<?php if (empty($cart)): ?>
    <div class="alert alert-info">Giỏ hàng đang trống.</div>
    <a href="index.php?c=product&a=index" class="btn btn-primary">← Tiếp tục mua sắm</a>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle bg-white">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Tên sản phẩm</th>
                    <th class="text-end">Đơn giá</th>
                    <th class="text-center">Số lượng</th>
                    <th class="text-end">Thành tiền</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; foreach ($cart as $item): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td class="text-end"><?= number_format($item['price'], 0, ',', '.') ?> ₫</td>
                        <td class="text-center"><?= (int) $item['quantity'] ?></td>
                        <td class="text-end"><?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?> ₫</td>
                        <td class="text-center">
                            <form action="index.php?c=cart&a=remove" method="post"
                                  onsubmit="return confirm('Xóa sản phẩm này khỏi giỏ hàng?');">
                                <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger">Xóa</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="table-light">
                    <th colspan="4" class="text-end fs-5">Tổng tiền:</th>
                    <th class="text-end fs-5 text-danger"><?= number_format($total, 0, ',', '.') ?> ₫</th>
                    <th></th>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="d-flex justify-content-between">
        <a href="index.php?c=product&a=index" class="btn btn-outline-secondary">← Tiếp tục mua sắm</a>
        <a href="index.php?c=order&a=checkout" class="btn btn-success">Đặt hàng →</a>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../layout/footer.php'; ?>
