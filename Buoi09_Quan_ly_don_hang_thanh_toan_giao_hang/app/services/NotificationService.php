<?php
// app/services/NotificationService.php
// Bai tap mo rong (Buoi 8 va Buoi 9): MO PHONG gui email bang cach ghi log ra tep.
// Khi can gui email that, chi can thay phan thuc thi cua send() (vd dung PHPMailer),
// cac noi goi khong phai doi.
class NotificationService
{
    private static function logPath(): string
    {
        $dir = __DIR__ . '/../../storage/logs';
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        return $dir . '/mail.log';
    }

    /** Ghi 1 "email" gia lap vao storage/logs/mail.log. Loi ghi log KHONG duoc lam hong luong dat hang. */
    public static function send(string $to, string $subject, string $body): void
    {
        $line = '[' . date('Y-m-d H:i:s') . '] TO: ' . $to
              . ' | SUBJECT: ' . $subject
              . ' | BODY: ' . str_replace(["\r", "\n"], ' ', $body) . PHP_EOL;
        @file_put_contents(self::logPath(), $line, FILE_APPEND | LOCK_EX);
    }

    /** Email xac nhan dat hang thanh cong (goi SAU KHI transaction da commit) */
    public static function orderPlaced(int $orderId): void
    {
        $info = self::orderAndEmail($orderId);
        if (!$info) {
            return;
        }
        self::send(
            $info['email'],
            'Xac nhan don hang ' . $info['code'],
            'Cam on ' . $info['full_name'] . ' da dat hang. Ma don: ' . $info['code']
            . '. Tong tien: ' . number_format((float) $info['total'], 0, ',', '.') . ' d.'
        );
    }

    /** Email thong bao doi trang thai don hang (goi SAU KHI transaction da commit) */
    public static function orderStatusChanged(int $orderId, string $oldStatus, string $newStatus): void
    {
        $info = self::orderAndEmail($orderId);
        if (!$info) {
            return;
        }
        self::send(
            $info['email'],
            'Don hang ' . $info['code'] . ' da doi trang thai',
            'Don hang ' . $info['code'] . ' chuyen tu ' . $oldStatus . ' sang ' . $newStatus . '.'
        );
    }

    private static function orderAndEmail(int $orderId): ?array
    {
        $stmt = Database::getInstance()->prepare(
            'SELECT o.code, o.total, u.email, u.full_name
             FROM orders o JOIN users u ON u.id = o.user_id
             WHERE o.id = :id'
        );
        $stmt->execute(['id' => $orderId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
