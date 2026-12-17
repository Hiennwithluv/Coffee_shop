<?php

class CategoryController
{
    public $modelCategory;

    public function __construct()
    {
        $this->modelCategory = new Category();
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

    // Hiển thị danh sách danh mục
    public function index()
    {
        $this->checkAdmin();

        $title = "Quản lý danh mục";
        $categories = $this->modelCategory->getAll();

        // Trang Stitch là HTML độc lập nên không dùng main.php
        require_once PATH_VIEW . 'categories/index.php';
    }

    // Hiển thị form thêm danh mục
    public function create()
    {
        $this->checkAdmin();

        $title = "Thêm danh mục mới";
        $view = "categories/create";

        require_once PATH_VIEW_MAIN;
    }

    // Xử lý thêm danh mục
    public function store()
    {
        $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '?action=categories-create');
            exit;
        }

        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? '')
        ];

        if ($data['name'] === '') {
            die("Vui lòng nhập tên danh mục");
        }

        $result = $this->modelCategory->insert(
            $data['name'],
            $data['description']
        );

        if ($result) {
            header('Location: ' . BASE_URL . '?action=categories');
            exit;
        }

        die('Đã có lỗi xảy ra khi thêm danh mục');
    }

    // Hiển thị form sửa danh mục
    public function edit()
    {
        $this->checkAdmin();

        $title = "Cập nhật thông tin danh mục";
        $view = "categories/edit";

        $id = $_GET['id'] ?? null;
        $category = $this->modelCategory->find($id);

        if (!$category) {
            die("Danh mục không tồn tại");
        }

        require_once PATH_VIEW_MAIN;
    }

    // Xử lý cập nhật danh mục
    public function update()
    {
        $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '?action=categories');
            exit;
        }

        $id = $_GET['id'] ?? null;
        $category = $this->modelCategory->find($id);

        if (!$category) {
            die("Danh mục không tồn tại");
        }

        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? '')
        ];

        if ($data['name'] === '') {
            die("Vui lòng nhập tên danh mục");
        }

        $result = $this->modelCategory->update($id, $data);

        if ($result) {
            header('Location: ' . BASE_URL . '?action=categories');
            exit;
        }

        die('Đã có lỗi xảy ra khi cập nhật danh mục');
    }

    // Xóa danh mục
    public function delete()
    {
        $this->checkAdmin();

        $id = $_GET['id'] ?? null;
        $category = $this->modelCategory->find($id);

        if (!$category) {
            die("Danh mục không tồn tại");
        }

        $result = $this->modelCategory->destroy($id);

        if ($result) {
            header('Location: ' . BASE_URL . '?action=categories');
            exit;
        }

        die('Không thể xóa danh mục đang có sản phẩm');
    }

    // Hiển thị chi tiết danh mục
    public function show()
    {
        $this->checkAdmin();

        $title = "Thông tin chi tiết danh mục";
        $view = "categories/show";

        $id = $_GET['id'] ?? null;
        $category = $this->modelCategory->find($id);

        if (!$category) {
            die("Danh mục không tồn tại");
        }

        require_once PATH_VIEW_MAIN;
    }
}