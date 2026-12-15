<?php
// app/services/PaymentService.php
// Xu ly thong bao (callback) tu cong thanh toan. YEU CAU BAT BUOC: idempotent - cung mot
// transaction_ref du duoc goi lai bao nhieu lan cung chi duoc XU LY DUNG MOT LAN.
class PaymentService
{
    public static function handleCallback(int $orderId, string $transactionRef, string $status, float $amount): void
    {
        $db = Database::getInstance();

        try {
            $db->prepare(
                'INSERT INTO payments (order_id, method, amount, transaction_ref, status, paid_at)
                 VALUES (:order_id, \'online\', :amount, :ref, :status, CURRENT_TIMESTAMP)'
            )->execute([
                'order_id' => $orderId,
                'amount'   => $amount,
                'ref'      => $transactionRef,
                'status'   => $status,
            ]);
        } catch (PDOException $e) {
            // SQLSTATE 23000 = vi pham UNIQUE tren transaction_ref: thong bao NAY DA DUOC XU LY truoc do.
            // De CHINH rang buoc UNIQUE cua CSDL dam bao duy nhat, KHONG tu SELECT "da co chua" roi INSERT
            // (cach do co "khoang ho" giong tinh huong tranh mua o Buoi 8).
            if ($e->getCode() === '23000') {
                return;
            }
            throw $e;
        }

        if ($status === 'success') {
            $db->prepare("UPDATE orders SET payment_status = 'PAID' WHERE id = :id AND payment_status = 'UNPAID'")
               ->execute(['id' => $orderId]);
        }
    }
}
