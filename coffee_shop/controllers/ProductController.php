
<?php

class ProductController
{
    public $modelProduct;
    public $modelCategory;
    public $modelComment;

    public function __construct()
    {
        $this->modelProduct = new Product();
        $this->modelCategory = new Category();
        $this->modelComment = new Comment();
    }

    // Kiểm tra quyền admin
    private function checkAdmin()
    {
        if (empty($_SESSION['user']['id'])) {
            $_SESSION['auth_message'] = 'Bạn cần đăng nhập để truy cập chức năng này.';
            header('Location: ' . BASE_URL . '?action=login');
            exit;
        }

        if (($_SESSION['user']['role'] ?? '') !== 'admin') {
            $_SESSION['auth_message'] = 'Bạn không có quyền truy cập chức năng này.';
            header('Location: ' . BASE_URL);
            exit;
        }
    }

    // Hiển thị danh sách sản phẩm
    public function index()
    {
        $this->checkAdmin();

        $title = "Danh sách sản phẩm";
        $view = "products/index";

        $products = $this->modelProduct->getAll();

        require_once PATH_VIEW . 'products/index.php';
    }

    // Hiển thị chi tiết sản phẩm - công khai
    public function show()
    {
        $title = "Thông tin chi tiết sản phẩm";

        $id = $_GET['id'] ?? null;
        $product = $this->modelProduct->find($id);

        if (!$product) {
            die("Sản phẩm không tồn tại");
        }

        $allProducts = $this->modelProduct->getAll();

        // Lấy bình luận của sản phẩm
        $comments = $this->modelComment->getByProduct($id);

        $relatedProducts = [];

        foreach ($allProducts as $item) {
            if ($item['id'] != $id) {
                $relatedProducts[] = $item;
            }

            if (count($relatedProducts) >= 3) {
                break;
            }
        }

        $cartCount = 0;

        if (!empty($_SESSION['user']['id'])) {
            $modelCart = new Cart();
            $cartCount = $modelCart->getTotalQuantity($_SESSION['user']['id']);
        }

        require_once PATH_VIEW . 'products/show.php';
    }

    // Hiển thị form thêm sản phẩm
    public function create()
    {
        $this->checkAdmin();

        $title = "Thêm sản phẩm mới";
        $view = "products/create";

        $categories = $this->modelCategory->getAll();

        require_once PATH_VIEW_MAIN;
    }

    // Xử lý thêm sản phẩm
    public function store()
    {
        $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '?action=products-create');
            exit;
        }

        $data = [
            'category_id' => $_POST['category_id'] ?? '',
            'name' => trim($_POST['name'] ?? ''),
            'price' => $_POST['price'] ?? '',
            'description' => trim($_POST['description'] ?? ''),
            'image' => null
        ];

        if (
            $data['category_id'] === '' ||
            $data['name'] === '' ||
            $data['price'] === ''
        ) {
            die("Vui lòng nhập đầy đủ thông tin sản phẩm");
        }

        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $data['image'] = upload_file('products', $_FILES['image']);
        }

        $result = $this->modelProduct->insert($data);

        if ($result) {
            header('Location: ' . BASE_URL . '?action=products');
            exit;
        }

        die('Đã có lỗi xảy ra khi thêm sản phẩm');
    }

    // Hiển thị form sửa sản phẩm
    public function edit()
    {
        $this->checkAdmin();

        $title = "Cập nhật thông tin sản phẩm";
        $view = "products/edit";

        $categories = $this->modelCategory->getAll();

        $id = $_GET['id'] ?? null;
        $product = $this->modelProduct->find($id);

        if (!$product) {
            die("Sản phẩm không tồn tại");
        }

        require_once PATH_VIEW_MAIN;
    }

    // Xử lý cập nhật sản phẩm
    public function update()
    {
        $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '?action=products');
            exit;
        }

        $id = $_GET['id'] ?? null;
        $product = $this->modelProduct->find($id);

        if (!$product) {
            die("Sản phẩm không tồn tại");
        }

        $data = [
            'category_id' => $_POST['category_id'] ?? '',
            'name' => trim($_POST['name'] ?? ''),
            'price' => $_POST['price'] ?? '',
            'description' => trim($_POST['description'] ?? ''),
            'image' => $product['image']
        ];

        if (
            $data['category_id'] === '' ||
            $data['name'] === '' ||
            $data['price'] === ''
        ) {
            die("Vui lòng nhập đầy đủ thông tin sản phẩm");
        }

        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

            if (!empty($product['image'])) {
                $pathImage = PATH_ASSETS_UPLOADS . $product['image'];

                if (file_exists($pathImage)) {
                    unlink($pathImage);
                }
            }

            $data['image'] = upload_file('products', $_FILES['image']);
        }

        $result = $this->modelProduct->update($id, $data);

        if ($result) {
            header('Location: ' . BASE_URL . '?action=products');
            exit;
        }

        die('Đã có lỗi xảy ra khi cập nhật sản phẩm');
    }

    // Xóa sản phẩm
    public function delete()
    {
        $this->checkAdmin();

        $id = $_GET['id'] ?? null;
        $product = $this->modelProduct->find($id);

        if (!$product) {
            die("Sản phẩm không tồn tại");
        }

        if (!empty($product['image'])) {
            $pathImage = PATH_ASSETS_UPLOADS . $product['image'];

            if (file_exists($pathImage)) {
                unlink($pathImage);
            }
        }

        $result = $this->modelProduct->destroy($id);

        if ($result) {
            header('Location: ' . BASE_URL . '?action=products');
            exit;
        }

        die('Đã có lỗi xảy ra khi xóa sản phẩm');
    }

    
public function commentStore()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ' . BASE_URL . '?action=products');
        exit;
    }

    // Kiểm tra đăng nhập
    if (empty($_SESSION['user']['id'])) {
        $_SESSION['auth_message'] = 'Bạn cần đăng nhập để bình luận.';
        header('Location: ' . BASE_URL . '?action=login');
        exit;
    }

    $productId = (int) ($_POST['product_id'] ?? 0);
    $content = trim($_POST['content'] ?? '');

    // Kiểm tra sản phẩm
    $product = $this->modelProduct->find($productId);

    if (!$product) {
        die('Sản phẩm không tồn tại.');
    }

    // Kiểm tra nội dung
    if ($content === '') {
        $_SESSION['comment_message'] = 'Vui lòng nhập nội dung bình luận.';
        header('Location: ' . BASE_URL . '?action=products-show&id=' . $productId);
        exit;
    }

    if (mb_strlen($content) > 2000) {
        $_SESSION['comment_message'] = 'Bình luận không được vượt quá 2000 ký tự.';
        header('Location: ' . BASE_URL . '?action=products-show&id=' . $productId);
        exit;
    }

    $data = [
        'product_id' => $productId,
        'user_id' => (int) $_SESSION['user']['id'],
        'content' => $content
    ];

    $result = $this->modelComment->insert($data);

    if ($result) {
        $_SESSION['comment_message'] = 'Bình luận của bạn đã được gửi thành công.';
    } else {
        $_SESSION['comment_message'] = 'Không thể gửi bình luận. Vui lòng thử lại.';
    }

    header('Location: ' . BASE_URL . '?action=products-show&id=' . $productId);
    exit;
}

}
