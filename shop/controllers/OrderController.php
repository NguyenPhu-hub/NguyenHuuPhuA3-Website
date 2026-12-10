<?php
require_once __DIR__ . '/../models/Order.php';

class OrderController
{
    // Hiển thị form đặt hàng
    public function checkout(): void
    {
        $cart = $_SESSION['cart'] ?? [];
        if (!$cart) {
            $_SESSION['flash'] = ['type' => 'warning', 'msg' => 'Giỏ hàng đang trống.'];
            header('Location: index.php?c=cart&a=index');
            exit;
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        $errors    = $_SESSION['errors'] ?? [];
        $old       = $_SESSION['old'] ?? [];
        unset($_SESSION['errors'], $_SESSION['old']);
        $pageTitle = 'Đặt hàng';
        require __DIR__ . '/../views/order/checkout.php';
    }

    // 5. Đặt hàng: lưu đơn vào CSDL bằng PDO, xóa giỏ, thông báo thành công
    public function place(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?c=order&a=checkout');
            exit;
        }

        $cart = $_SESSION['cart'] ?? [];
        if (!$cart) {
            header('Location: index.php?c=cart&a=index');
            exit;
        }

        $name = trim($_POST['customer_name'] ?? '');
        if ($name === '') {
            $_SESSION['errors'] = ['customer_name' => 'Vui lòng nhập tên khách hàng.'];
            $_SESSION['old']    = ['customer_name' => $name];
            header('Location: index.php?c=order&a=checkout');
            exit;
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $orderId = Order::create($name, $total);

        unset($_SESSION['cart']);
        header('Location: index.php?c=order&a=success&id=' . $orderId);
        exit;
    }

    // Thông báo đặt hàng thành công
    public function success(): void
    {
        $order = Order::find((int) ($_GET['id'] ?? 0));
        if (!$order) {
            header('Location: index.php');
            exit;
        }
        $pageTitle = 'Đặt hàng thành công';
        require __DIR__ . '/../views/order/success.php';
    }
}
