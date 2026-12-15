<?php
// app/models/Order.php  (Buoi 8 + Buoi 9 + bai tap mo rong)
class Order extends Model
{
    protected static string $table = 'orders';

    /** Lay 1 don hang kem day du cac dong chi tiet va anh dai dien cua tung san pham */
    public static function findWithItems(int $id): ?array
    {
        $order = static::find($id);
        if (!$order) {
            return null;
        }

        $items = OrderItem::forOrder($id);

        // Anh hien thi: uu tien anh SNAPSHOT luc mua (bai tap mo rong Buoi 8);
        // don cu khong co snapshot thi dung anh dai dien HIEN TAI.
        $products = Product::findManyWithImage(array_column($items, 'product_id'));
        foreach ($items as &$item) {
            $item['image'] = !empty($item['image_snapshot'])
                ? $item['image_snapshot']
                : ($products[$item['product_id']]['image'] ?? null);
        }
        unset($item);

        $order['items'] = $items;
        return $order;
    }
}
