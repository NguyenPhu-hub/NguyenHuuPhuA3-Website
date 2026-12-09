<?php
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Category.php';

class ProductController
{
    private Product $productModel;
    private Category $categoryModel;

    public function __construct()
    {
        $this->productModel  = new Product();
        $this->categoryModel = new Category();
    }

    // Yêu cầu 3 + 4: hiển thị danh sách, lọc theo danh mục
    public function index(): void
    {
        $categories = $this->categoryModel->all();

        $selectedCategory = isset($_GET['category_id']) ? (int) $_GET['category_id'] : 0;
        $products = $this->productModel->getAll($selectedCategory ?: null);

        $flash = $this->pullFlash();
        $this->render('products/index', compact('categories', 'products', 'selectedCategory', 'flash'));
    }

    // Yêu cầu 2: hiển thị form thêm mới (dropdown danh mục lấy từ bảng categories)
    public function create(): void
    {
        $categories = $this->categoryModel->all();
        $errors = $_SESSION['errors'] ?? [];
        $old    = $_SESSION['old'] ?? [];
        unset($_SESSION['errors'], $_SESSION['old']);

        $this->render('products/create', compact('categories', 'errors', 'old'));
    }

    // Yêu cầu 2: nhận dữ liệu form và lưu vào CSDL bằng PDO
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?action=create');
        }

        $name       = trim($_POST['name'] ?? '');
        $price      = $_POST['price'] ?? '';
        $quantity   = $_POST['quantity'] ?? '';
        $categoryId = (int) ($_POST['category_id'] ?? 0);

        $errors = [];
        if ($name === '') {
            $errors[] = 'Tên sản phẩm không được để trống.';
        }
        if (!is_numeric($price) || (float) $price < 0) {
            $errors[] = 'Giá phải là số không âm.';
        }
        if (filter_var($quantity, FILTER_VALIDATE_INT) === false || (int) $quantity < 0) {
            $errors[] = 'Số lượng phải là số nguyên không âm.';
        }
        if ($categoryId <= 0 || !$this->categoryModel->exists($categoryId)) {
            $errors[] = 'Vui lòng chọn danh mục hợp lệ.';
        }

        if ($errors) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old']    = $_POST;
            $this->redirect('index.php?action=create');
        }

        $this->productModel->create($name, (float) $price, (int) $quantity, $categoryId);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Đã thêm sản phẩm thành công.'];
        $this->redirect('index.php');
    }

    // Yêu cầu 5: xóa sản phẩm (chỉ nhận POST để tránh xóa nhầm qua đường link)
    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php');
        }

        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0 && $this->productModel->delete($id)) {
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Đã xóa sản phẩm.'];
        } else {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Không tìm thấy sản phẩm để xóa.'];
        }

        // Giữ nguyên bộ lọc danh mục sau khi xóa
        $back = (int) ($_POST['category_id'] ?? 0);
        $this->redirect('index.php' . ($back > 0 ? '?category_id=' . $back : ''));
    }

    private function render(string $view, array $data = []): void
    {
        extract($data);
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/' . $view . '.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    private function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    private function pullFlash(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }
}
