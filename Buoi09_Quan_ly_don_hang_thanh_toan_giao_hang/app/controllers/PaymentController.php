<?php
// app/controllers/PaymentController.php
// Trang GIA LAP cong thanh toan online (thay the VNPay/Momo...), de thuc hanh xu ly idempotent.
class PaymentController extends Controller
{
    public function __construct()
    {
        Auth::requireLogin();
    }

    public function simulate($orderId): void
    {
        $order = Order::find((int) $orderId);
        if (!$order || (int) $order['user_id'] !== Auth::id()) {
            $this->abort404();
            return;
        }

        if ($order['payment_status'] !== 'UNPAID') {
            flash('error', 'Đơn hàng này không ở trạng thái chờ thanh toán.');
            $this->redirect('order/detail/' . $orderId);
            return;
        }

        // Ma giao dich sinh MOT LAN khi mo trang, giu nguyen trong ca hai nut.
        $this->view('payment/simulate', [
            'pageTitle'      => 'Giả lập cổng thanh toán',
            'order'          => $order,
            'transactionRef' => 'SIM-' . $order['code'] . '-' . bin2hex(random_bytes(3)),
        ]);
    }

    public function callback(): void
    {
        verify_csrf($_POST['csrf_token'] ?? '');

        $orderId = (int) ($_POST['order_id'] ?? 0);
        $ref     = (string) ($_POST['transaction_ref'] ?? '');
        $result  = ($_POST['result'] ?? '') === 'success' ? 'success' : 'failed';

        $order = Order::find($orderId);
        if (!$order || (int) $order['user_id'] !== Auth::id()) {
            $this->abort404();
            return;
        }

        PaymentService::handleCallback($orderId, $ref, $result, (float) $order['total']);

        flash(
            $result === 'success' ? 'success' : 'error',
            $result === 'success' ? 'Thanh toán thành công.' : 'Thanh toán thất bại. Bạn có thể thử lại.'
        );
        $this->redirect('order/detail/' . $orderId);
    }
}
