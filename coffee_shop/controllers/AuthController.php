
<?php

class AuthController
{
    public $modelUser;

    public function __construct()
    {
        $this->modelUser = new User();
    }

    // Trang đăng ký
    public function register()
    {
        if (!empty($_SESSION['user']['id'])) {
            header('Location: ' . BASE_URL);
            exit;
        }

        $title = "Đăng ký tài khoản";
        require_once PATH_VIEW . 'auth/register.php';
    }

    // Xử lý đăng ký
    public function registerStore()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '?action=register');
            exit;
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        $error = '';

        if ($name === '' || $email === '' || $phone === '' || $password === '') {
            $error = 'Vui lòng nhập đầy đủ thông tin.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Email không hợp lệ.';
        } elseif (strlen($password) < 6) {
            $error = 'Mật khẩu phải có ít nhất 6 ký tự.';
        } elseif ($password !== $confirmPassword) {
            $error = 'Mật khẩu xác nhận không khớp.';
        } else {
            try {
                if ($this->modelUser->findByEmail($email)) {
                    $error = 'Email này đã được sử dụng.';
                } else {
                    $data = [
                        'name' => $name,
                        'email' => $email,
                        'phone' => $phone,
                        'password' => password_hash($password, PASSWORD_DEFAULT),
                        'address' => ''
                    ];

                    $this->modelUser->insert($data);

                    $_SESSION['register_success'] =
                        'Đăng ký thành công! Bạn có thể đăng nhập ngay.';

                    header('Location: ' . BASE_URL . '?action=login');
                    exit;
                }
            } catch (PDOException $e) {
                $error = 'Đăng ký thất bại. Vui lòng thử lại.';
            }
        }

        $_SESSION['register_error'] = $error;

        $_SESSION['register_old'] = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone
        ];

        header('Location: ' . BASE_URL . '?action=register');
        exit;
    }

    // Trang đăng nhập
    public function login()
    {
        if (!empty($_SESSION['user']['id'])) {
            header('Location: ' . BASE_URL);
            exit;
        }

        $title = "Đăng nhập";
        require_once PATH_VIEW . 'auth/login.php';
    }

    // Xử lý đăng nhập
    public function loginStore()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '?action=login');
            exit;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            $_SESSION['login_error'] = 'Vui lòng nhập email và mật khẩu.';
            header('Location: ' . BASE_URL . '?action=login');
            exit;
        }

        try {
            $user = $this->modelUser->findByEmail($email);

            if (!$user || !password_verify($password, $user['password'])) {
                $_SESSION['login_error'] = 'Email hoặc mật khẩu không chính xác.';
                header('Location: ' . BASE_URL . '?action=login');
                exit;
            }

            session_regenerate_id(true);

            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'phone' => $user['phone'],
                'role' => $user['role']
            ];

            $_SESSION['login_success'] = 'Đăng nhập thành công!';

            // Điều hướng theo quyền
            if ($user['role'] === 'admin') {
                header('Location: ' . BASE_URL . '?action=categories');
            } else {
                header('Location: ' . BASE_URL);
            }

            exit;

        } catch (PDOException $e) {
            $_SESSION['login_error'] = 'Có lỗi xảy ra. Vui lòng thử lại.';
            header('Location: ' . BASE_URL . '?action=login');
            exit;
        }
    }

    // Đăng xuất
    public function logout()
    {
        unset($_SESSION['user']);

        session_regenerate_id(true);

        $_SESSION['logout_success'] = 'Bạn đã đăng xuất thành công.';

        header('Location: ' . BASE_URL);
        exit;
    }
}
