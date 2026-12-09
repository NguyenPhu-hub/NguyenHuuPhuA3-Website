<?php /** @var array $categories, $products, $flash; @var int $selectedCategory */ ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Danh sách sản phẩm</h3>
    <a href="index.php?action=create" class="btn btn-primary">+ Thêm sản phẩm</a>
</div>

<?php if ($flash): ?>
    <div class="alert alert-<?= htmlspecialchars($flash['type']) ?> alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
    </div>
<?php endif; ?>

<!-- Yêu cầu 4: lọc theo danh mục -->
<form method="get" action="index.php" class="card card-body shadow-sm mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-sm-8 col-md-6">
            <label for="filter_category" class="form-label mb-1">Lọc theo danh mục</label>
            <select class="form-select" id="filter_category" name="category_id">
                <option value="0">-- Tất cả danh mục --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>" <?= $selectedCategory === (int) $cat['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-auto d-flex gap-2">
            <button type="submit" class="btn btn-success">Lọc</button>
            <a href="index.php" class="btn btn-outline-secondary">Bỏ lọc</a>
        </div>
    </div>
</form>

<!-- Yêu cầu 3: bảng sản phẩm kèm tên danh mục (JOIN) -->
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Tên sản phẩm</th>
                    <th scope="col" class="text-end">Giá</th>
                    <th scope="col" class="text-end">Số lượng</th>
                    <th scope="col">Danh mục</th>
                    <th scope="col" class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$products): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Không có sản phẩm nào.</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($products as $p): ?>
                    <tr>
                        <td><?= (int) $p['id'] ?></td>
                        <td><?= htmlspecialchars($p['name']) ?></td>
                        <td class="text-end"><?= number_format((float) $p['price'], 0, ',', '.') ?> đ</td>
                        <td class="text-end"><?= (int) $p['quantity'] ?></td>
                        <td><span class="badge text-bg-info"><?= htmlspecialchars($p['category_name']) ?></span></td>
                        <td class="text-center">
                            <!-- Yêu cầu 5: xóa sản phẩm -->
                            <form action="index.php?action=delete" method="post" class="d-inline"
                                  onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">
                                <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                <input type="hidden" name="category_id" value="<?= (int) $selectedCategory ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Xóa</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
