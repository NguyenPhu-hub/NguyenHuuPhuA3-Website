<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle ?? 'Cửa hàng') ?> - Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">🛒 Cửa hàng đơn giản</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="index.php?c=product&a=index">Sản phẩm</a>
            <a class="nav-link" href="index.php?c=cart&a=index">
                Giỏ hàng
                <span class="badge bg-warning text-dark">
                    <?= array_sum(array_column($_SESSION['cart'] ?? [], 'quantity')) ?>
                </span>
            </a>
        </div>
    </div>
</nav>
<main class="container">
    <?php if (!empty($_SESSION['flash'])): ?>
        <div class="alert alert-<?= htmlspecialchars($_SESSION['flash']['type']) ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['flash']['msg']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>
