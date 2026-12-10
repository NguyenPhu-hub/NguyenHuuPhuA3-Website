<?php require __DIR__ . '/../layout/header.php'; ?>

<h2 class="mb-4">Danh sách sản phẩm</h2>

<div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
    <?php foreach ($products as $p): ?>
        <div class="col">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?= htmlspecialchars($p['name']) ?></h5>
                    <p class="card-text text-danger fw-bold fs-5">
                        <?= number_format($p['price'], 0, ',', '.') ?> ₫
                    </p>
                    <p class="text-muted small mb-3">Còn lại: <?= (int) $p['quantity'] ?></p>

                    <form action="index.php?c=cart&a=add" method="post" class="mt-auto">
                        <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                        <div class="input-group">
                            <input type="number" name="quantity" value="1" min="1"
                                   class="form-control" style="max-width:80px">
                            <button type="submit" class="btn btn-primary">Thêm vào giỏ</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
