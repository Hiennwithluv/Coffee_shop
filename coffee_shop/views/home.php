
<?php
$user = $_SESSION['user'] ?? null;
$cartCount = $cartCount ?? 0;
$categories = $categories ?? [];
$products = $products ?? [];

$isAdmin = $user && ($user['role'] ?? '') === 'admin';

$authMessage = $_SESSION['auth_message'] ?? '';
$cartMessage = $_SESSION['cart_message'] ?? '';

unset($_SESSION['auth_message'], $_SESSION['cart_message']);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Cà Phê Nguyên Bản') ?></title>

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
                        'secondary-container': '#E9E2D4',
                        'on-secondary-container': '#1E1B13',
                        'tertiary': '#7F5443',
                        'on-tertiary': '#FFFFFF',
                        'tertiary-container': '#FFDBCE',
                        'on-tertiary-container': '#311306',
                        'surface': '#FCFCFB',
                        'on-surface': '#1A1C1C',
                        'surface-container-low': '#F8F0E2',
                        'surface-container': '#F3EBDD',
                        'surface-container-high': '#E9E2D4',
                        'on-surface-variant': '#404847',
                        'outline': '#717978',
                        'outline-variant': '#DCE4E3',
                    },
                    borderRadius: {
                        'sm': '4px',
                        'DEFAULT': '8px',
                        'md': '12px',
                        'lg': '16px',
                        'xl': '24px',
                        'full': '9999px',
                    },
                    fontFamily: {
                        'display': ['"Inter"', 'sans-serif'],
                        'headline': ['"Inter"', 'sans-serif'],
                        'title': ['"Inter"', 'sans-serif'],
                        'body': ['"Inter"', 'sans-serif'],
                        'label': ['"Inter"', 'sans-serif'],
                    },
                    fontSize: {
                        'display-lg': ['48px', { lineHeight: '56px', letterSpacing: '-0.96px', fontWeight: '700' }],
                        'display-lg-mobile': ['32px', { lineHeight: '40px', letterSpacing: '-0.64px', fontWeight: '700' }],
                        'headline-lg': ['36px', { lineHeight: '44px', letterSpacing: '-0.54px', fontWeight: '600' }],
                        'headline-lg-mobile': ['28px', { lineHeight: '34px', letterSpacing: '-0.42px', fontWeight: '600' }],
                        'headline-md': ['24px', { lineHeight: '32px', letterSpacing: '-0.24px', fontWeight: '600' }],
                        'headline-sm': ['20px', { lineHeight: '28px', fontWeight: '600' }],
                        'title-lg': ['18px', { lineHeight: '26px', fontWeight: '600' }],
                        'title-md': ['16px', { lineHeight: '24px', fontWeight: '600' }],
                        'body-lg': ['16px', { lineHeight: '24px' }],
                        'body-md': ['14px', { lineHeight: '20px' }],
                        'body-sm': ['12px', { lineHeight: '16px' }],
                        'label-lg': ['14px', { lineHeight: '20px', fontWeight: '600' }],
                        'label-md': ['12px', { lineHeight: '16px', fontWeight: '500' }],
                    },
                    transitionDuration: {
                        'state-change': '150ms',
                    },
                },
            },
        };
    </script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    <style>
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

        <!-- HEADER -->
        <header class="sticky top-0 z-30 bg-surface border-b border-outline-variant">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-2 sm:gap-4">

                <a href="<?= BASE_URL ?>" class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded bg-primary text-on-primary flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-headline-sm">coffee</span>
                    </div>

                    <div class="flex flex-col">
                        <span class="font-title text-title-md text-primary tracking-tight">
                            CÀ PHÊ NGUYÊN BẢN
                        </span>
                        <span class="font-label text-label-md text-on-surface-variant hidden sm:inline">
                            Rang mộc thủ công
                        </span>
                    </div>
                </a>

                <!-- SEARCH -->
                <form onsubmit="event.preventDefault(); filterProducts(document.getElementById('header-search').value);"
                    class="hidden md:flex flex-1 max-w-md mx-4">

                    <div class="relative w-full flex items-center">
                        <span class="material-symbols-outlined absolute left-3 text-on-surface-variant pointer-events-none">
                            search
                        </span>

                        <input
                            id="header-search"
                            type="search"
                            placeholder="Tìm cà phê hạt, phin, cold brew..."
                            class="w-full rounded bg-surface-container-low border border-outline-variant pl-10 pr-4 py-2 font-body text-body-md text-on-surface"
                        >
                    </div>
                </form>

                <!-- NAVIGATION -->
                <nav class="hidden lg:flex items-center gap-6">
                    <a href="<?= BASE_URL ?>" class="font-label text-label-lg text-primary border-b-2 border-primary pb-0.5">
                        Trang chủ
                    </a>

                    <a href="#san-pham-noi-bat" class="font-label text-label-lg text-on-surface-variant hover:text-primary">
                        Sản phẩm
                    </a>

                    <a href="#danh-muc" class="font-label text-label-lg text-on-surface-variant hover:text-primary">
                        Danh mục
                    </a>

                    <?php if ($isAdmin): ?>
                        <a href="<?= BASE_URL . '?action=products' ?>" class="font-label text-label-lg text-on-surface-variant hover:text-primary">
                            Quản trị
                        </a>
                    <?php endif; ?>
                </nav>

                <!-- CART AND ACCOUNT -->
                <div class="flex items-center gap-2 sm:gap-3 shrink-0">

                    <a href="<?= BASE_URL . '?action=cart' ?>"
                        class="inline-flex items-center gap-2 px-3 py-2 rounded bg-surface-container text-on-secondary">

                        <span class="material-symbols-outlined text-title-lg">
                            shopping_bag
                        </span>

                        <span class="font-label text-label-md tabular-nums" id="cart-count-badge">
                            <?= (int)$cartCount ?>
                        </span>
                    </a>

                    <?php if ($user): ?>

                        <span class="hidden sm:inline text-sm font-semibold text-primary">
                            Xin chào, <?= htmlspecialchars($user['name']) ?>
                        </span>

                        <a href="<?= BASE_URL . '?action=logout' ?>"
                            class="hidden sm:inline-flex items-center justify-center px-4 py-2 rounded bg-primary text-on-primary font-label text-label-lg">
                            Đăng xuất
                        </a>

                    <?php else: ?>

                        <a href="<?= BASE_URL . '?action=login' ?>"
                            class="hidden sm:inline-flex items-center justify-center px-4 py-2 rounded border border-outline-variant text-on-surface font-label text-label-lg">
                            Đăng nhập
                        </a>

                        <a href="<?= BASE_URL . '?action=register' ?>"
                            class="hidden sm:inline-flex items-center justify-center px-4 py-2 rounded bg-primary text-on-primary font-label text-label-lg">
                            Đăng ký
                        </a>

                    <?php endif; ?>

                    <button type="button" onclick="toggleMobileMenu()"
                        class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded border border-outline-variant">

                        <span class="material-symbols-outlined text-headline-sm">
                            menu
                        </span>
                    </button>
                </div>
            </div>

            <!-- MOBILE MENU -->
            <div id="mobile-menu" class="hidden lg:hidden border-t border-outline-variant bg-surface px-4 py-4 flex flex-col gap-3">

                <form onsubmit="event.preventDefault(); filterProducts(document.getElementById('mobile-search').value);"
                    class="relative flex items-center">

                    <input
                        id="mobile-search"
                        type="search"
                        placeholder="Tìm kiếm cà phê..."
                        class="w-full rounded bg-surface-container-low border border-outline-variant px-4 py-2"
                    >
                </form>

                <a href="<?= BASE_URL ?>" class="py-2">Trang chủ</a>
                <a href="#san-pham-noi-bat" class="py-2">Sản phẩm</a>
                <a href="#danh-muc" class="py-2">Danh mục</a>
                <a href="<?= BASE_URL . '?action=cart' ?>" class="py-2">Giỏ hàng (<?= (int)$cartCount ?>)</a>

                <?php if ($isAdmin): ?>
                    <a href="<?= BASE_URL . '?action=products' ?>" class="py-2">Quản trị</a>
                <?php endif; ?>

                <div class="pt-2 border-t border-outline-variant">

                    <?php if ($user): ?>

                        <p class="text-sm font-semibold text-primary mb-3">
                            Xin chào, <?= htmlspecialchars($user['name']) ?>
                        </p>

                        <a href="<?= BASE_URL . '?action=logout' ?>"
                            class="block text-center px-4 py-2.5 rounded bg-primary text-on-primary">
                            Đăng xuất
                        </a>

                    <?php else: ?>

                        <div class="grid grid-cols-2 gap-3">
                            <a href="<?= BASE_URL . '?action=login' ?>"
                                class="text-center px-4 py-2.5 rounded border border-outline-variant">
                                Đăng nhập
                            </a>

                            <a href="<?= BASE_URL . '?action=register' ?>"
                                class="text-center px-4 py-2.5 rounded bg-primary text-on-primary">
                                Đăng ký
                            </a>
                        </div>

                    <?php endif; ?>
                </div>
            </div>
        </header>

        <main class="flex-1">

            <!-- THÔNG BÁO -->
            <?php if ($authMessage || $cartMessage): ?>
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">

                    <?php if ($authMessage): ?>
                        <div class="mb-3 rounded bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3">
                            <?= htmlspecialchars($authMessage) ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($cartMessage): ?>
                        <div class="mb-3 rounded bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3">
                            <?= htmlspecialchars($cartMessage) ?>
                        </div>
                    <?php endif; ?>

                </div>
            <?php endif; ?>

            <!-- HERO BANNER -->
            <section class="bg-surface-container border-b border-outline-variant">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-16 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">

                    <div class="lg:col-span-6 flex flex-col gap-5 items-start">

                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-surface text-primary border border-outline-variant font-label text-label-md">
                            Mẻ rang mới mỗi thứ Hai
                        </span>

                        <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-primary">
                            Hương vị cà phê nguyên bản từ cao nguyên Việt
                        </h1>

                        <p class="font-body text-body-lg text-on-surface-variant max-w-prose">
                            Tuyển chọn 100% hạt chín từ Cầu Đất và Buôn Ma Thuột, rang mộc thủ công giữ trọn hương thơm thanh khiết và hậu vị ngọt sâu.
                        </p>

                        <div class="flex flex-wrap items-center gap-3 pt-2">
                            <a href="#san-pham-noi-bat"
                                class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-primary text-on-primary font-label text-label-lg">

                                Khám phá sản phẩm

                                <span class="material-symbols-outlined text-title-lg">
                                    arrow_forward
                                </span>
                            </a>

                            <a href="#danh-muc"
                                class="inline-flex items-center justify-center px-6 py-3 rounded bg-surface text-primary border border-outline-variant font-label text-label-lg">
                                Xem danh mục
                            </a>
                        </div>
                    </div>

                    <div class="lg:col-span-6">
                        <div class="rounded-lg overflow-hidden border border-outline-variant bg-surface-container-low">
                            <img
                                src="<?= BASE_ASSETS_UPLOADS . 'products/nh_b_a_u_trang_ch_c_ph_nguy_n_b_n.jpeg' ?>"
                                alt="Nhà bầu trang chức phỏng nguyên bản"
                                class="w-full aspect-[16/10] object-cover"
                            >
                        </div>
                    </div>
                </div>
            </section>

            <!-- CATEGORIES -->
            <section id="danh-muc" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                    <div class="flex flex-col gap-1">
                        <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-primary">
                            Danh mục sản phẩm
                        </h2>

                        <p class="font-body text-body-md text-on-surface-variant">
                            Chọn dòng sản phẩm phù hợp với gu thưởng thức hằng ngày của bạn
                        </p>
                    </div>

                    <button type="button" onclick="filterByCategory('Tất cả')"
                        class="font-label text-label-lg text-primary hover:underline">
                        Xem tất cả
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-stretch">

                    <?php foreach ($categories as $category): ?>

                        <?php
                        $categoryCount = 0;

                        foreach ($products as $product) {
                            if ($product['category_id'] == $category['id']) {
                                $categoryCount++;
                            }
                        }
                        ?>

                        <button
                            type="button"
                            onclick="filterByCategory(<?= htmlspecialchars(json_encode($category['name']), ENT_QUOTES, 'UTF-8') ?>)"
                            class="text-left h-full rounded-md bg-surface-container-low p-5 border border-outline-variant hover:border-primary transition-colors duration-state-change flex flex-col justify-between gap-3">

                            <div class="flex items-center justify-between gap-2">
                                <span class="material-symbols-outlined text-headline-md text-primary">
                                    coffee
                                </span>

                                <span class="font-label text-label-md text-on-surface-variant">
                                    <?= $categoryCount ?> sản phẩm
                                </span>
                            </div>

                            <div class="flex flex-col gap-1">
                                <h3 class="font-title text-title-md text-primary">
                                    <?= htmlspecialchars($category['name']) ?>
                                </h3>

                                <p class="font-body text-body-sm text-on-surface-variant">
                                    <?= htmlspecialchars($category['description'] ?? '') ?>
                                </p>
                            </div>
                        </button>

                    <?php endforeach; ?>

                </div>
            </section>

            <!-- PRODUCTS -->
            <section id="san-pham-noi-bat" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">

                    <div class="flex flex-col gap-1">
                        <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-primary">
                            Sản phẩm nổi bật
                        </h2>

                        <p id="active-filter-label" class="font-body text-body-md text-on-surface-variant">
                            Đang hiển thị <?= count($products) ?> sản phẩm
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">

                        <button type="button" onclick="filterByCategory('Tất cả')"
                            class="px-3.5 py-1.5 rounded-full bg-primary text-on-primary font-label text-label-md">
                            Tất cả
                        </button>

                        <?php foreach ($categories as $category): ?>

                            <button
                                type="button"
                                onclick="filterByCategory(<?= htmlspecialchars(json_encode($category['name']), ENT_QUOTES, 'UTF-8') ?>)"
                                class="px-3.5 py-1.5 rounded-full bg-surface-container text-on-secondary border border-outline-variant font-label text-label-md hover:border-primary">

                                <?= htmlspecialchars($category['name']) ?>

                            </button>

                        <?php endforeach; ?>
                    </div>
                </div>

                <div id="product-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">

                    <?php foreach ($products as $product): ?>

                        <article
                            data-category="<?= htmlspecialchars($product['category_name'] ?? '') ?>"
                            data-name="<?= htmlspecialchars($product['name']) ?>"
                            class="h-full rounded-md bg-surface border border-outline-variant overflow-hidden flex flex-col justify-between">

                            <div>
                                <div class="aspect-[4/3] bg-surface-container overflow-hidden">

                                    <?php if (!empty($product['image'])): ?>

                                        <img
                                            src="<?= BASE_ASSETS_UPLOADS . htmlspecialchars($product['image']) ?>"
                                            alt="<?= htmlspecialchars($product['name']) ?>"
                                            class="w-full h-full object-cover"
                                        >

                                    <?php else: ?>

                                        <div class="w-full h-full flex items-center justify-center">
                                            <span class="material-symbols-outlined text-5xl text-primary">
                                                coffee
                                            </span>
                                        </div>

                                    <?php endif; ?>

                                </div>

                                <div class="p-5 flex flex-col gap-2">

                                    <span class="font-label text-label-md text-on-surface-variant">
                                        <?= htmlspecialchars($product['category_name'] ?? '') ?>
                                    </span>

                                    <h3 class="font-title text-title-md text-on-surface">
                                        <?= htmlspecialchars($product['name']) ?>
                                    </h3>

                                    <p class="font-body text-body-sm text-on-surface-variant">
                                        <?= htmlspecialchars($product['description'] ?? '') ?>
                                    </p>
                                </div>
                            </div>

                            <footer class="px-5 pb-5 pt-2 flex flex-wrap items-center justify-between gap-3">

                                <span class="font-title text-title-lg text-primary tabular-nums">
                                    <?= number_format($product['price'], 0, ',', '.') ?>₫
                                </span>

                                <div class="flex flex-wrap items-center gap-2">

                                    <!-- Xem chi tiết sản phẩm -->
                                    <a
                                        href="<?= BASE_URL . '?action=products-show&id=' . (int)$product['id'] ?>"
                                        class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded border border-primary text-primary font-label text-label-md hover:bg-surface-container">

                                        <span class="material-symbols-outlined text-title-md">
                                            visibility
                                        </span>

                                        <span>Xem chi tiết</span>
                                    </a>

                                    <!-- Thêm vào giỏ hàng -->
                                    <form action="<?= BASE_URL . '?action=cart-add' ?>" method="POST">

                                        <input
                                            type="hidden"
                                            name="product_id"
                                            value="<?= (int)$product['id'] ?>"
                                        >

                                        <button
                                            type="submit"
                                            class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded bg-primary text-on-primary font-label text-label-md hover:opacity-90">

                                            <span class="material-symbols-outlined text-title-md">
                                                add_shopping_cart
                                            </span>

                                            <span>Thêm vào giỏ</span>

                                        </button>

                                    </form>

                                </div>

                            </footer>

                        </article>

                    <?php endforeach; ?>

                    <?php if (empty($products)): ?>

                        <div class="col-span-full text-center py-10">
                            Chưa có sản phẩm nào.
                        </div>

                    <?php endif; ?>

                </div>
            </section>
        </main>

        <!-- FOOTER -->
        <footer class="bg-primary text-on-primary border-t border-outline-variant">

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

                <div class="flex flex-col gap-3">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-headline-sm">
                            coffee
                        </span>

                        <span class="font-title text-title-md">
                            CÀ PHÊ NGUYÊN BẢN
                        </span>
                    </div>

                    <p class="font-body text-body-sm text-secondary">
                        Xưởng rang cà phê đặc sản Việt Nam. Cam kết 100% hạt nguyên chất, không hương liệu, giao nhanh toàn quốc.
                    </p>
                </div>

                <div class="flex flex-col gap-2">
                    <h3 class="font-title text-title-md">Cửa hàng</h3>

                    <a href="<?= BASE_URL ?>" class="font-body text-body-sm text-secondary hover:underline">
                        Trang chủ
                    </a>

                    <a href="#san-pham-noi-bat" class="font-body text-body-sm text-secondary hover:underline">
                        Sản phẩm nổi bật
                    </a>

                    <a href="<?= BASE_URL . '?action=cart' ?>" class="font-body text-body-sm text-secondary hover:underline">
                        Giỏ hàng của bạn
                    </a>
                </div>

                <div class="flex flex-col gap-2">
                    <h3 class="font-title text-title-md">Tài khoản</h3>

                    <?php if ($user): ?>

                        <p class="font-body text-body-sm text-secondary">
                            Xin chào, <?= htmlspecialchars($user['name']) ?>
                        </p>

                        <a href="<?= BASE_URL . '?action=logout' ?>" class="font-body text-body-sm text-secondary hover:underline">
                            Đăng xuất
                        </a>

                    <?php else: ?>

                        <a href="<?= BASE_URL . '?action=login' ?>" class="font-body text-body-sm text-secondary hover:underline">
                            Đăng nhập
                        </a>

                        <a href="<?= BASE_URL . '?action=register' ?>" class="font-body text-body-sm text-secondary hover:underline">
                            Đăng ký thành viên
                        </a>

                    <?php endif; ?>

                    <?php if ($isAdmin): ?>
                        <a href="<?= BASE_URL . '?action=products' ?>" class="font-body text-body-sm text-secondary hover:underline">
                            Khu vực quản trị
                        </a>
                    <?php endif; ?>
                </div>

                <div class="flex flex-col gap-2">
                    <h3 class="font-title text-title-md">Liên hệ</h3>

                    <p class="font-body text-body-sm text-secondary">
                        128 Xuân Thủy, Cầu Giấy, Hà Nội
                    </p>

                    <p class="font-body text-body-sm text-secondary">
                        Hotline: 1900 6868
                    </p>

                    <p class="font-body text-body-sm text-secondary">
                        xinchao@caphenguyenban.vn
                    </p>
                </div>
            </div>

            <div class="border-t border-outline">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2">

                    <span class="font-body text-body-sm text-secondary">
                        © 2026 Cà Phê Nguyên Bản. Bảo lưu mọi quyền.
                    </span>

                    <span class="font-body text-body-sm text-secondary">
                        Thiết kế tối giản cho người yêu cà phê Việt
                    </span>
                </div>
            </div>
        </footer>
    </div>

    <!-- JAVASCRIPT -->
    <script>
        function toggleMobileMenu() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        }

        function filterByCategory(cat) {
            const cards = document.querySelectorAll('#product-grid article');
            let visible = 0;

            cards.forEach(card => {
                if (cat === 'Tất cả' || card.dataset.category === cat) {
                    card.classList.remove('hidden');
                    visible++;
                } else {
                    card.classList.add('hidden');
                }
            });

            document.getElementById('active-filter-label').textContent =
                cat === 'Tất cả'
                    ? 'Đang hiển thị tất cả ' + visible + ' sản phẩm'
                    : 'Danh mục "' + cat + '" — ' + visible + ' sản phẩm';
        }

        function filterProducts(query) {
            const q = (query || '').trim().toLowerCase();
            const cards = document.querySelectorAll('#product-grid article');
            let visible = 0;

            cards.forEach(card => {
                const match =
                    !q ||
                    card.dataset.name.toLowerCase().includes(q) ||
                    card.dataset.category.toLowerCase().includes(q);

                card.classList.toggle('hidden', !match);

                if (match) {
                    visible++;
                }
            });

            document.getElementById('active-filter-label').textContent =
                q
                    ? 'Kết quả tìm kiếm "' + query + '" — ' + visible + ' sản phẩm'
                    : 'Đang hiển thị tất cả ' + visible + ' sản phẩm';
        }
    </script>

</body>
</html>
