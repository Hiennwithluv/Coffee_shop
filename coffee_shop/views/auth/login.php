
<?php
$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);

$success = $_SESSION['register_success'] ?? '';
unset($_SESSION['register_success']);

$authMessage = $_SESSION['auth_message'] ?? '';
$cartMessage = $_SESSION['cart_message'] ?? '';

unset($_SESSION['auth_message'], $_SESSION['cart_message']);

$user = $_SESSION['user'] ?? null;
$isAdmin = $user && ($user['role'] ?? '') === 'admin';
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập — Cà Phê Nguyên Bản</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <script>
        globalThis.tailwind = globalThis.tailwind || {};

        globalThis.tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        'brand-forest': '#013230',
                        'brand-cream': '#F3EBDD',
                        'primary': '#013230',
                        'on-primary': '#FFFFFF',
                        'primary-container': '#BFEBE7',
                        'on-primary-container': '#00201E',
                        'secondary': '#F3EBDD',
                        'on-secondary': '#013230',
                        'surface': '#FCFCFB',
                        'surface-container-low': '#F8F0E2',
                        'surface-container': '#F3EBDD',
                        'on-surface': '#1A1C1C',
                        'on-surface-variant': '#404847',
                        'outline': '#717978',
                        'outline-variant': '#DCE4E3',
                        'success': '#234D4B',
                        'error': '#BA1A1A'
                    },
                    fontFamily: {
                        display: ['Inter', 'sans-serif'],
                        headline: ['Inter', 'sans-serif'],
                        title: ['Inter', 'sans-serif'],
                        body: ['Inter', 'sans-serif'],
                        label: ['Inter', 'sans-serif']
                    }
                }
            }
        };
    </script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .material-symbols-outlined {
            display: inline-block;
            width: 1em;
            height: 1em;
            line-height: 1 !important;
            box-sizing: content-box;
            overflow: hidden;
            white-space: nowrap;
            direction: ltr;
            vertical-align: middle;
        }
    </style>
</head>

<body class="bg-surface text-on-surface font-body antialiased">

<div class="min-h-screen flex flex-col">

    <!-- Header -->
    <header class="sticky top-0 z-30 bg-surface border-b border-outline-variant">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-2 sm:gap-4">

            <a href="<?= BASE_URL ?>" class="flex items-center gap-2.5 sm:gap-3 min-w-0">

                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded bg-primary text-on-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-xl">coffee</span>
                </div>

                <div class="flex flex-col">
                    <span class="font-semibold text-base text-primary tracking-tight">
                        CÀ PHÊ NGUYÊN BẢN
                    </span>

                    <span class="text-xs text-on-surface-variant hidden sm:inline">
                        Rang mộc thủ công
                    </span>
                </div>

            </a>

            <!-- Search -->
            <form onsubmit="event.preventDefault();" class="hidden md:flex flex-1 max-w-md mx-4">
                <div class="relative w-full flex items-center">

                    <span class="material-symbols-outlined absolute left-3 text-on-surface-variant pointer-events-none">
                        search
                    </span>

                    <input
                        type="search"
                        placeholder="Tìm cà phê hạt, phin, cold brew..."
                        class="w-full rounded bg-surface-container-low border border-outline-variant pl-10 pr-4 py-2 text-sm"
                    >

                </div>
            </form>

            <!-- Navigation -->
            <nav class="hidden lg:flex items-center gap-6">

                <a href="<?= BASE_URL ?>" class="text-sm text-on-surface-variant hover:text-primary">
                    Trang chủ
                </a>

                <a href="<?= BASE_URL ?>?action=products" class="text-sm text-on-surface-variant hover:text-primary">
                    Sản phẩm
                </a>

                <a href="<?= BASE_URL ?>#danh-muc" class="text-sm text-on-surface-variant hover:text-primary">
                    Danh mục
                </a>

                <?php if ($isAdmin): ?>
                    <a href="<?= BASE_URL ?>?action=categories" class="text-sm text-on-surface-variant hover:text-primary">
                        Quản trị
                    </a>
                <?php endif; ?>

            </nav>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">

                <a href="<?= BASE_URL ?>?action=cart"
                   class="inline-flex items-center gap-2 px-3 py-2 rounded bg-surface-container text-primary hover:bg-gray-200">

                    <span class="material-symbols-outlined text-xl">
                        shopping_bag
                    </span>

                </a>

                <?php if ($user): ?>

                    <span class="hidden sm:inline text-sm font-semibold text-primary">
                        Xin chào, <?= htmlspecialchars($user['name']) ?>
                    </span>

                    <a href="<?= BASE_URL ?>?action=logout"
                       class="hidden sm:inline-flex items-center justify-center px-4 py-2 rounded bg-primary text-white text-sm">
                        Đăng xuất
                    </a>

                <?php else: ?>

                    <a href="<?= BASE_URL ?>?action=login"
                       class="hidden sm:inline-flex items-center justify-center px-4 py-2 rounded border border-outline-variant text-primary text-sm">
                        Đăng nhập
                    </a>

                    <a href="<?= BASE_URL ?>?action=register"
                       class="hidden sm:inline-flex items-center justify-center px-4 py-2 rounded bg-primary text-white text-sm">
                        Đăng ký
                    </a>

                <?php endif; ?>

                <button
                    type="button"
                    onclick="document.getElementById('mobile-menu').classList.toggle('hidden')"
                    class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded border border-outline-variant"
                    aria-label="Mở menu">

                    <span class="material-symbols-outlined text-xl">menu</span>

                </button>

            </div>

        </div>

        <!-- Mobile menu -->
        <div id="mobile-menu" class="hidden lg:hidden border-t border-outline-variant bg-surface px-4 py-4 flex flex-col gap-3">

            <a href="<?= BASE_URL ?>" class="py-2 text-sm text-on-surface-variant">
                Trang chủ
            </a>

            <a href="<?= BASE_URL ?>?action=products" class="py-2 text-sm text-on-surface-variant">
                Sản phẩm
            </a>

            <a href="<?= BASE_URL ?>#danh-muc" class="py-2 text-sm text-on-surface-variant">
                Danh mục
            </a>

            <a href="<?= BASE_URL ?>?action=cart" class="py-2 text-sm text-on-surface-variant">
                Giỏ hàng
            </a>

            <?php if ($isAdmin): ?>
                <a href="<?= BASE_URL ?>?action=categories" class="py-2 text-sm text-on-surface-variant">
                    Quản trị
                </a>
            <?php endif; ?>

            <div class="pt-2 border-t border-outline-variant">

                <?php if ($user): ?>

                    <p class="text-sm font-semibold text-primary mb-3">
                        Xin chào, <?= htmlspecialchars($user['name']) ?>
                    </p>

                    <a href="<?= BASE_URL ?>?action=logout"
                       class="block text-center px-4 py-2.5 rounded bg-primary text-white">
                        Đăng xuất
                    </a>

                <?php else: ?>

                    <div class="grid grid-cols-2 gap-3">

                        <a href="<?= BASE_URL ?>?action=login"
                           class="inline-flex items-center justify-center px-4 py-2.5 rounded border border-outline-variant text-sm">
                            Đăng nhập
                        </a>

                        <a href="<?= BASE_URL ?>?action=register"
                           class="inline-flex items-center justify-center px-4 py-2.5 rounded bg-primary text-white text-sm">
                            Đăng ký
                        </a>

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </header>

    <!-- Main Login -->
    <main class="flex-1 bg-surface-container-low py-12 px-4 sm:px-6 lg:px-8 flex items-center justify-center">

        <div class="w-full max-w-md rounded-lg bg-surface border border-outline-variant p-6 sm:p-8 flex flex-col gap-6">

            <div class="flex flex-col gap-2 text-center">

                <h1 class="text-2xl sm:text-3xl font-semibold text-primary">
                    Chào mừng trở lại
                </h1>

                <p class="text-sm text-on-surface-variant">
                    Đăng nhập để tiếp tục mua sắm và quản lý đơn hàng của bạn
                </p>

            </div>

            <!-- Thông báo đăng ký thành công -->
            <?php if ($success): ?>

                <div class="bg-green-50 border border-green-200 text-green-800 rounded p-3 text-sm">
                    <?= htmlspecialchars($success) ?>
                </div>

            <?php endif; ?>

            <!-- Thông báo lỗi đăng nhập -->
            <?php if ($error): ?>

                <div class="bg-red-50 border border-red-200 text-red-700 rounded p-3 text-sm">
                    <?= htmlspecialchars($error) ?>
                </div>

            <?php endif; ?>

            <!-- Thông báo quyền truy cập -->
            <?php if ($authMessage): ?>

                <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 rounded p-3 text-sm">
                    <?= htmlspecialchars($authMessage) ?>
                </div>

            <?php endif; ?>

            <!-- Thông báo giỏ hàng -->
            <?php if ($cartMessage): ?>

                <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 rounded p-3 text-sm">
                    <?= htmlspecialchars($cartMessage) ?>
                </div>

            <?php endif; ?>

            <!-- Login Form -->
            <form action="<?= BASE_URL ?>?action=login-store" method="POST" class="flex flex-col gap-4">

                <!-- Email -->
                <label class="flex flex-col gap-1.5">

                    <span class="text-xs font-medium text-on-surface">
                        Email
                    </span>

                    <div class="relative flex items-center">

                        <span class="material-symbols-outlined absolute left-3 text-on-surface-variant pointer-events-none">
                            mail
                        </span>

                        <input
                            type="email"
                            name="email"
                            required
                            inputmode="email"
                            placeholder="ban@caphenguyenban.vn"
                            class="w-full rounded border border-outline bg-surface pl-10 pr-3.5 py-2.5 text-sm text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary"
                        >

                    </div>

                </label>

                <!-- Password -->
                <label class="flex flex-col gap-1.5">

                    <span class="text-xs font-medium text-on-surface">
                        Mật khẩu
                    </span>

                    <div class="relative flex items-center">

                        <span class="material-symbols-outlined absolute left-3 text-on-surface-variant pointer-events-none">
                            lock
                        </span>

                        <input
                            id="login-pass"
                            type="password"
                            name="password"
                            required
                            placeholder="Nhập mật khẩu của bạn"
                            class="w-full rounded border border-outline bg-surface pl-10 pr-10 py-2.5 text-sm text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary"
                        >

                        <button
                            type="button"
                            onclick="toggleLoginPass(this)"
                            aria-label="Hiện mật khẩu"
                            class="absolute right-3 text-on-surface-variant hover:text-primary">

                            <span class="material-symbols-outlined text-xl">
                                visibility
                            </span>

                        </button>

                    </div>

                </label>

                <!-- Remember and Forgot -->
                <div class="flex items-center justify-between gap-2 pt-1">

                    <label class="inline-flex items-center gap-2 cursor-pointer">

                        <input
                            type="checkbox"
                            class="rounded border-outline text-primary focus:ring-primary"
                        >

                        <span class="text-sm text-on-surface">
                            Ghi nhớ đăng nhập
                        </span>

                    </label>

                    <a
                        href="#quen-mat-khau"
                        onclick="event.preventDefault(); showForgotNotice();"
                        class="text-xs font-medium text-primary hover:underline">

                        Quên mật khẩu?

                    </a>

                </div>

                <p id="login-feedback" class="hidden text-xs text-success"></p>

                <!-- Submit -->
                <button
                    type="submit"
                    class="w-full mt-2 inline-flex items-center justify-center gap-2 px-5 py-3 rounded bg-primary text-white font-semibold text-sm hover:opacity-90 transition">

                    Đăng nhập

                </button>

            </form>

            <!-- Register -->
            <div class="pt-4 border-t border-outline-variant text-center">

                <p class="text-sm text-on-surface-variant">

                    Chưa có tài khoản?

                    <a href="<?= BASE_URL ?>?action=register"
                       class="font-semibold text-primary hover:underline ml-1">

                        Đăng ký ngay

                    </a>

                </p>

            </div>

        </div>

    </main>

    <!-- Footer -->
    <footer class="bg-primary text-white border-t border-outline-variant">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

            <div class="flex flex-col gap-3">

                <div class="flex items-center gap-2">

                    <span class="material-symbols-outlined text-xl">
                        coffee
                    </span>

                    <span class="font-semibold text-base">
                        CÀ PHÊ NGUYÊN BẢN
                    </span>

                </div>

                <p class="text-xs text-secondary">
                    Xưởng rang cà phê đặc sản Việt Nam. Cam kết 100% hạt nguyên chất, không hương liệu, giao nhanh toàn quốc.
                </p>

            </div>

            <div class="flex flex-col gap-2">

                <h3 class="font-semibold text-base">
                    Cửa hàng
                </h3>

                <a href="<?= BASE_URL ?>" class="text-xs text-secondary hover:underline">
                    Trang chủ
                </a>

                <a href="<?= BASE_URL ?>?action=products" class="text-xs text-secondary hover:underline">
                    Sản phẩm nổi bật
                </a>

                <a href="<?= BASE_URL ?>?action=cart" class="text-xs text-secondary hover:underline">
                    Giỏ hàng của bạn
                </a>

            </div>

            <div class="flex flex-col gap-2">

                <h3 class="font-semibold text-base">
                    Tài khoản
                </h3>

                <?php if ($user): ?>

                    <p class="text-xs text-secondary">
                        Xin chào, <?= htmlspecialchars($user['name']) ?>
                    </p>

                    <a href="<?= BASE_URL ?>?action=logout" class="text-xs text-secondary hover:underline">
                        Đăng xuất
                    </a>

                <?php else: ?>

                    <a href="<?= BASE_URL ?>?action=login" class="text-xs text-secondary hover:underline">
                        Đăng nhập
                    </a>

                    <a href="<?= BASE_URL ?>?action=register" class="text-xs text-secondary hover:underline">
                        Đăng ký thành viên
                    </a>

                <?php endif; ?>

                <?php if ($isAdmin): ?>
                    <a href="<?= BASE_URL ?>?action=categories" class="text-xs text-secondary hover:underline">
                        Khu vực quản trị
                    </a>
                <?php endif; ?>

            </div>

            <div class="flex flex-col gap-2">

                <h3 class="font-semibold text-base">
                    Liên hệ
                </h3>

                <p class="text-xs text-secondary">
                    128 Xuân Thủy, Cầu Giấy, Hà Nội
                </p>

                <p class="text-xs text-secondary">
                    Hotline: 1900 6868
                </p>

                <p class="text-xs text-secondary">
                    xinchao@caphenguyenban.vn
                </p>

            </div>

        </div>

        <div class="border-t border-outline">

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2">

                <span class="text-xs text-secondary">
                    © 2026 Cà Phê Nguyên Bản. Bảo lưu mọi quyền.
                </span>

                <span class="text-xs text-secondary">
                    Thiết kế tối giản cho người yêu cà phê Việt
                </span>

            </div>

        </div>

    </footer>

</div>

<script>
    // Hiện / ẩn mật khẩu
    function toggleLoginPass(btn) {

        const input = document.getElementById('login-pass');

        const isPass = input.type === 'password';

        input.type = isPass ? 'text' : 'password';

        btn.querySelector('span').textContent =
            isPass ? 'visibility_off' : 'visibility';
    }

    // Thông báo quên mật khẩu
    function showForgotNotice() {

        const fb = document.getElementById('login-feedback');

        fb.textContent = 'Chức năng quên mật khẩu hiện chưa được triển khai.';

        fb.classList.remove('hidden');
    }
</script>

</body>
</html>
