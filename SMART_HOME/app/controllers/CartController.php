<?php
class CartController extends Controller
{
    public function index(): void
    {
        $cart = CartService::build();
        if ($cart['adjusted']) flash('error', 'Một số sản phẩm trong giỏ đã được điều chỉnh số lượng theo tồn kho hiện tại.');
        if (!empty($cart['removed'])) flash('error', 'Đã bỏ khỏi giỏ hàng vì sản phẩm ngừng kinh doanh hoặc hết hàng: ' . implode(', ', $cart['removed']));

        $shippingMethod = in_array($_SESSION['shipping_method'] ?? '', ['standard', 'express'], true)
            ? $_SESSION['shipping_method'] : 'standard';
        $couponCode = (string)($_SESSION['coupon_code'] ?? '');
        $pricing = PricingService::calculate($cart['lines'], $couponCode, $shippingMethod);
        if ($couponCode !== '' && !empty($pricing['errors'])) {
            unset($_SESSION['coupon_code']);
            $couponCode = '';
            $pricing = PricingService::calculate($cart['lines'], null, $shippingMethod);
        }

        $this->view('cart/index', [
            'pageTitle' => 'Giỏ hàng', 'cart' => $cart, 'pricing' => $pricing,
            'shippingMethod' => $shippingMethod, 'couponCode' => $couponCode,
        ]);
    }

    public function add(): void
    {
        verify_csrf($_POST['csrf_token'] ?? '');
        $productId = (int)($_POST['product_id'] ?? 0);
        $qty = max(1, (int)($_POST['quantity'] ?? 1));
        $product = Product::find($productId);
        if (!$product || $product['status'] !== 'active') { $this->respond(false, 'Sản phẩm không tồn tại hoặc đã ngừng kinh doanh.'); return; }
        $stock = (int)$product['stock'];
        $currentQty = (int)(Cart::items()[$productId] ?? 0);
        if ($stock <= 0) { $this->respond(false, 'Sản phẩm đã hết hàng.'); return; }
        if ($currentQty + $qty > $stock) {
            Cart::setQuantity($productId, $stock);
            $this->respond(true, 'Số lượng đã được điều chỉnh theo tồn kho tối đa (' . $stock . ').');
            return;
        }
        Cart::add($productId, $qty);
        $this->respond(true, 'Đã thêm sản phẩm vào giỏ hàng.');
    }

    public function update(): void
    {
        verify_csrf($_POST['csrf_token'] ?? '');
        $id = (int)($_POST['product_id'] ?? 0);
        $qty = (int)($_POST['quantity'] ?? 0);
        $product = Product::find($id);
        if ($product && $product['status'] === 'active' && $qty > 0 && (int)$product['stock'] > 0) {
            Cart::setQuantity($id, min($qty, (int)$product['stock']));
        } else {
            Cart::remove($id);
        }
        flash('success', 'Đã cập nhật giỏ hàng.');
        $this->redirect('cart/index');
    }

    public function remove(): void
    {
        verify_csrf($_POST['csrf_token'] ?? '');
        Cart::remove((int)($_POST['product_id'] ?? 0));
        flash('success', 'Đã xóa sản phẩm khỏi giỏ hàng.');
        $this->redirect('cart/index');
    }

    public function clear(): void
    {
        verify_csrf($_POST['csrf_token'] ?? '');
        Cart::clear();
        unset($_SESSION['coupon_code']);
        flash('success', 'Đã xóa toàn bộ giỏ hàng.');
        $this->redirect('cart/index');
    }

    public function applyCoupon(): void
    {
        verify_csrf($_POST['csrf_token'] ?? '');
        $code = trim((string)($_POST['coupon_code'] ?? ''));
        $shippingMethod = in_array($_POST['shipping_method'] ?? '', ['standard', 'express'], true)
            ? $_POST['shipping_method'] : 'standard';
        $cart = CartService::build();
        $pricing = PricingService::calculate($cart['lines'], $code, $shippingMethod);
        $_SESSION['shipping_method'] = $shippingMethod;
        if ($code === '' || !empty($pricing['errors'])) {
            unset($_SESSION['coupon_code']);
        } else {
            $_SESSION['coupon_code'] = strtoupper($code);
        }
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => empty($pricing['errors']), 'errors' => $pricing['errors'],
            'subtotal_fmt' => format_vnd($pricing['subtotal']),
            'discount_fmt' => format_vnd($pricing['discount']),
            'shipping_fee' => $pricing['shipping_fee'],
            'shipping_fee_fmt' => format_vnd($pricing['shipping_fee']),
            'total_fmt' => format_vnd($pricing['total']),
            'coupon_code' => $pricing['coupon']['code'] ?? '',
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    private function respond(bool $success, string $message): void
    {
        if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => $success, 'message' => $message, 'cart_count' => Cart::totalQuantity()], JSON_UNESCAPED_UNICODE);
            exit;
        }
        flash($success ? 'success' : 'error', $message);
        $this->redirect('product/detail/' . (int)($_POST['product_id'] ?? 0));
    }
}
