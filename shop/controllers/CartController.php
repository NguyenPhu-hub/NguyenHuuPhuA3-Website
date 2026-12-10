<?php
require_once __DIR__ . '/../models/Product.php';

class CartController
{
    private function items(): array
    {
        return $_SESSION['cart'] ?? [];
    }

    // 2. Thêm vào giỏ: lưu id, tên, giá, số lượng vào session; trùng thì cộng dồn
    public function add(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('product', 'index');
        }

        $id  = (int) ($_POST['id'] ?? 0);
        $qty = max(1, (int) ($_POST['quantity'] ?? 1));

        $product = Product::find($id);
        if (!$product) {
            $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Sản phẩm không tồn tại.'];
            $this->redirect('product', 'index');
        }

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity'] += $qty;
        } else {
            $_SESSION['cart'][$id] = [
                'id'       => (int) $product['id'],
                'name'     => $product['name'],
                'price'    => (float) $product['price'],
                'quantity' => $qty,
            ];
        }

        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Đã thêm "' . $product['name'] . '" vào giỏ hàng.'];
        $this->redirect('product', 'index');
    }

    // 3. Hiển thị giỏ hàng + tổng tiền
    public function index(): void
    {
        $cart  = $this->items();
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        $pageTitle = 'Giỏ hàng';
        require __DIR__ . '/../views/cart/index.php';
    }

    // 4. Xóa một sản phẩm khỏi giỏ
    public function remove(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int) ($_POST['id'] ?? 0);
            unset($_SESSION['cart'][$id]);
            $_SESSION['flash'] = ['type' => 'info', 'msg' => 'Đã xóa sản phẩm khỏi giỏ hàng.'];
        }
        $this->redirect('cart', 'index');
    }

    private function redirect(string $c, string $a): void
    {
        header("Location: index.php?c=$c&a=$a");
        exit;
    }
}
