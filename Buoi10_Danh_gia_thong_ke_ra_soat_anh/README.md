# Website Thương mại điện tử — Đồ án thực hành PHP MVC + MySQL

Phần mã nguồn của **Buổi 8, 9, 10** (đặt hàng & tồn kho, quản lý đơn hàng & thanh toán, đánh giá & thống kê & rà soát ảnh), kèm các bài tập mở rộng của Buổi 8 và Buổi 9.

> Gói này **chỉ chứa các tệp mới/được thay thế của Buổi 8–10**. Các tệp nền tảng của Buổi 1–7 (`Database`, `App`, `Controller`, `Model`, `Auth`, `Cart`, `CartService`, `PricingService`, `ProductImage`, `Category`, `User`, router, `config`...) cần có sẵn trong dự án của bạn. Chép các thư mục `app/` và `database/` của gói này đè lên dự án, các tệp trùng tên sẽ được thay thế đúng như tài liệu hướng dẫn yêu cầu.

## 1. Yêu cầu hệ thống

- PHP **8.0 trở lên**, bật các extension: `pdo_mysql`, `gd`, `fileinfo`, `mbstring`.
- MySQL 5.7+ hoặc MariaDB 10.3+ (hỗ trợ transaction InnoDB).
- Trình duyệt hiện đại (Chrome, Edge, Firefox bản gần đây).

## 2. Cấu hình PHP cần kiểm tra (`php.ini`)

Cần đủ lớn để tải lên nhiều ảnh cùng lúc (tối đa 8 ảnh/sản phẩm, 2 MB/ảnh):

```
upload_max_filesize = 20M
post_max_size = 20M
max_file_uploads = 20
```

Sau khi sửa `php.ini`, khởi động lại máy chủ web (Apache/Nginx + PHP-FPM, hoặc `php -S`).

## 3. Cài đặt

1. Clone/tải mã nguồn về máy.
2. Tạo cơ sở dữ liệu mới (ví dụ `shop_db`), import `database/schema.sql` của dự án (Buổi 1–7), sau đó import tiếp `database/schema_buoi8_10.sql` trong gói này (gồm `orders`, `order_items`, `inventory_logs`, `payments`, `order_status_logs`, `reviews` và các cột mới của `orders`). Nên nối nội dung tệp này vào cuối `schema.sql` để chỉ còn một tệp duy nhất.
3. Sao chép `config/config.example.php` (nếu có) thành `config/config.php`, điền đúng `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, `BASE_URL`.
4. Cấp quyền ghi cho `public/uploads/` (và `products/`, `products/thumbs/`) cùng thư mục `storage/logs/` (nơi ghi log email mô phỏng):
   ```
   chmod -R 775 public/uploads storage
   ```
5. Nếu có bộ ảnh mẫu, chép vào `public/uploads/products/` và `public/uploads/products/thumbs/`. Không có ảnh mẫu thì sản phẩm vẫn chạy với ảnh mặc định.
6. Trỏ document root của máy chủ web vào thư mục `public/`.

## 4. Tài khoản thử nghiệm

> Điền đúng tài khoản mẫu nhóm đã khai báo trong `database/schema.sql` (Buổi 1–2). Không commit mật khẩu thật.

| Vai trò | Email | Mật khẩu |
| --- | --- | --- |
| admin | *(điền)* | *(điền)* |
| staff | *(điền)* | *(điền)* |
| customer | *(điền)* | *(điền)* |

## 5. Cấu trúc thư mục chính

```
public/              -> document root (index.php, assets, uploads)
app/core/            -> khung MVC (Database, App, Controller, Model, Auth, helpers)
app/controllers/, app/controllers/admin/
app/models/
app/services/        -> nghiệp vụ tách riêng (CartService, PricingService, OrderService,
                        OrderStatusMachine, PaymentService, ReportService,
                        NotificationService, ImageService)
app/views/
database/schema.sql
storage/logs/mail.log -> "email" mô phỏng (tự tạo khi có đơn hàng)
```

## 6. Các bài tập mở rộng đã làm

| Buổi | Bài tập | Nơi thực hiện |
| --- | --- | --- |
| 8 | Nhật ký biến động tồn kho (`inventory_logs`) | `InventoryLog`, `OrderService`, `AdminInventoryController::logs()`, `admin/inventory/logs` |
| 8 | Snapshot ảnh đại diện vào `order_items.image_snapshot` | `OrderService::placeOrder()`, `Order::findWithItems()` |
| 8 | Email xác nhận đặt hàng (ghi log) | `NotificationService::orderPlaced()`, `CheckoutController::placeOrder()` |
| 9 | Email/log mỗi khi đơn đổi trạng thái | `NotificationService::orderStatusChanged()`, `OrderService::changeStatus()` |
| 9 | Thống kê nhanh số đơn theo trạng thái (GROUP BY) | `Order::countByStatus()`, `admin/order/index` |
| 9 | Mua lại đơn cũ bằng một cú bấm | `OrderController::reorder()`, nút trong `order/detail` |

**Lưu ý khi tích hợp:**
- Tuyến `admin/inventory/logs` và `order/reorder/{id}` tự khớp theo quy ước `controller/method` của router đã có; không cần khai báo thêm nếu router của nhóm là kiểu tự động.
- `OrderController::reorder()` gọi `Cart::add($productId, $quantity)`. Nếu lớp `Cart` của nhóm có chữ ký khác, chỉ cần sửa một dòng đó.
- Thêm liên kết "Nhật ký tồn kho" ở trang Tồn kho đã có sẵn trong `admin/inventory/index.php`.

## 7. Ghi chú bảo mật khi triển khai thật

Tắt `display_errors` khi chạy thật. Đặt khối sau ở đầu tệp vào của dự án (`public/index.php` hoặc `config/config.php`), TRƯỚC mọi đoạn code khác:

```php
define('APP_ENV', 'local'); // đổi thành 'production' khi triển khai thật
if (APP_ENV === 'local') {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    error_reporting(E_ALL);
}
```

Kiểm tra thêm `.htaccess` trong `public/uploads/` (không cho thực thi PHP) và thêm `storage/logs/*.log` vào `.gitignore`.
