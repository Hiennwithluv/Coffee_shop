
<?php
$user = $_SESSION['user'] ?? null;
$cartItems = $cartItems ?? [];
$cartCount = $cartCount ?? 0;
$totalAmount = $totalAmount ?? 0;
$message = $message ?? '';
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ hàng — Cà Phê Nguyên Bản</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-forest': '#013230',
                        'brand-cream': '#F3EBDD',
                        'primary': '#013230',
                        'on-primary': '#FFFFFF',
                        'surface': '#FCFCFB',
                        'on-surface': '#1A1C1C',
                        'surface-container-low': '#F8F0E2',
                        'surface-container': '#F3EBDD',
                        'outline': '#717978',
                        'outline-variant': '#DCE4E3',
                        'success': '#234D4B',
                        'error': '#BA1A1A',
                    },
                    fontFamily: {
                        'display': ['Inter', 'sans-serif'],
                        'body': ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    <style>
        .material-symbols-outlined {
            display: inline-block;
            width: 1em;
            height: 1em;
            line-height: 1 !important;
            overflow: hidden;
            white-space: nowrap;
            vertical-align: middle;
        }
    </style>
</head>

<body class="bg-[#FCFCFB] text-[#1A1C1C] font-body antialiased">

    <div class="min-h-screen flex flex-col">

        <!-- HEADER -->
        <header class="sticky top-0 z-30 bg-white border-b border-[#DCE4E3]">

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">

                <a href="<?= BASE_URL ?>" class="flex items-center gap-3">

                    <div class="w-10 h-10 rounded bg-[#013230] text-white flex items-center justify-center">
                        <span class="material-symbols-outlined text-2xl">coffee</span>
                    </div>

                    <div class="flex flex-col">
                        <span class="font-semibold text-[#013230] tracking-tight">
                            CÀ PHÊ NGUYÊN BẢN
                        </span>

                        <span class="text-xs text-gray-500 hidden sm:block">
                            Rang mộc thủ công
                        </span>
                    </div>

                </a>

                <form class="hidden md:flex flex-1 max-w-md mx-4" action="<?= BASE_URL ?>" method="GET">

                    <div class="relative w-full flex items-center">

                        <span class="material-symbols-outlined absolute left-3 text-gray-500">
                            search
                        </span>

                        <input
                            type="search"
                            name="keyword"
                            placeholder="Tìm cà phê hạt, phin, cold brew..."
                            class="w-full rounded border border-[#DCE4E3] pl-10 pr-4 py-2 text-sm focus:border-[#013230] focus:ring-[#013230]"
                        >

                    </div>

                </form>

                <nav class="hidden lg:flex items-center gap-6">

                    <a href="<?= BASE_URL ?>" class="text-sm text-gray-600 hover:text-[#013230]">
                        Trang chủ
                    </a>

                    <a href="<?= BASE_URL ?>#san-pham-noi-bat" class="text-sm text-gray-600 hover:text-[#013230]">
                        Sản phẩm
                    </a>

                    <a href="<?= BASE_URL ?>#danh-muc" class="text-sm text-gray-600 hover:text-[#013230]">
                        Danh mục
                    </a>

                    <?php if (isset($user['role']) && $user['role'] === 'admin'): ?>
                        <a href="<?= BASE_URL ?>?action=products" class="text-sm text-gray-600 hover:text-[#013230]">
                            Quản trị
                        </a>
                    <?php endif; ?>

                </nav>

                <div class="flex items-center gap-3 shrink-0">

                    <a href="<?= BASE_URL ?>?action=cart"
                        class="inline-flex items-center gap-2 px-3 py-2 rounded bg-[#013230] text-white">

                        <span class="material-symbols-outlined">
                            shopping_bag
                        </span>

                        <span class="text-sm font-medium">
                            <?= (int)$cartCount ?>
                        </span>

                    </a>

                    <?php if ($user): ?>

                        <span class="hidden sm:inline text-sm font-medium text-[#013230]">
                            <?= htmlspecialchars($user['name']) ?>
                        </span>

                        <a href="<?= BASE_URL ?>?action=logout"
                            class="hidden sm:inline-flex px-4 py-2 rounded border border-[#DCE4E3] text-sm hover:bg-gray-50">
                            Đăng xuất
                        </a>

                    <?php else: ?>

                        <a href="<?= BASE_URL ?>?action=login"
                            class="hidden sm:inline-flex px-4 py-2 rounded border border-[#DCE4E3] text-sm">
                            Đăng nhập
                        </a>

                        <a href="<?= BASE_URL ?>?action=register"
                            class="hidden sm:inline-flex px-4 py-2 rounded bg-[#013230] text-white text-sm">
                            Đăng ký
                        </a>

                    <?php endif; ?>

                    <button
                        type="button"
                        onclick="document.getElementById('mobile-menu').classList.toggle('hidden')"
                        class="lg:hidden w-10 h-10 rounded border border-[#DCE4E3]">

                        <span class="material-symbols-outlined">menu</span>

                    </button>

                </div>

            </div>

            <!-- MOBILE MENU -->
            <div id="mobile-menu" class="hidden lg:hidden border-t border-[#DCE4E3] bg-white px-4 py-4 flex flex-col gap-3">

                <a href="<?= BASE_URL ?>" class="py-2 text-sm">Trang chủ</a>

                <a href="<?= BASE_URL ?>?action=cart" class="py-2 text-sm text-[#013230]">
                    Giỏ hàng (<?= (int)$cartCount ?>)
                </a>

                <?php if ($user): ?>

                    <a href="<?= BASE_URL ?>?action=logout" class="py-2 text-sm">
                        Đăng xuất
                    </a>

                <?php else: ?>

                    <a href="<?= BASE_URL ?>?action=login" class="py-2 text-sm">
                        Đăng nhập
                    </a>

                    <a href="<?= BASE_URL ?>?action=register" class="py-2 text-sm">
                        Đăng ký
                    </a>

                <?php endif; ?>

            </div>

        </header>


        <!-- MAIN -->
        <main class="flex-1 bg-[#F8F0E2] py-10 lg:py-12">

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- TITLE -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">

                    <div>

                        <h1 class="text-3xl font-semibold text-[#013230]">
                            Giỏ hàng của bạn
                        </h1>

                        <p class="text-sm text-gray-600 mt-2">
                            Kiểm tra sản phẩm và số lượng trước khi thanh toán
                        </p>

                    </div>

                    <a href="<?= BASE_URL ?>"
                        class="inline-flex items-center gap-2 text-sm font-semibold text-[#013230] hover:underline">

                        <span class="material-symbols-outlined">arrow_back</span>

                        Tiếp tục mua sắm

                    </a>

                </div>


                <!-- MESSAGE -->
                <?php if (!empty($message)): ?>

                    <div class="mb-6 rounded border border-[#BFEBE7] bg-[#E6F5F3] px-4 py-3 text-sm text-[#013230]">
                        <?= htmlspecialchars($message) ?>
                    </div>

                <?php endif; ?>


                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                    <!-- CART ITEMS -->
                    <div class="lg:col-span-8 flex flex-col gap-4">

                        <?php if (!empty($cartItems)): ?>

                            <?php foreach ($cartItems as $item): ?>

                                <article class="rounded-md bg-white border border-[#DCE4E3] p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">

                                    <!-- PRODUCT INFO -->
                                    <div class="flex items-center gap-4">

                                        <?php if (!empty($item['image'])): ?>

                                            <img
                                                src="<?= BASE_ASSETS_UPLOADS . htmlspecialchars($item['image']) ?>"
                                                alt="<?= htmlspecialchars($item['name']) ?>"
                                                class="w-20 h-20 rounded object-cover border border-[#DCE4E3] shrink-0"
                                            >

                                        <?php else: ?>

                                            <div class="w-20 h-20 rounded bg-[#F3EBDD] flex items-center justify-center shrink-0">
                                                <span class="material-symbols-outlined text-4xl text-[#013230]">
                                                    coffee
                                                </span>
                                            </div>

                                        <?php endif; ?>

                                        <div class="flex flex-col gap-1">

                                            <span class="text-xs text-gray-500">
                                                <?= htmlspecialchars($item['category_name'] ?? 'Sản phẩm') ?>
                                            </span>

                                            <h2 class="font-semibold text-base text-[#1A1C1C]">
                                                <?= htmlspecialchars($item['name']) ?>
                                            </h2>

                                            <span class="text-sm font-medium text-[#013230]">
                                                <?= number_format($item['price'], 0, ',', '.') ?>₫
                                            </span>

                                        </div>

                                    </div>


                                    <!-- QUANTITY AND PRICE -->
                                    <div class="flex items-center justify-between sm:justify-end gap-3 sm:gap-4">

                                        <!-- UPDATE QUANTITY -->
                                        <form
                                            action="<?= BASE_URL ?>?action=cart-update"
                                            method="POST"
                                            class="flex items-center gap-1"
                                        >

                                            <input
                                                type="hidden"
                                                name="cart_detail_id"
                                                value="<?= (int)$item['cart_detail_id'] ?>"
                                            >

                                            <div class="inline-flex items-center rounded border border-[#DCE4E3] bg-[#F8F0E2]">

                                                <button
                                                    type="button"
                                                    onclick="changeQuantity(this, -1)"
                                                    class="w-9 h-9 flex items-center justify-center hover:bg-[#F3EBDD]"
                                                >
                                                    <span class="material-symbols-outlined text-lg">
                                                        remove
                                                    </span>
                                                </button>

                                                <input
                                                    type="number"
                                                    name="quantity"
                                                    min="1"
                                                    value="<?= (int)$item['quantity'] ?>"
                                                    class="quantity-input w-12 border-0 bg-transparent p-0 text-center text-sm font-semibold focus:ring-0"
                                                >

                                                <button
                                                    type="button"
                                                    onclick="changeQuantity(this, 1)"
                                                    class="w-9 h-9 flex items-center justify-center hover:bg-[#F3EBDD]"
                                                >
                                                    <span class="material-symbols-outlined text-lg">
                                                        add
                                                    </span>
                                                </button>

                                            </div>

                                            <button
                                                type="submit"
                                                title="Cập nhật số lượng"
                                                class="w-9 h-9 rounded border border-[#DCE4E3] text-[#013230] hover:bg-[#F8F0E2]"
                                            >
                                                <span class="material-symbols-outlined">
                                                    refresh
                                                </span>
                                            </button>

                                        </form>


                                        <!-- SUBTOTAL -->
                                        <span class="w-28 text-right font-semibold text-base text-[#013230]">

                                            <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?>₫

                                        </span>


                                        <!-- REMOVE -->
                                        <form
                                            action="<?= BASE_URL ?>?action=cart-remove"
                                            method="POST"
                                            onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này khỏi giỏ hàng?')"
                                        >

                                            <input
                                                type="hidden"
                                                name="cart_detail_id"
                                                value="<?= (int)$item['cart_detail_id'] ?>"
                                            >

                                            <button
                                                type="submit"
                                                aria-label="Xóa sản phẩm"
                                                class="w-9 h-9 flex items-center justify-center rounded text-[#BA1A1A] hover:bg-red-50"
                                            >

                                                <span class="material-symbols-outlined text-xl">
                                                    delete
                                                </span>

                                            </button>

                                        </form>

                                    </div>

                                </article>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <!-- EMPTY CART -->
                            <div class="rounded-md bg-white border border-[#DCE4E3] p-10 text-center">

                                <span class="material-symbols-outlined text-6xl text-gray-400">
                                    shopping_cart
                                </span>

                                <h2 class="text-xl font-semibold text-[#013230] mt-4">
                                    Giỏ hàng đang trống
                                </h2>

                                <p class="text-sm text-gray-500 mt-2">
                                    Bạn chưa có sản phẩm nào trong giỏ hàng.
                                </p>

                                <a
                                    href="<?= BASE_URL ?>"
                                    class="inline-flex items-center gap-2 mt-6 px-6 py-3 rounded bg-[#013230] text-white text-sm font-semibold hover:opacity-90"
                                >
                                    Tiếp tục mua sắm

                                    <span class="material-symbols-outlined">
                                        arrow_forward
                                    </span>

                                </a>

                            </div>

                        <?php endif; ?>

                    </div>


                    <!-- ORDER SUMMARY -->
                    <aside class="lg:col-span-4 rounded-md bg-white border border-[#DCE4E3] p-6 flex flex-col gap-5">

                        <h2 class="text-xl font-semibold text-[#013230]">
                            Tóm tắt đơn hàng
                        </h2>

                        <div class="flex flex-col gap-3 border-b border-[#DCE4E3] pb-4">

                            <div class="flex items-center justify-between">

                                <span class="text-sm text-gray-600">
                                    Tạm tính
                                </span>

                                <span class="font-semibold text-sm">
                                    <?= number_format($totalAmount, 0, ',', '.') ?>₫
                                </span>

                            </div>

                            <div class="flex items-center justify-between">

                                <span class="text-sm text-gray-600">
                                    Phí vận chuyển
                                </span>

                                <span class="font-semibold text-sm text-[#234D4B]">
                                    Miễn phí
                                </span>

                            </div>

                        </div>


                        <div class="flex items-center justify-between">

                            <span class="font-semibold text-base">
                                Tổng tiền
                            </span>

                            <span class="text-xl font-bold text-[#013230]">
                                <?= number_format($totalAmount, 0, ',', '.') ?>₫
                            </span>

                        </div>


                        <?php if (!empty($cartItems)): ?>

                            <button
                                type="button"
                                disabled
                                class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded bg-[#013230] text-white font-semibold opacity-60 cursor-not-allowed"
                                title="Chức năng thanh toán sẽ được xây dựng ở bước tiếp theo"
                            >

                                Tiến hành thanh toán

                                <span class="material-symbols-outlined">
                                    arrow_forward
                                </span>

                            </button>

                            <p class="text-xs text-center text-gray-500">
                                Chức năng thanh toán sẽ được hoàn thiện ở bước tiếp theo.
                            </p>

                        <?php else: ?>

                            <button
                                type="button"
                                disabled
                                class="w-full px-5 py-3 rounded bg-gray-300 text-gray-500 font-semibold cursor-not-allowed"
                            >
                                Tiến hành thanh toán
                            </button>

                        <?php endif; ?>

                    </aside>

                </div>

            </div>

        </main>


        <!-- FOOTER -->
        <footer class="bg-[#013230] text-white border-t border-[#717978]">

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

                <div class="flex flex-col gap-3">

                    <div class="flex items-center gap-2">

                        <span class="material-symbols-outlined text-2xl">
                            coffee
                        </span>

                        <span class="font-semibold">
                            CÀ PHÊ NGUYÊN BẢN
                        </span>

                    </div>

                    <p class="text-xs text-[#F3EBDD] leading-6">
                        Xưởng rang cà phê đặc sản Việt Nam. Cam kết 100% hạt nguyên chất, không hương liệu, giao nhanh toàn quốc.
                    </p>

                </div>


                <div class="flex flex-col gap-2">

                    <h3 class="font-semibold mb-1">
                        Cửa hàng
                    </h3>

                    <a href="<?= BASE_URL ?>" class="text-xs text-[#F3EBDD] hover:underline">
                        Trang chủ
                    </a>

                    <a href="<?= BASE_URL ?>#san-pham-noi-bat" class="text-xs text-[#F3EBDD] hover:underline">
                        Sản phẩm nổi bật
                    </a>

                    <a href="<?= BASE_URL ?>?action=cart" class="text-xs text-[#F3EBDD] hover:underline">
                        Giỏ hàng của bạn
                    </a>

                </div>


                <div class="flex flex-col gap-2">

                    <h3 class="font-semibold mb-1">
                        Tài khoản
                    </h3>

                    <a href="<?= BASE_URL ?>?action=login" class="text-xs text-[#F3EBDD] hover:underline">
                        Đăng nhập
                    </a>

                    <a href="<?= BASE_URL ?>?action=register" class="text-xs text-[#F3EBDD] hover:underline">
                        Đăng ký thành viên
                    </a>

                    <?php if (isset($user['role']) && $user['role'] === 'admin'): ?>

                        <a href="<?= BASE_URL ?>?action=products" class="text-xs text-[#F3EBDD] hover:underline">
                            Khu vực quản trị
                        </a>

                    <?php endif; ?>

                </div>


                <div class="flex flex-col gap-2">

                    <h3 class="font-semibold mb-1">
                        Liên hệ
                    </h3>

                    <p class="text-xs text-[#F3EBDD]">
                        128 Xuân Thủy, Cầu Giấy, Hà Nội
                    </p>

                    <p class="text-xs text-[#F3EBDD]">
                        Hotline: 1900 6868
                    </p>

                    <p class="text-xs text-[#F3EBDD]">
                        xinchao@caphenguyenban.vn
                    </p>

                </div>

            </div>


            <div class="border-t border-[#717978]">

                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2">

                    <span class="text-xs text-[#F3EBDD]">
                        © 2026 Cà Phê Nguyên Bản. Bảo lưu mọi quyền.
                    </span>

                    <span class="text-xs text-[#F3EBDD]">
                        Thiết kế tối giản cho người yêu cà phê Việt
                    </span>

                </div>

            </div>

        </footer>

    </div>


    <!-- JAVASCRIPT -->
    <script>

        // Tăng hoặc giảm số lượng
        function changeQuantity(button, delta) {

            const form = button.closest('form');

            const input = form.querySelector('.quantity-input');

            let quantity = parseInt(input.value) || 1;

            quantity = quantity + delta;

            if (quantity < 1) {
                quantity = 1;
            }

            input.value = quantity;

            // Tự động gửi cập nhật lên server
            form.submit();
        }

    </script>

</body>

</html>
