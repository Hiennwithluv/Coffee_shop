
<?php
$user = $_SESSION['user'] ?? null;
$cartCount = $cartCount ?? 0;

$productName = $product['name'] ?? '';
$productImage = $product['image'] ?? '';
$productPrice = $product['price'] ?? 0;
$productCategory = $product['category_name'] ?? '';
$productDescription = $product['description'] ?? '';
$productId = $product['id'] ?? 0;

$imageUrl = !empty($productImage)
    ? BASE_ASSETS_UPLOADS . $productImage
    : 'https://placehold.co/800x600?text=Coffee';

$relatedProducts = $relatedProducts ?? [];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($productName) ?> — Cà Phê Nguyên Bản</title>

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
                        'surface': '#FCFCFB',
                        'on-surface': '#1A1C1C',
                        'surface-container-low': '#F8F0E2',
                        'surface-container': '#F3EBDD',
                        'surface-container-high': '#E9E2D4',
                        'on-surface-variant': '#404847',
                        'outline': '#717978',
                        'outline-variant': '#DCE4E3',
                        'success': '#234D4B',
                        'success-container': '#BFEBE7',
                        'on-success-container': '#00201E',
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
                        'display': ['Inter', 'sans-serif'],
                        'headline': ['Inter', 'sans-serif'],
                        'title': ['Inter', 'sans-serif'],
                        'body': ['Inter', 'sans-serif'],
                        'label': ['Inter', 'sans-serif'],
                    },
                    fontSize: {
                        'headline-lg': ['36px', { lineHeight: '44px' }],
                        'headline-lg-mobile': ['28px', { lineHeight: '34px' }],
                        'headline-md': ['24px', { lineHeight: '32px' }],
                        'title-lg': ['18px', { lineHeight: '26px' }],
                        'title-md': ['16px', { lineHeight: '24px' }],
                        'body-lg': ['16px', { lineHeight: '24px' }],
                        'body-md': ['14px', { lineHeight: '20px' }],
                        'body-sm': ['12px', { lineHeight: '16px' }],
                        'label-lg': ['14px', { lineHeight: '20px' }],
                        'label-md': ['12px', { lineHeight: '16px' }],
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
            overflow: hidden;
            white-space: nowrap;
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
                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded bg-primary text-white flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-xl">coffee</span>
                </div>

                <div class="flex flex-col">
                    <span class="font-semibold text-primary tracking-tight">CÀ PHÊ NGUYÊN BẢN</span>
                    <span class="text-xs text-on-surface-variant hidden sm:inline">Rang mộc thủ công</span>
                </div>
            </a>

            <form action="<?= BASE_URL ?>" method="GET" class="hidden md:flex flex-1 max-w-md mx-4">
                <input type="hidden" name="action" value="products">

                <div class="relative w-full flex items-center">
                    <span class="material-symbols-outlined absolute left-3 text-on-surface-variant pointer-events-none">search</span>

                    <input
                        type="search"
                        name="keyword"
                        placeholder="Tìm cà phê hạt, phin, cold brew..."
                        class="w-full rounded border border-outline-variant bg-surface-container-low pl-10 pr-4 py-2 text-sm focus:border-primary focus:ring-1 focus:ring-primary"
                    >
                </div>
            </form>

            <nav class="hidden lg:flex items-center gap-6">
                <a href="<?= BASE_URL ?>" class="text-sm text-on-surface-variant hover:text-primary">Trang chủ</a>

                <a href="<?= BASE_URL . '?action=products' ?>" class="text-sm text-primary border-b-2 border-primary pb-1">Sản phẩm</a>

                <a href="<?= BASE_URL ?>#danh-muc" class="text-sm text-on-surface-variant hover:text-primary">Danh mục</a>

                <?php if (!empty($user) && ($user['role'] ?? '') === 'admin'): ?>
                    <a href="<?= BASE_URL . '?action=categories' ?>" class="text-sm text-on-surface-variant hover:text-primary">Quản trị</a>
                <?php endif; ?>
            </nav>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">

                <a href="<?= BASE_URL . '?action=cart' ?>" class="inline-flex items-center gap-2 px-3 py-2 rounded bg-surface-container text-primary hover:bg-surface-container-high">
                    <span class="material-symbols-outlined">shopping_bag</span>
                    <span class="text-xs font-medium tabular-nums" id="cart-count-badge"><?= (int) $cartCount ?></span>
                </a>

                <?php if (!empty($user)): ?>

                    <span class="hidden sm:inline text-sm text-primary">
                        Xin chào, <?= htmlspecialchars($user['name'] ?? '') ?>
                    </span>

                    <a href="<?= BASE_URL . '?action=logout' ?>" class="hidden sm:inline-flex px-4 py-2 rounded border border-outline-variant text-sm hover:bg-surface-container-low">
                        Đăng xuất
                    </a>

                <?php else: ?>

                    <a href="<?= BASE_URL . '?action=login' ?>" class="hidden sm:inline-flex px-4 py-2 rounded border border-outline-variant text-sm hover:bg-surface-container-low">
                        Đăng nhập
                    </a>

                    <a href="<?= BASE_URL . '?action=register' ?>" class="hidden sm:inline-flex px-4 py-2 rounded bg-primary text-white text-sm hover:opacity-90">
                        Đăng ký
                    </a>

                <?php endif; ?>

                <button type="button" onclick="toggleMobileMenu()" class="lg:hidden w-10 h-10 rounded border border-outline-variant">
                    <span class="material-symbols-outlined">menu</span>
                </button>
            </div>
        </div>

        <!-- MOBILE MENU -->
        <div id="mobile-menu" class="hidden lg:hidden border-t border-outline-variant bg-surface px-4 py-4 flex flex-col gap-3">

            <a href="<?= BASE_URL ?>" class="py-2 text-sm">Trang chủ</a>

            <a href="<?= BASE_URL . '?action=products' ?>" class="py-2 text-sm text-primary">Sản phẩm</a>

            <a href="<?= BASE_URL ?>#danh-muc" class="py-2 text-sm">Danh mục</a>

            <a href="<?= BASE_URL . '?action=cart' ?>" class="py-2 text-sm">Giỏ hàng</a>

            <?php if (!empty($user)): ?>
                <a href="<?= BASE_URL . '?action=logout' ?>" class="py-2 text-sm">Đăng xuất</a>
            <?php else: ?>
                <a href="<?= BASE_URL . '?action=login' ?>" class="py-2 text-sm">Đăng nhập</a>
                <a href="<?= BASE_URL . '?action=register' ?>" class="py-2 text-sm">Đăng ký</a>
            <?php endif; ?>

        </div>
    </header>


    <main class="flex-1">

        <!-- BREADCRUMB -->
        <div class="bg-surface-container-low border-b border-outline-variant">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">

                <nav class="flex flex-wrap items-center gap-2 text-xs text-on-surface-variant">

                    <a href="<?= BASE_URL ?>" class="hover:text-primary">Trang chủ</a>

                    <span>/</span>

                    <a href="<?= BASE_URL . '?action=products' ?>" class="hover:text-primary">Sản phẩm</a>

                    <span>/</span>

                    <span class="text-primary">
                        <?= htmlspecialchars($productName) ?>
                    </span>

                </nav>
            </div>
        </div>


        <!-- PRODUCT DETAIL -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">

                <!-- PRODUCT IMAGE -->
                <div class="lg:col-span-6 flex flex-col gap-4">

                    <div class="rounded-lg overflow-hidden border border-outline-variant bg-surface-container">
                        <img
                            id="main-product-img"
                            src="<?= htmlspecialchars($imageUrl) ?>"
                            alt="<?= htmlspecialchars($productName) ?>"
                            class="w-full aspect-[4/3] object-cover"
                        >
                    </div>

                    <div class="grid grid-cols-3 gap-3">

                        <button type="button" onclick="setMainImage(this)" class="thumb-btn rounded-md overflow-hidden border-2 border-primary bg-surface-container">
                            <img src="<?= htmlspecialchars($imageUrl) ?>" alt="<?= htmlspecialchars($productName) ?>" class="w-full aspect-[4/3] object-cover">
                        </button>

                        <button type="button" onclick="setMainImage(this)" class="thumb-btn rounded-md overflow-hidden border border-outline-variant bg-surface-container hover:border-primary">
                            <img src="<?= htmlspecialchars($imageUrl) ?>" alt="<?= htmlspecialchars($productName) ?>" class="w-full aspect-[4/3] object-cover">
                        </button>

                        <button type="button" onclick="setMainImage(this)" class="thumb-btn rounded-md overflow-hidden border border-outline-variant bg-surface-container hover:border-primary">
                            <img src="<?= htmlspecialchars($imageUrl) ?>" alt="<?= htmlspecialchars($productName) ?>" class="w-full aspect-[4/3] object-cover">
                        </button>

                    </div>
                </div>


                <!-- PRODUCT INFORMATION -->
                <div class="lg:col-span-6 flex flex-col gap-6">

                    <div class="flex flex-col gap-3">

                        <div class="flex flex-wrap items-center gap-2">

                            <span class="px-3 py-1 rounded-full bg-surface-container text-primary text-xs">
                                <?= htmlspecialchars($productCategory) ?>
                            </span>

                            <span class="px-3 py-1 rounded-full bg-success-container text-on-success-container text-xs">
                                Sản phẩm
                            </span>

                            <span class="text-xs text-on-surface-variant">
                                Mã: SP-<?= str_pad((string) $productId, 3, '0', STR_PAD_LEFT) ?>
                            </span>

                        </div>

                        <h1 class="font-semibold text-3xl text-primary">
                            <?= htmlspecialchars($productName) ?>
                        </h1>

                        <div class="flex items-baseline gap-3">

                            <span class="font-semibold text-2xl text-primary tabular-nums">
                                <?= number_format($productPrice, 0, ',', '.') ?>₫
                            </span>

                            <span class="text-xs text-on-surface-variant">
                                Đã bao gồm VAT
                            </span>

                        </div>

                        <p class="text-base text-on-surface-variant max-w-prose leading-relaxed">
                            <?= nl2br(htmlspecialchars($productDescription)) ?>
                        </p>

                    </div>


                    <!-- WEIGHT -->
                    <div class="flex flex-col gap-2.5 pt-4 border-t border-outline-variant">

                        <span class="text-sm font-semibold text-on-surface">Khối lượng</span>

                        <div class="flex flex-wrap gap-2.5">

                            <span class="px-4 py-2 rounded bg-primary text-white text-xs font-medium">
                                500g
                            </span>

                        </div>

                    </div>


                    <!-- QUANTITY AND ADD TO CART -->
                    <form
                        action="<?= BASE_URL . '?action=cart-add' ?>"
                        method="POST"
                        class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-2"
                    >

                        <input type="hidden" name="product_id" value="<?= (int) $productId ?>">

                        <div class="inline-flex items-center justify-between rounded border border-outline bg-surface-container-low">

                            <button
                                type="button"
                                onclick="stepQty(-1)"
                                aria-label="Giảm số lượng"
                                class="w-11 h-11 inline-flex items-center justify-center hover:bg-surface-container"
                            >
                                <span class="material-symbols-outlined">remove</span>
                            </button>

                            <input
                                type="number"
                                id="detail-qty"
                                name="quantity"
                                value="1"
                                min="1"
                                max="99"
                                class="w-12 text-center border-0 bg-transparent font-medium focus:ring-0"
                            >

                            <button
                                type="button"
                                onclick="stepQty(1)"
                                aria-label="Tăng số lượng"
                                class="w-11 h-11 inline-flex items-center justify-center hover:bg-surface-container"
                            >
                                <span class="material-symbols-outlined">add</span>
                            </button>

                        </div>

                        <button
                            type="submit"
                            class="flex-1 inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-primary text-white font-semibold hover:opacity-90 transition-opacity"
                        >
                            <span class="material-symbols-outlined">add_shopping_cart</span>
                            Thêm vào giỏ hàng
                        </button>

                        <a
                            href="<?= BASE_URL . '?action=cart' ?>"
                            class="inline-flex items-center justify-center px-5 py-3 rounded bg-secondary text-primary border border-outline-variant font-semibold hover:bg-surface-container-high"
                        >
                            Xem giỏ hàng
                        </a>

                    </form>


                    <!-- GUARANTEES -->
                    <div class="rounded-md bg-surface-container-low border border-outline-variant p-4 grid grid-cols-1 sm:grid-cols-3 gap-4">

                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-primary">verified</span>
                            <span class="text-xs">Rang mới mỗi tuần</span>
                        </div>

                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-primary">local_shipping</span>
                            <span class="text-xs">Freeship đơn từ 300k</span>
                        </div>

                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-primary">autorenew</span>
                            <span class="text-xs">Đổi trả trong 7 ngày</span>
                        </div>

                    </div>

                </div>

            </div>

        </section>


        <!-- PRODUCT TABS -->
        <section class="bg-surface-container-low border-y border-outline-variant">

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

                <div class="flex flex-wrap items-center gap-2 border-b border-outline-variant pb-3 mb-6" role="tablist">

                    <button
                        type="button"
                        role="tab"
                        aria-selected="true"
                        onclick="switchTab('tab-desc', this)"
                        class="tab-btn px-4 py-2 rounded bg-primary text-white text-xs"
                    >
                        Mô tả sản phẩm
                    </button>

                    <button
                        type="button"
                        role="tab"
                        aria-selected="false"
                        onclick="switchTab('tab-specs', this)"
                        class="tab-btn px-4 py-2 rounded bg-surface text-on-surface border border-outline-variant text-xs hover:border-primary"
                    >
                        Thông tin sản phẩm
                    </button>

                    <button
                        type="button"
                        role="tab"
                        aria-selected="false"
                        onclick="switchTab('tab-brew', this)"
                        class="tab-btn px-4 py-2 rounded bg-surface text-on-surface border border-outline-variant text-xs hover:border-primary"
                    >
                        Hướng dẫn sử dụng
                    </button>

                </div>


                <div id="tab-desc" class="tab-panel max-w-prose flex flex-col gap-3">

                    <h2 class="font-semibold text-primary text-lg">
                        <?= htmlspecialchars($productName) ?>
                    </h2>

                    <p class="text-sm text-on-surface-variant leading-relaxed">
                        <?= nl2br(htmlspecialchars($productDescription)) ?>
                    </p>

                </div>


                <div id="tab-specs" class="tab-panel hidden grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                    <div class="rounded-md bg-surface border border-outline-variant p-4 flex flex-col gap-1">
                        <span class="text-xs text-on-surface-variant">Tên sản phẩm</span>
                        <span class="font-semibold text-primary">
                            <?= htmlspecialchars($productName) ?>
                        </span>
                    </div>

                    <div class="rounded-md bg-surface border border-outline-variant p-4 flex flex-col gap-1">
                        <span class="text-xs text-on-surface-variant">Danh mục</span>
                        <span class="font-semibold text-primary">
                            <?= htmlspecialchars($productCategory) ?>
                        </span>
                    </div>

                    <div class="rounded-md bg-surface border border-outline-variant p-4 flex flex-col gap-1">
                        <span class="text-xs text-on-surface-variant">Khối lượng</span>
                        <span class="font-semibold text-primary">500g</span>
                    </div>

                    <div class="rounded-md bg-surface border border-outline-variant p-4 flex flex-col gap-1">
                        <span class="text-xs text-on-surface-variant">Giá bán</span>
                        <span class="font-semibold text-primary">
                            <?= number_format($productPrice, 0, ',', '.') ?>₫
                        </span>
                    </div>

                </div>


                <div id="tab-brew" class="tab-panel hidden max-w-prose flex flex-col gap-3">

                    <h2 class="font-semibold text-primary text-lg">
                        Hướng dẫn sử dụng và bảo quản
                    </h2>

                    <p class="text-sm text-on-surface-variant leading-relaxed">
                        Bảo quản cà phê ở nơi khô ráo, thoáng mát, tránh ánh nắng trực tiếp.
                        Đóng kín túi sau khi sử dụng để giữ hương vị tốt nhất.
                    </p>

                </div>

            </div>

        </section>


        
<!-- PRODUCT COMMENTS -->
<section class="bg-surface-container-low border-y border-outline-variant">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <h2 class="font-semibold text-2xl text-primary mb-6">
            Bình luận sản phẩm
        </h2>

        <?php if (!empty($_SESSION['comment_message'])): ?>
            <div class="mb-5 p-3 rounded bg-success-container text-on-success-container text-sm">
                <?= htmlspecialchars($_SESSION['comment_message']) ?>
            </div>
            <?php unset($_SESSION['comment_message']); ?>
        <?php endif; ?>

        <!-- FORM BÌNH LUẬN -->
        <div class="bg-surface rounded-lg border border-outline-variant p-5 mb-8">

            <?php if (!empty($user)): ?>

                <form action="<?= BASE_URL . '?action=comments-store' ?>" method="POST">

                    <input type="hidden" name="product_id"
                           value="<?= (int) $productId ?>">

                    <label class="block font-semibold text-primary mb-3">
                        Chia sẻ cảm nhận của bạn
                    </label>

                    <textarea
                        name="content"
                        rows="4"
                        maxlength="2000"
                        required
                        placeholder="Bạn cảm thấy sản phẩm này như thế nào?"
                        class="w-full rounded border border-outline-variant p-3 text-sm focus:border-primary focus:ring-1 focus:ring-primary"
                    ></textarea>

                    <div class="flex justify-end mt-3">
                        <button
                            type="submit"
                            class="px-6 py-3 rounded bg-primary text-white text-sm font-semibold hover:opacity-90"
                        >
                            Gửi bình luận
                        </button>
                    </div>

                </form>

            <?php else: ?>

                <p class="text-sm text-on-surface-variant mb-3">
                    Bạn cần đăng nhập để bình luận sản phẩm.
                </p>

                <a
                    href="<?= BASE_URL . '?action=login' ?>"
                    class="inline-block px-5 py-2 rounded bg-primary text-white text-sm"
                >
                    Đăng nhập ngay
                </a>

            <?php endif; ?>

        </div>

        <!-- DANH SÁCH BÌNH LUẬN -->
        <div class="flex flex-col gap-5">

            <h3 class="font-semibold text-lg text-primary">
                Tất cả bình luận (<?= count($comments ?? []) ?>)
            </h3>

            <?php if (!empty($comments)): ?>

                <?php foreach ($comments as $comment): ?>

                    <div class="bg-surface rounded-lg border border-outline-variant p-5">

                        <div class="flex items-center justify-between flex-wrap gap-2 mb-3">

                            <span class="font-semibold text-primary">
                                <?= htmlspecialchars($comment['user_name']) ?>
                            </span>

                            <span class="text-xs text-on-surface-variant">
                                <?= date('d/m/Y H:i', strtotime($comment['created_at'])) ?>
                            </span>

                        </div>

                        <p class="text-sm text-on-surface-variant leading-relaxed whitespace-pre-line">
                            <?= htmlspecialchars($comment['content']) ?>
                        </p>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p class="text-sm text-on-surface-variant">
                    Chưa có bình luận nào. Hãy là người đầu tiên chia sẻ cảm nhận nhé!
                </p>

            <?php endif; ?>

        </div>

    </div>
</section>

        

        <!-- RELATED PRODUCTS -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

            <div class="flex items-center justify-between gap-4 mb-8">

                <h2 class="font-semibold text-2xl text-primary">
                    Sản phẩm liên quan
                </h2>

                <a href="<?= BASE_URL . '?action=products' ?>" class="text-sm text-primary hover:underline">
                    Xem tất cả
                </a>

            </div>


            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">

                <?php if (!empty($relatedProducts)): ?>

                    <?php foreach ($relatedProducts as $related): ?>

                        <?php
                        $relatedImage = !empty($related['image'])
                            ? BASE_ASSETS_UPLOADS . $related['image']
                            : 'https://placehold.co/600x450?text=Coffee';
                        ?>

                        <article class="h-full rounded-md bg-surface border border-outline-variant overflow-hidden flex flex-col justify-between">

                            <div>

                                <div class="aspect-[4/3] bg-surface-container overflow-hidden">

                                    <img
                                        src="<?= htmlspecialchars($relatedImage) ?>"
                                        alt="<?= htmlspecialchars($related['name']) ?>"
                                        class="w-full h-full object-cover"
                                    >

                                </div>

                                <div class="p-5 flex flex-col gap-1.5">

                                    <span class="text-xs text-on-surface-variant">
                                        <?= htmlspecialchars($related['category_name'] ?? '') ?> • 500g
                                    </span>

                                    <h3 class="font-semibold text-on-surface">
                                        <?= htmlspecialchars($related['name']) ?>
                                    </h3>

                                </div>

                            </div>

                            <footer class="px-5 pb-5 pt-2 flex items-center justify-between gap-3">

                                <span class="font-semibold text-lg text-primary">
                                    <?= number_format($related['price'], 0, ',', '.') ?>₫
                                </span>

                                <a
                                    href="<?= BASE_URL . '?action=products-show&id=' . (int) $related['id'] ?>"
                                    class="px-4 py-2 rounded bg-surface-container text-primary border border-outline-variant text-xs hover:border-primary"
                                >
                                    Xem chi tiết
                                </a>

                            </footer>

                        </article>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p class="text-sm text-on-surface-variant">
                        Chưa có sản phẩm liên quan.
                    </p>

                <?php endif; ?>

            </div>

        </section>

    </main>


    <!-- FOOTER -->
    <footer class="bg-primary text-white border-t border-outline-variant">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

            <div class="flex flex-col gap-3">

                <div class="flex items-center gap-2">

                    <span class="material-symbols-outlined text-2xl">coffee</span>

                    <span class="font-semibold">CÀ PHÊ NGUYÊN BẢN</span>

                </div>

                <p class="text-xs text-secondary leading-relaxed">
                    Xưởng rang cà phê đặc sản Việt Nam. Cam kết 100% hạt nguyên chất,
                    không hương liệu, giao nhanh toàn quốc.
                </p>

            </div>


            <div class="flex flex-col gap-2">

                <h3 class="font-semibold">Cửa hàng</h3>

                <a href="<?= BASE_URL ?>" class="text-xs text-secondary hover:underline">Trang chủ</a>

                <a href="<?= BASE_URL . '?action=products' ?>" class="text-xs text-secondary hover:underline">Danh sách sản phẩm</a>

                <a href="<?= BASE_URL . '?action=cart' ?>" class="text-xs text-secondary hover:underline">Giỏ hàng của bạn</a>

            </div>


            <div class="flex flex-col gap-2">

                <h3 class="font-semibold">Tài khoản</h3>

                <?php if (!empty($user)): ?>

                    <a href="<?= BASE_URL . '?action=logout' ?>" class="text-xs text-secondary hover:underline">Đăng xuất</a>

                <?php else: ?>

                    <a href="<?= BASE_URL . '?action=login' ?>" class="text-xs text-secondary hover:underline">Đăng nhập</a>

                    <a href="<?= BASE_URL . '?action=register' ?>" class="text-xs text-secondary hover:underline">Đăng ký thành viên</a>

                <?php endif; ?>

                <?php if (!empty($user) && ($user['role'] ?? '') === 'admin'): ?>

                    <a href="<?= BASE_URL . '?action=categories' ?>" class="text-xs text-secondary hover:underline">Khu vực quản trị</a>

                <?php endif; ?>

            </div>


            <div class="flex flex-col gap-2">

                <h3 class="font-semibold">Liên hệ</h3>

                <p class="text-xs text-secondary">128 Xuân Thủy, Cầu Giấy, Hà Nội</p>

                <p class="text-xs text-secondary">Hotline: 1900 6868</p>

                <p class="text-xs text-secondary">xinchao@caphenguyenban.vn</p>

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

    function toggleMobileMenu() {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    }


    // Đổi ảnh sản phẩm
    function setMainImage(btn) {

        const image = btn.querySelector('img');

        document.getElementById('main-product-img').src = image.src;

        document.querySelectorAll('.thumb-btn').forEach(button => {
            button.classList.remove('border-2', 'border-primary');
            button.classList.add('border', 'border-outline-variant');
        });

        btn.classList.remove('border', 'border-outline-variant');
        btn.classList.add('border-2', 'border-primary');

    }


    // Tăng giảm số lượng
    function stepQty(delta) {

        const input = document.getElementById('detail-qty');

        let current = parseInt(input.value) || 1;

        let next = current + delta;

        if (next < 1) {
            next = 1;
        }

        if (next > 99) {
            next = 99;
        }

        input.value = next;

    }


    // Chuyển tab
    function switchTab(tabId, btn) {

        document.querySelectorAll('.tab-panel').forEach(panel => {
            panel.classList.add('hidden');
        });

        document.getElementById(tabId).classList.remove('hidden');

        document.querySelectorAll('.tab-btn').forEach(button => {

            button.setAttribute('aria-selected', 'false');

            button.className = 'tab-btn px-4 py-2 rounded bg-surface text-on-surface border border-outline-variant text-xs hover:border-primary';

        });

        btn.setAttribute('aria-selected', 'true');

        btn.className = 'tab-btn px-4 py-2 rounded bg-primary text-white text-xs';

    }

</script>

</body>
</html>
