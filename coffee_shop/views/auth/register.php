
<?php

$error = $_SESSION['register_error'] ?? '';
$success = $_SESSION['register_success'] ?? '';
$old = $_SESSION['register_old'] ?? [];

unset($_SESSION['register_error']);
unset($_SESSION['register_success']);
unset($_SESSION['register_old']);

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Đăng ký tài khoản — Cà Phê Nguyên Bản</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <script>
        globalThis.tailwind = globalThis.tailwind || {};

        globalThis.tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary': '#013230',
                        'on-primary': '#FFFFFF',
                        'secondary': '#F3EBDD',
                        'surface': '#FCFCFB',
                        'surface-container-low': '#F8F0E2',
                        'surface-container': '#F3EBDD',
                        'on-surface': '#1A1C1C',
                        'on-surface-variant': '#404847',
                        'outline': '#717978',
                        'outline-variant': '#DCE4E3',
                        'error': '#BA1A1A',
                        'success': '#234D4B'
                    },
                    fontFamily: {
                        'display': ['Inter', 'sans-serif'],
                        'headline': ['Inter', 'sans-serif'],
                        'title': ['Inter', 'sans-serif'],
                        'body': ['Inter', 'sans-serif'],
                        'label': ['Inter', 'sans-serif']
                    }
                }
            }
        };
    </script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    <style>
        .material-symbols-outlined {
            display: inline-block;
            line-height: 1 !important;
            vertical-align: middle;
        }
    </style>
</head>

<body class="bg-surface text-on-surface font-body antialiased">

    <div class="min-h-screen flex flex-col">

        <!-- HEADER -->
        <header class="sticky top-0 z-30 bg-surface border-b border-outline-variant">

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">

                <a href="<?= BASE_URL ?>" class="flex items-center gap-3">

                    <div class="w-10 h-10 rounded bg-primary text-white flex items-center justify-center">
                        <span class="material-symbols-outlined text-2xl">coffee</span>
                    </div>

                    <div>
                        <div class="font-semibold text-primary tracking-tight">
                            CÀ PHÊ NGUYÊN BẢN
                        </div>

                        <div class="text-xs text-on-surface-variant">
                            Rang mộc thủ công
                        </div>
                    </div>

                </a>

                <nav class="hidden sm:flex items-center gap-6">

                    <a href="<?= BASE_URL ?>" class="text-sm text-on-surface-variant hover:text-primary">
                        Trang chủ
                    </a>

                    <a href="<?= BASE_URL ?>#san-pham-noi-bat" class="text-sm text-on-surface-variant hover:text-primary">
                        Sản phẩm
                    </a>

                    <a href="<?= BASE_URL ?>#danh-muc" class="text-sm text-on-surface-variant hover:text-primary">
                        Danh mục
                    </a>

                </nav>

                <a href="<?= BASE_URL ?>?action=register"
                    class="px-4 py-2 rounded bg-primary text-white text-sm font-semibold">
                    Đăng ký
                </a>

            </div>

        </header>

        <!-- FORM ĐĂNG KÝ -->
        <main class="flex-1 bg-surface-container-low py-12 px-4 flex items-center justify-center">

            <div class="w-full max-w-md rounded-lg bg-surface border border-outline-variant p-6 sm:p-8 flex flex-col gap-6">

                <div class="text-center">

                    <h1 class="text-2xl font-semibold text-primary">
                        Tạo tài khoản mới
                    </h1>

                    <p class="text-sm text-on-surface-variant mt-2">
                        Đăng ký thành viên để theo dõi đơn hàng và nhận ưu đãi mẻ rang mới
                    </p>

                </div>

                <?php if ($error): ?>

                    <div class="p-3 rounded bg-red-50 border border-red-200 text-error text-sm">
                        <?= htmlspecialchars($error) ?>
                    </div>

                <?php endif; ?>

                <?php if ($success): ?>

                    <div class="p-3 rounded bg-green-50 border border-green-200 text-success text-sm">
                        <?= htmlspecialchars($success) ?>
                    </div>

                <?php endif; ?>

                <form action="<?= BASE_URL ?>?action=register-store" method="POST" class="flex flex-col gap-4">

                    <!-- HỌ TÊN -->
                    <label class="flex flex-col gap-1.5">

                        <span class="text-sm font-semibold">Họ và tên</span>

                        <input
                            type="text"
                            name="name"
                            required
                            value="<?= htmlspecialchars($old['name'] ?? '') ?>"
                            placeholder="Nguyễn Minh Anh"
                            class="w-full rounded border border-outline bg-surface px-3.5 py-2.5 text-sm focus:border-primary focus:ring-1 focus:ring-primary"
                        >

                    </label>

                    <!-- EMAIL -->
                    <label class="flex flex-col gap-1.5">

                        <span class="text-sm font-semibold">Email</span>

                        <div class="relative">

                            <span class="material-symbols-outlined absolute left-3 top-3 text-on-surface-variant">
                                mail
                            </span>

                            <input
                                type="email"
                                name="email"
                                required
                                value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                                placeholder="minhanh@example.vn"
                                class="w-full rounded border border-outline bg-surface pl-10 pr-3.5 py-2.5 text-sm focus:border-primary focus:ring-1 focus:ring-primary"
                            >

                        </div>

                    </label>

                    <!-- SỐ ĐIỆN THOẠI -->
                    <label class="flex flex-col gap-1.5">

                        <span class="text-sm font-semibold">Số điện thoại</span>

                        <div class="relative">

                            <span class="material-symbols-outlined absolute left-3 top-3 text-on-surface-variant">
                                call
                            </span>

                            <input
                                type="tel"
                                name="phone"
                                required
                                value="<?= htmlspecialchars($old['phone'] ?? '') ?>"
                                placeholder="0912 345 678"
                                class="w-full rounded border border-outline bg-surface pl-10 pr-3.5 py-2.5 text-sm focus:border-primary focus:ring-1 focus:ring-primary"
                            >

                        </div>

                    </label>

                    <!-- MẬT KHẨU -->
                    <label class="flex flex-col gap-1.5">

                        <span class="text-sm font-semibold">Mật khẩu</span>

                        <div class="relative">

                            <span class="material-symbols-outlined absolute left-3 top-3 text-on-surface-variant">
                                lock
                            </span>

                            <input
                                id="reg-pass"
                                type="password"
                                name="password"
                                required
                                minlength="6"
                                placeholder="Tối thiểu 6 ký tự"
                                class="w-full rounded border border-outline bg-surface pl-10 pr-12 py-2.5 text-sm focus:border-primary focus:ring-1 focus:ring-primary"
                            >

                            <button
                                type="button"
                                onclick="togglePass('reg-pass', this)"
                                class="absolute right-3 top-2.5 text-on-surface-variant">

                                <span class="material-symbols-outlined">
                                    visibility
                                </span>

                            </button>

                        </div>

                    </label>

                    <!-- XÁC NHẬN MẬT KHẨU -->
                    <label class="flex flex-col gap-1.5">

                        <span class="text-sm font-semibold">Xác nhận mật khẩu</span>

                        <div class="relative">

                            <span class="material-symbols-outlined absolute left-3 top-3 text-on-surface-variant">
                                lock_reset
                            </span>

                            <input
                                id="reg-confirm"
                                type="password"
                                name="confirm_password"
                                required
                                minlength="6"
                                placeholder="Nhập lại mật khẩu"
                                class="w-full rounded border border-outline bg-surface pl-10 pr-12 py-2.5 text-sm focus:border-primary focus:ring-1 focus:ring-primary"
                            >

                            <button
                                type="button"
                                onclick="togglePass('reg-confirm', this)"
                                class="absolute right-3 top-2.5 text-on-surface-variant">

                                <span class="material-symbols-outlined">
                                    visibility
                                </span>

                            </button>

                        </div>

                    </label>

                    <!-- NÚT ĐĂNG KÝ -->
                    <button
                        type="submit"
                        class="w-full mt-2 px-5 py-3 rounded bg-primary text-white font-semibold hover:opacity-90">

                        Đăng ký tài khoản

                    </button>

                </form>

                <div class="pt-4 border-t border-outline-variant text-center">

                    <p class="text-sm text-on-surface-variant">

                        Đã có tài khoản?

                        <a href="<?= BASE_URL ?>?action=login"
                            class="font-semibold text-primary hover:underline ml-1">
                            Đăng nhập ngay
                        </a>

                    </p>

                </div>

            </div>

        </main>

        <!-- FOOTER -->
        <footer class="bg-primary text-white">

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

                <div>
                    <h3 class="font-semibold mb-3">CÀ PHÊ NGUYÊN BẢN</h3>
                    <p class="text-sm text-secondary">
                        Xưởng rang cà phê đặc sản Việt Nam. Cam kết 100% hạt nguyên chất, không hương liệu.
                    </p>
                </div>

                <div>
                    <h3 class="font-semibold mb-3">Cửa hàng</h3>
                    <a href="<?= BASE_URL ?>" class="block text-sm text-secondary mb-2">Trang chủ</a>
                    <a href="<?= BASE_URL ?>#san-pham-noi-bat" class="block text-sm text-secondary">Sản phẩm</a>
                </div>

                <div>
                    <h3 class="font-semibold mb-3">Tài khoản</h3>
                    <a href="<?= BASE_URL ?>?action=register" class="block text-sm text-secondary mb-2">Đăng ký</a>
                    <a href="<?= BASE_URL ?>?action=login" class="block text-sm text-secondary">Đăng nhập</a>
                </div>

                <div>
                    <h3 class="font-semibold mb-3">Liên hệ</h3>
                    <p class="text-sm text-secondary">128 Xuân Thủy, Cầu Giấy, Hà Nội</p>
                    <p class="text-sm text-secondary">Hotline: 1900 6868</p>
                </div>

            </div>

            <div class="border-t border-white/20 py-4 text-center text-xs text-secondary">
                © 2026 Cà Phê Nguyên Bản. Bảo lưu mọi quyền.
            </div>

        </footer>

    </div>

    <script>
        function togglePass(id, btn) {

            const input = document.getElementById(id);

            const isPassword = input.type === 'password';

            input.type = isPassword ? 'text' : 'password';

            btn.querySelector('span').textContent =
                isPassword ? 'visibility_off' : 'visibility';

        }
    </script>

</body>
</html>
