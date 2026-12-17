
<?php

$action = $_GET['action'] ?? '/';

// Các chức năng chỉ dành cho admin
$adminActions = [
    'products-create',
    'products-store',
    'products-delete',
    'products-edit',
    'products-update',

    'categories',
    'categories-show',
    'categories-create',
    'categories-store',
    'categories-delete',
    'categories-edit',
    'categories-update'
];

// Kiểm tra đăng nhập và quyền admin
if (in_array($action, $adminActions, true)) {

    if (empty($_SESSION['user']['id'])) {
        $_SESSION['auth_message'] = 'Bạn cần đăng nhập để truy cập chức năng này.';
        header('Location: ' . BASE_URL . '?action=login');
        exit;
    }

    if (($_SESSION['user']['role'] ?? '') !== 'admin') {
        $_SESSION['auth_message'] = 'Bạn không có quyền truy cập trang quản trị.';
        header('Location: ' . BASE_URL);
        exit;
    }
}

match ($action) {
    '/' => (new HomeController)->index(),

    // Tài khoản
    'register' => (new AuthController)->register(),
    'register-store' => (new AuthController)->registerStore(),
    'login' => (new AuthController)->login(),
    'login-store' => (new AuthController)->loginStore(),
    'logout' => (new AuthController)->logout(),

    // Sản phẩm
    'products' => (new ProductController)->index(),
    'products-show' => (new ProductController)->show(),
    'products-create' => (new ProductController)->create(),
    'products-store' => (new ProductController)->store(),
    'products-delete' => (new ProductController)->delete(),
    'products-edit' => (new ProductController)->edit(),
    'products-update' => (new ProductController)->update(),
    'comments-store' => (new ProductController)->commentStore(),

    // Danh mục
    'categories' => (new CategoryController)->index(),
    'categories-show' => (new CategoryController)->show(),
    'categories-create' => (new CategoryController)->create(),
    'categories-store' => (new CategoryController)->store(),
    'categories-delete' => (new CategoryController)->delete(),
    'categories-edit' => (new CategoryController)->edit(),
    'categories-update' => (new CategoryController)->update(),

    // Giỏ hàng
    'cart' => (new CartController)->index(),
    'cart-add' => (new CartController)->add(),
    'cart-update' => (new CartController)->update(),
    'cart-remove' => (new CartController)->remove(),

    default => print("Action không hợp lệ: " . htmlspecialchars($action)),
};
