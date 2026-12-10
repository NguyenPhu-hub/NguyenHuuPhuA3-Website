<?php
require_once __DIR__ . '/../models/Product.php';

class ProductController
{
    // Trang chủ: danh sách sản phẩm
    public function index(): void
    {
        $products  = Product::all();
        $cartCount = array_sum(array_column($_SESSION['cart'] ?? [], 'quantity'));
        $pageTitle = 'Danh sách sản phẩm';
        require __DIR__ . '/../views/products/index.php';
    }
}
