<?php
$totalProducts = count($products ?? []);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Quản lý sản phẩm — Admin Dashboard</title>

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
                        'error': '#BA1A1A',
                        'error-container': '#FFDAD6',
                        'success': '#234D4B',
                        'success-container': '#BFEBE7',
                    },

                    borderRadius: {
                        'sm': '4px',
                        'DEFAULT': '8px',
                        'md': '12px',
                        'lg': '16px',
                        'xl': '24px',
                        'full': '9999px',
                    },

                    spacing: {
                        'gutter-xs': '4px',
                        'gutter-sm': '8px',
                        'gutter-md': '16px',
                        'gutter-lg': '24px',
                        'gutter-xl': '32px',
                        'section': '48px',
                        'page-margin': '24px',
                    },

                    fontFamily: {
                        'display': ['"Inter"', 'sans-serif'],
                        'headline': ['"Inter"', 'sans-serif'],
                        'title': ['"Inter"', 'sans-serif'],
                        'body': ['"Inter"', 'sans-serif'],
                        'label': ['"Inter"', 'sans-serif'],
                    }
                }
            }
        };
    </script>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block"
        rel="stylesheet">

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

<body class="bg-surface-container-low text-on-surface font-body antialiased">

    <div class="min-h-screen flex flex-col lg:flex-row">

        <!-- Sidebar -->
        <aside class="hidden lg:flex lg:w-64 lg:shrink-0 min-h-screen bg-primary text-on-primary flex-col justify-between p-5 border-r border-outline-variant">

            <div class="flex flex-col gap-8">

                <a href="<?= BASE_URL ?>" class="flex items-center gap-3">

                    <div class="w-10 h-10 rounded bg-secondary text-on-secondary flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-xl">coffee</span>
                    </div>

                    <div class="flex flex-col">
                        <span class="font-semibold text-base">NGUYÊN BẢN</span>
                        <span class="text-xs text-secondary">Quản trị hệ thống</span>
                    </div>

                </a>

                <nav aria-label="Điều hướng quản trị" class="flex flex-col gap-1.5">

                    <a href="<?= BASE_URL . '?action=categories' ?>"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded text-secondary hover:bg-surface-container-high hover:text-on-secondary transition-colors">

                        <span class="material-symbols-outlined">category</span>
                        Quản lý danh mục

                    </a>

                    <a href="<?= BASE_URL . '?action=products' ?>"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded bg-secondary text-on-secondary font-semibold">

                        <span class="material-symbols-outlined">inventory_2</span>
                        Quản lý sản phẩm

                    </a>

                    <a href="<?= BASE_URL ?>"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded text-secondary hover:bg-surface-container-high hover:text-on-secondary transition-colors">

                        <span class="material-symbols-outlined">storefront</span>
                        Xem cửa hàng

                    </a>

                </nav>

            </div>

            <div class="pt-4 border-t border-outline flex items-center justify-between gap-2">

                <div class="flex flex-col">
                    <span class="font-semibold text-sm">
                        <?= htmlspecialchars($_SESSION['user']['name'] ?? 'Quản trị viên', ENT_QUOTES, 'UTF-8') ?>
                    </span>

                    <span class="text-xs text-secondary">Quản trị viên</span>
                </div>

                <a href="<?= BASE_URL . '?action=logout' ?>"
                    aria-label="Đăng xuất"
                    class="p-2 rounded text-secondary hover:bg-surface-container-high hover:text-on-secondary">

                    <span class="material-symbols-outlined">logout</span>

                </a>

            </div>

        </aside>

        <!-- Main -->
        <div class="flex-1 flex flex-col min-w-0">

            <header class="bg-surface border-b border-outline-variant px-4 sm:px-8 h-16 flex items-center justify-between gap-4">

                <div class="flex items-center gap-3">

                    <button
                        type="button"
                        onclick="document.getElementById('mobile-admin-nav').classList.toggle('hidden')"
                        aria-label="Mở menu quản trị"
                        class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded border border-outline-variant">

                        <span class="material-symbols-outlined">menu</span>

                    </button>

                    <h1 class="font-semibold text-base text-primary">
                        Quản lý sản phẩm
                    </h1>

                </div>

                <a href="<?= BASE_URL . '?action=products-create' ?>"
                    class="shrink-0 inline-flex items-center justify-center gap-1.5 px-3 sm:px-4 py-2 rounded bg-primary text-on-primary text-sm hover:opacity-90">

                    <span class="material-symbols-outlined">add</span>
                    Thêm sản phẩm

                </a>

            </header>

            <!-- Mobile Nav -->
            <div id="mobile-admin-nav" class="hidden lg:hidden bg-primary text-on-primary px-4 py-3 flex flex-col gap-2">

                <a href="<?= BASE_URL . '?action=categories' ?>" class="px-3 py-2 rounded text-secondary text-sm">
                    Quản lý danh mục
                </a>

                <a href="<?= BASE_URL . '?action=products' ?>" class="px-3 py-2 rounded bg-secondary text-on-secondary text-sm">
                    Quản lý sản phẩm
                </a>

                <a href="<?= BASE_URL ?>" class="px-3 py-2 rounded text-secondary text-sm">
                    Xem cửa hàng
                </a>

            </div>

            <main class="flex-1 p-4 sm:p-8 flex flex-col gap-6 max-w-6xl w-full mx-auto">

                <section class="rounded-md bg-surface border border-outline-variant overflow-hidden flex flex-col">

                    <!-- Search -->
                    <div class="p-4 sm:p-5 border-b border-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-3">

                        <div class="relative w-full sm:max-w-sm flex items-center">

                            <span class="material-symbols-outlined absolute left-3 text-on-surface-variant pointer-events-none">
                                search
                            </span>

                            <input
                                type="search"
                                oninput="searchProducts(this.value)"
                                placeholder="Tìm theo mã SP, tên hoặc danh mục..."
                                class="w-full rounded border border-outline bg-surface-container-low pl-10 pr-3.5 py-2 text-sm focus:border-primary focus:ring-1 focus:ring-primary">

                        </div>

                        <span id="prod-count-label" class="text-sm text-on-surface-variant">
                            Hiển thị <?= $totalProducts ?> sản phẩm
                        </span>

                    </div>

                    <!-- Product Table -->
                    <div class="w-full overflow-x-auto">

                        <table class="w-full text-left border-collapse">

                            <thead class="bg-surface-container-low border-b border-outline-variant">

                                <tr>
                                    <th class="px-4 py-3 text-xs text-on-surface-variant">Hình ảnh</th>
                                    <th class="px-4 py-3 text-xs text-on-surface-variant">Mã SP</th>
                                    <th class="px-4 py-3 text-xs text-on-surface-variant">Tên sản phẩm</th>
                                    <th class="px-4 py-3 text-xs text-on-surface-variant text-right">Giá bán</th>
                                    <th class="px-4 py-3 text-xs text-on-surface-variant text-right">Số lượng</th>
                                    <th class="px-4 py-3 text-xs text-on-surface-variant hidden md:table-cell">Danh mục</th>
                                    <th class="px-4 py-3 text-xs text-on-surface-variant text-right">Thao tác</th>
                                </tr>

                            </thead>

                            <tbody id="prod-tbody" class="divide-y divide-outline-variant">

                                <?php if (!empty($products)): ?>

                                    <?php foreach ($products as $product): ?>

                                        <?php
                                        $productId = (int) $product['id'];
                                        $productCode = 'SP-' . str_pad($productId, 3, '0', STR_PAD_LEFT);
                                        $productName = $product['name'] ?? '';
                                        $categoryName = $product['category_name'] ?? 'Chưa phân loại';
                                        ?>

                                        <tr data-product-row class="hover:bg-surface-container-low transition-colors">

                                            <!-- Hình ảnh -->
                                            <td class="px-4 py-3">

                                                <?php if (!empty($product['image'])): ?>

                                                    <img
                                                        src="<?= htmlspecialchars(BASE_ASSETS_UPLOADS . $product['image'], ENT_QUOTES, 'UTF-8') ?>"
                                                        alt="<?= htmlspecialchars($productName, ENT_QUOTES, 'UTF-8') ?>"
                                                        class="w-12 h-12 rounded object-cover border border-outline-variant">

                                                <?php else: ?>

                                                    <div class="w-12 h-12 rounded bg-surface-container text-on-surface-variant flex items-center justify-center border border-outline-variant">
                                                        <span class="material-symbols-outlined">coffee</span>
                                                    </div>

                                                <?php endif; ?>

                                            </td>

                                            <!-- Mã SP -->
                                            <td class="px-4 py-3 text-sm tabular-nums">
                                                <?= htmlspecialchars($productCode, ENT_QUOTES, 'UTF-8') ?>
                                            </td>

                                            <!-- Tên sản phẩm -->
                                            <td class="px-4 py-3 font-semibold text-sm text-primary">
                                                <?= htmlspecialchars($productName, ENT_QUOTES, 'UTF-8') ?>
                                            </td>

                                            <!-- Giá -->
                                            <td class="px-4 py-3 text-sm text-right tabular-nums whitespace-nowrap">
                                                <?= number_format((float) $product['price'], 0, ',', '.') ?>₫
                                            </td>

                                            <!-- Số lượng -->
                                            <td class="px-4 py-3 text-sm text-right">
                                                —
                                            </td>

                                            <!-- Danh mục -->
                                            <td class="px-4 py-3 hidden md:table-cell">

                                                <span class="px-2.5 py-1 rounded-full bg-surface-container text-on-secondary text-xs">
                                                    <?= htmlspecialchars($categoryName, ENT_QUOTES, 'UTF-8') ?>
                                                </span>

                                            </td>

                                            <!-- Thao tác -->
                                            <td class="px-4 py-3 text-right">

                                                <div class="inline-flex items-center gap-1">

                                                    <!-- NÚT XEM CHI TIẾT -->
                                                    <a
                                                        href="<?= BASE_URL . '?action=products-show&id=' . $productId ?>"
                                                        aria-label="Xem chi tiết sản phẩm"
                                                        title="Xem chi tiết"
                                                        class="w-9 h-9 rounded inline-flex items-center justify-center text-success hover:bg-success-container">

                                                        <span class="material-symbols-outlined">
                                                            visibility
                                                        </span>

                                                    </a>

                                                    <!-- NÚT SỬA -->
                                                    <a
                                                        href="<?= BASE_URL . '?action=products-edit&id=' . $productId ?>"
                                                        aria-label="Sửa sản phẩm"
                                                        title="Sửa sản phẩm"
                                                        class="w-9 h-9 rounded inline-flex items-center justify-center text-primary hover:bg-surface-container">

                                                        <span class="material-symbols-outlined">
                                                            edit
                                                        </span>

                                                    </a>

                                                    <!-- NÚT XÓA -->
                                                    <a
                                                        href="<?= BASE_URL . '?action=products-delete&id=' . $productId ?>"
                                                        onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này không?')"
                                                        aria-label="Xóa sản phẩm"
                                                        title="Xóa sản phẩm"
                                                        class="w-9 h-9 rounded inline-flex items-center justify-center text-error hover:bg-error-container">

                                                        <span class="material-symbols-outlined">
                                                            delete
                                                        </span>

                                                    </a>

                                                </div>

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="7" class="px-4 py-8 text-center text-sm text-on-surface-variant">
                                            Chưa có sản phẩm nào.
                                        </td>
                                    </tr>

                                <?php endif; ?>

                                <tr id="no-search-result" class="hidden">
                                    <td colspan="7" class="px-4 py-8 text-center text-sm text-on-surface-variant">
                                        Không tìm thấy sản phẩm phù hợp.
                                    </td>
                                </tr>

                            </tbody>

                        </table>

                    </div>

                </section>

            </main>

        </div>

    </div>

    <script>
        function searchProducts(q) {

            const term = q.trim().toLowerCase();

            const rows = document.querySelectorAll('#prod-tbody tr[data-product-row]');

            let visibleCount = 0;

            rows.forEach(row => {

                const text = row.textContent.toLowerCase();

                const matched = text.includes(term);

                row.classList.toggle('hidden', !matched);

                if (matched) {
                    visibleCount++;
                }

            });

            document.getElementById('prod-count-label').textContent =
                'Hiển thị ' + visibleCount + ' sản phẩm';

            const noResult = document.getElementById('no-search-result');

            if (rows.length > 0 && visibleCount === 0) {
                noResult.classList.remove('hidden');
            } else {
                noResult.classList.add('hidden');
            }

        }
    </script>

</body>
</html>