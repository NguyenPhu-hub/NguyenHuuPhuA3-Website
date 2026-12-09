<?php
// Front controller: điều hướng theo tham số ?action=...
session_start();

require_once __DIR__ . '/app/controllers/ProductController.php';

$action = $_GET['action'] ?? 'index';
$controller = new ProductController();

// Chỉ cho phép các action được khai báo
$allowed = ['index', 'create', 'store', 'delete'];
if (!in_array($action, $allowed, true)) {
    http_response_code(404);
    echo '404 - Không tìm thấy trang.';
    exit;
}

try {
    $controller->$action();
} catch (PDOException $e) {
    http_response_code(500);
    echo 'Lỗi cơ sở dữ liệu: ' . htmlspecialchars($e->getMessage());
}
