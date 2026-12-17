<?php

class CartController
{
    public $modelCart;

    public function __construct()
    {
        $this->modelCart = new Cart();
    }

    // Kiểm tra đăng nhập
    private function checkLogin()
    {
        if (empty($_SESSION['user']['id'])) {
            $_SESSION['cart_message'] = 'Bạn cần đăng nhập để sử dụng giỏ hàng.';
            header('Location: ' . BASE_URL . '?action=login');
            exit;
        }

        return (int) $_SESSION['user']['id'];
    }

    // Hiển thị giỏ hàng
    public function index()
    {
        $userId = $this->checkLogin();

        $title = 'Giỏ hàng';
        $cartItems = $this->modelCart->getItems($userId);
        $cartCount = $this->modelCart->getTotalQuantity($userId);

        $totalAmount = 0;

        foreach ($cartItems as $item) {
            $totalAmount += $item['price'] * $item['quantity'];
        }

        $message = $_SESSION['cart_message'] ?? '';
        unset($_SESSION['cart_message']);

        require_once PATH_VIEW . 'cart/index.php';
    }

    // Thêm sản phẩm vào giỏ hàng
    public function add()
    {
        $userId = $this->checkLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL);
            exit;
        }

        $productId = (int) ($_POST['product_id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 1);

        if ($productId <= 0 || $quantity < 1 || $quantity > 99) {
            $_SESSION['cart_message'] = 'Thông tin sản phẩm không hợp lệ.';
            header('Location: ' . BASE_URL);
            exit;
        }

        if ($this->modelCart->addItem($userId, $productId, $quantity)) {
            $_SESSION['cart_message'] = 'Đã thêm sản phẩm vào giỏ hàng.';
        } else {
            $_SESSION['cart_message'] = 'Không tìm thấy sản phẩm.';
        }

        header('Location: ' . BASE_URL . '?action=cart');
        exit;
    }

    // Cập nhật số lượng
    public function update()
    {
        $userId = $this->checkLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $detailId = (int) ($_POST['cart_detail_id'] ?? 0);
            $quantity = (int) ($_POST['quantity'] ?? 1);

            if ($detailId > 0 && $quantity >= 1 && $quantity <= 99) {
                $this->modelCart->updateQuantity($userId, $detailId, $quantity);
                $_SESSION['cart_message'] = 'Đã cập nhật số lượng sản phẩm.';
            } else {
                $_SESSION['cart_message'] = 'Số lượng sản phẩm không hợp lệ.';
            }
        }

        header('Location: ' . BASE_URL . '?action=cart');
        exit;
    }

    // Xóa sản phẩm
    public function remove()
    {
        $userId = $this->checkLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $detailId = (int) ($_POST['cart_detail_id'] ?? 0);

            if ($detailId > 0) {
                $this->modelCart->removeItem($userId, $detailId);
                $_SESSION['cart_message'] = 'Đã xóa sản phẩm khỏi giỏ hàng.';
            }
        }

        header('Location: ' . BASE_URL . '?action=cart');
        exit;
    }
}
