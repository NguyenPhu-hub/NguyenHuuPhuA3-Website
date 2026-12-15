<?php
// app/controllers/OrderController.php
class OrderController extends Controller
{
    private const PER_PAGE = 10;

    public function __construct()
    {
        Auth::requireLogin();
    }

    public function history(): void
    {
        $page   = max(1, (int) ($_GET['page'] ?? 1));
        $result = Order::paginateByUser(Auth::id(), $page, self::PER_PAGE);

        $this->view('order/history', [
            'pageTitle' => 'Đơn hàng của tôi',
            'result'    => $result,
        ]);
    }

    public function detail($id): void
    {
        $order = Order::findWithItems((int) $id);

        // Khong phai don cua minh thi coi nhu khong ton tai (404), khong tiet lo don co ton tai.
        if (!$order || (int) $order['user_id'] !== Auth::id()) {
            $this->abort404();
            return;
        }

        $this->view('order/detail', [
            'pageTitle' => 'Chi tiết đơn hàng ' . $order['code'],
            'order'     => $order,
            'payments'  => Payment::forOrder((int) $id),
        ]);
    }

    public function cancel($id): void
    {
        verify_csrf($_POST['csrf_token'] ?? '');

        $order = Order::find((int) $id);
        if (!$order || (int) $order['user_id'] !== Auth::id()) {
            $this->abort404();
            return;
        }

        // Khach CHI duoc huy khi don con PENDING (chat hon may trang thai: CONFIRMED -> CANCELLED la quyen admin).
        if ($order['status'] !== 'PENDING') {
            flash('error', 'Chỉ có thể hủy đơn khi đơn đang ở trạng thái chờ xác nhận.');
            $this->redirect('order/detail/' . $id);
            return;
        }

        try {
            OrderService::changeStatus((int) $id, 'CANCELLED', Auth::id(), 'Khách tự hủy đơn');
            flash('success', 'Đã hủy đơn hàng. Số lượng sản phẩm đã được hoàn lại kho.');
        } catch (Throwable $e) {
            flash('error', 'Không thể hủy đơn: ' . e($e->getMessage()));
        }

        $this->redirect('order/detail/' . $id);
    }

    /**
     * Bai tap mo rong Buoi 9: mua lai toan bo san pham cua mot don cu bang mot cu bam.
     * LUU Y: dung Cart::add($productId, $quantity) cua Buoi 4-6; neu chu ky ham trong du an cua
     * nhom khac, chi can sua dung 1 dong goi Cart::add() ben duoi.
     * Chi them san pham con ban, so luong khong vuot ton kho. Viec kiem tra cuoi cung van nam o
     * OrderService::placeOrder() khi khach thanh toan.
     */
    public function reorder($id): void
    {
        verify_csrf($_POST['csrf_token'] ?? '');

        $order = Order::findWithItems((int) $id);
        if (!$order || (int) $order['user_id'] !== Auth::id()) {
            $this->abort404();
            return;
        }

        $products = Product::findManyWithImage(array_column($order['items'], 'product_id'));
        $added    = 0;
        $skipped  = [];

        foreach ($order['items'] as $item) {
            $product = $products[(int) $item['product_id']] ?? null;

            if (!$product || $product['status'] !== 'active' || (int) $product['stock'] <= 0) {
                $skipped[] = $item['product_name'];
                continue;
            }

            $qty = min((int) $item['quantity'], (int) $product['stock']);
            Cart::add((int) $item['product_id'], $qty);
            $added++;
        }

        if ($added === 0) {
            flash('error', 'Không có sản phẩm nào trong đơn này còn hàng để mua lại.');
            $this->redirect('order/detail/' . $id);
            return;
        }

        $msg = 'Đã thêm ' . $added . ' sản phẩm vào giỏ hàng.';
        if (!empty($skipped)) {
            $msg .= ' Không thêm được (hết hàng/ngừng kinh doanh): ' . implode(', ', array_map('e', $skipped)) . '.';
        }
        flash('success', $msg);
        $this->redirect('cart/index');
    }
}
