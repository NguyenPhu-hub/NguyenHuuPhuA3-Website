<?php
session_start();

// Front controller: index.php?c=<controller>&a=<action>
$c = strtolower($_GET['c'] ?? 'product');
$a = strtolower($_GET['a'] ?? 'index');

$routes = [
    'product' => ['class' => 'ProductController', 'actions' => ['index']],
    'cart'    => ['class' => 'CartController',    'actions' => ['index', 'add', 'remove']],
    'order'   => ['class' => 'OrderController',   'actions' => ['checkout', 'place', 'success']],
];

if (!isset($routes[$c]) || !in_array($a, $routes[$c]['actions'], true)) {
    http_response_code(404);
    exit('404 - Không tìm thấy trang.');
}

$class = $routes[$c]['class'];
require_once __DIR__ . "/controllers/$class.php";

try {
    (new $class())->$a();
} catch (PDOException $e) {
    http_response_code(500);
    exit('Lỗi cơ sở dữ liệu: ' . htmlspecialchars($e->getMessage()));
}
