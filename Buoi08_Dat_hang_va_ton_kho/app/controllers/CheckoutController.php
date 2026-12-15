<?php
// app/controllers/CheckoutController.php
class CheckoutController extends Controller
{
    public function __construct()
    {
        Auth::requireLogin();
    }

    public function index(): void
    {
        $cart = CartService::build();
        if (empty($cart['lines'])) {
            flash('error', 'Giỏ hàng đang trống, không thể thanh toán.');
            $this->redirect('cart/index');
            return;
        }

        $shippingMethod = in_array($_SESSION['shipping_method'] ?? '', ['standard', 'express'], true)
            ? $_SESSION['shipping_method']
            : 'standard';
        $couponCode = (string) ($_SESSION['coupon_code'] ?? '');

        $pricing = PricingService::calculate($cart['lines'], $couponCode, $shippingMethod);

        $this->view('checkout/index', [
            'pageTitle'      => 'Thanh toán',
            'cart'           => $cart,
            'pricing'        => $pricing,
            'shippingMethod' => $shippingMethod,
            'user'           => Auth::user(),
        ]);
    }

    public function placeOrder(): void
    {
        verify_csrf($_POST['csrf_token'] ?? '');

        $receiverName   = trim((string) ($_POST['receiver_name'] ?? ''));
        $phone          = trim((string) ($_POST['phone'] ?? ''));
        $address        = trim((string) ($_POST['address'] ?? ''));
        $shippingMethod = in_array($_POST['shipping_method'] ?? '', ['standard', 'express'], true)
            ? $_POST['shipping_method']
            : 'standard';

        if ($receiverName === '' || $phone === '' || $address === '') {
            flash('error', 'Vui lòng điền đầy đủ thông tin người nhận.');
            $this->redirect('checkout/index');
            return;
        }

        $cart = CartService::build();
        if (empty($cart['lines'])) {
            flash('error', 'Giỏ hàng đang trống, không thể đặt hàng.');
            $this->redirect('cart/index');
            return;
        }

        $couponCode = (string) ($_SESSION['coupon_code'] ?? '');

        try {
            $orderId = OrderService::placeOrder(
                Auth::id(),
                $cart['lines'],
                $couponCode,
                $shippingMethod,
                ['receiver_name' => $receiverName, 'phone' => $phone, 'address' => $address]
            );
        } catch (Throwable $e) {
            flash('error', 'Không thể đặt hàng: ' . e($e->getMessage()));
            $this->redirect('checkout/index');
            return;
        }

        // Bai tap mo rong Buoi 8: "email" xac nhan (ghi log) SAU KHI transaction da commit.
        try {
            NotificationService::orderPlaced($orderId);
        } catch (Throwable $e) {
            // Khong lam hong don hang da dat thanh cong.
        }

        Cart::clear();
        unset($_SESSION['coupon_code'], $_SESSION['shipping_method']);

        $this->redirect('checkout/success/' . $orderId);
    }

    public function success($id): void
    {
        $order = Order::findWithItems((int) $id);

        // URL lo so id don hang: phai kiem tra quyen so huu.
        if (!$order || (int) $order['user_id'] !== Auth::id()) {
            $this->abort404();
            return;
        }

        $this->view('checkout/success', [
            'pageTitle' => 'Đặt hàng thành công',
            'order'     => $order,
        ]);
    }
}
