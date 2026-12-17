
<?php
$user = $_SESSION['user'] ?? null;
$categories = $categories ?? [];
$totalCategories = count($categories);

function categoryEscape($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý danh mục — Nguyên Bản</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary': '#013230',
                        'secondary': '#F3EBDD',
                        'surface': '#FCFCFB',
                        'surface-container-low': '#F8F0E2',
                        'surface-container': '#F3EBDD',
                        'outline': '#717978',
                        'outline-variant': '#DCE4E3',
                        'on-surface-variant': '#404847',
                        'error': '#BA1A1A',
                    },
                    fontFamily: {
                        display: ['Inter', 'sans-serif'],
                        headline: ['Inter', 'sans-serif'],
                        title: ['Inter', 'sans-serif'],
                        body: ['Inter', 'sans-serif'],
                        label: ['Inter', 'sans-serif'],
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
            width: 1em;
            height: 1em;
            line-height: 1 !important;
            overflow: hidden;
            white-space: nowrap;
            vertical-align: middle;
        }
    </style>
</head>

<body class="bg-surface-container-low text-[#1A1C1C] font-body antialiased">

<div class="min-h-screen flex flex-col lg:flex-row">

    <!-- Sidebar -->
    <aside class="hidden lg:flex lg:w-64 lg:shrink-0 min-h-screen bg-primary text-white flex-col justify-between p-5 border-r border-outline-variant">

        <div class="flex flex-col gap-8">

            <a href="<?= BASE_URL ?>" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded bg-secondary text-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-2xl">coffee</span>
                </div>

                <div class="flex flex-col">
                    <span class="font-semibold text-base">NGUYÊN BẢN</span>
                    <span class="text-xs text-secondary">Quản trị hệ thống</span>
                </div>
            </a>

            <nav class="flex flex-col gap-1.5">

                <a href="<?= BASE_URL . '?action=categories' ?>"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded bg-secondary text-primary font-semibold text-sm">
                    <span class="material-symbols-outlined">category</span>
                    Quản lý danh mục
                </a>

                <a href="<?= BASE_URL . '?action=products' ?>"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded text-secondary hover:bg-[#E9E2D4] hover:text-primary transition text-sm">
                    <span class="material-symbols-outlined">inventory_2</span>
                    Quản lý sản phẩm
                </a>

                <a href="<?= BASE_URL ?>"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded text-secondary hover:bg-[#E9E2D4] hover:text-primary transition text-sm">
                    <span class="material-symbols-outlined">storefront</span>
                    Xem cửa hàng
                </a>

            </nav>
        </div>

        <div class="pt-4 border-t border-outline flex items-center justify-between gap-2">

            <div class="flex flex-col">
                <span class="font-semibold text-sm">
                    <?= categoryEscape($user['name'] ?? 'Admin') ?>
                </span>
                <span class="text-xs text-secondary">Quản trị viên</span>
            </div>

            <a href="<?= BASE_URL . '?action=logout' ?>"
               aria-label="Đăng xuất"
               class="p-2 rounded text-secondary hover:bg-[#E9E2D4] hover:text-primary">
                <span class="material-symbols-outlined">logout</span>
            </a>

        </div>
    </aside>


    <!-- Main Workspace -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- Header -->
        <header class="bg-surface border-b border-outline-variant px-4 sm:px-8 h-16 flex items-center justify-between gap-4">

            <div class="flex items-center gap-3">

                <button type="button"
                        onclick="document.getElementById('mobile-admin-nav').classList.toggle('hidden')"
                        aria-label="Mở menu quản trị"
                        class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded border border-outline-variant">
                    <span class="material-symbols-outlined">menu</span>
                </button>

                <h1 class="font-semibold text-base text-primary">
                    Quản lý danh mục
                </h1>

            </div>

            <button type="button"
                    onclick="openCategoryModal()"
                    class="shrink-0 inline-flex items-center justify-center gap-1.5 px-3 sm:px-4 py-2 rounded bg-primary text-white text-xs sm:text-sm font-semibold hover:opacity-90 transition">

                <span class="material-symbols-outlined">add</span>
                Thêm danh mục

            </button>

        </header>


        <!-- Mobile Navigation -->
        <div id="mobile-admin-nav"
             class="hidden lg:hidden bg-primary text-white px-4 py-3 flex flex-col gap-2">

            <a href="<?= BASE_URL . '?action=categories' ?>"
               class="px-3 py-2 rounded bg-secondary text-primary text-sm font-semibold">
                Quản lý danh mục
            </a>

            <a href="<?= BASE_URL . '?action=products' ?>"
               class="px-3 py-2 rounded text-secondary text-sm">
                Quản lý sản phẩm
            </a>

            <a href="<?= BASE_URL ?>"
               class="px-3 py-2 rounded text-secondary text-sm">
                Xem cửa hàng
            </a>

            <a href="<?= BASE_URL . '?action=logout' ?>"
               class="px-3 py-2 rounded text-secondary text-sm">
                Đăng xuất
            </a>

        </div>


        <!-- Content -->
        <main class="flex-1 p-4 sm:p-8 flex flex-col gap-6 max-w-6xl w-full mx-auto">

            <!-- Summary -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                <article class="rounded-md bg-surface border border-outline-variant p-5 flex flex-col gap-1">
                    <span class="text-xs font-medium text-on-surface-variant">
                        Tổng số danh mục
                    </span>

                    <span id="stat-total-cat" class="text-2xl font-semibold text-primary">
                        <?= $totalCategories ?>
                    </span>
                </article>

                <article class="rounded-md bg-surface border border-outline-variant p-5 flex flex-col gap-1">
                    <span class="text-xs font-medium text-on-surface-variant">
                        Đang hiển thị
                    </span>

                    <span class="text-2xl font-semibold text-primary">
                        <?= $totalCategories ?>
                    </span>
                </article>

                <article class="rounded-md bg-surface border border-outline-variant p-5 flex flex-col gap-1">
                    <span class="text-xs font-medium text-on-surface-variant">
                        Tổng sản phẩm liên kết
                    </span>

                    <span class="text-2xl font-semibold text-primary">
                        —
                    </span>
                </article>

            </div>


            <!-- Search and Table -->
            <section class="rounded-md bg-surface border border-outline-variant overflow-hidden flex flex-col">

                <div class="p-4 sm:p-5 border-b border-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-3">

                    <div class="relative w-full sm:max-w-sm flex items-center">

                        <span class="material-symbols-outlined absolute left-3 text-on-surface-variant pointer-events-none">
                            search
                        </span>

                        <input id="cat-search"
                               type="search"
                               oninput="searchCategories(this.value)"
                               placeholder="Tìm theo mã hoặc tên danh mục..."
                               class="w-full rounded border border-outline bg-surface-container-low pl-10 pr-3.5 py-2 text-sm focus:border-primary focus:ring-1 focus:ring-primary">

                    </div>

                    <span class="text-xs text-on-surface-variant">
                        Nhấn Sửa hoặc Xóa để cập nhật danh mục
                    </span>

                </div>


                <!-- Table -->
                <div class="w-full overflow-x-auto">

                    <table class="w-full text-left border-collapse">

                        <thead class="bg-surface-container-low border-b border-outline-variant">

                            <tr>
                                <th class="px-4 py-3 text-xs font-semibold text-on-surface-variant">
                                    Mã DM
                                </th>

                                <th class="px-4 py-3 text-xs font-semibold text-on-surface-variant">
                                    Tên danh mục
                                </th>

                                <th class="px-4 py-3 text-xs font-semibold text-on-surface-variant hidden md:table-cell">
                                    Mô tả ngắn
                                </th>

                                <th class="px-4 py-3 text-xs font-semibold text-on-surface-variant text-right">
                                    Sản phẩm
                                </th>

                                <th class="px-4 py-3 text-xs font-semibold text-on-surface-variant text-right">
                                    Thao tác
                                </th>
                            </tr>

                        </thead>


                        <tbody id="cat-tbody" class="divide-y divide-outline-variant">

                            <?php if (!empty($categories)): ?>

                                <?php foreach ($categories as $category): ?>

                                    <tr class="hover:bg-surface-container-low transition-colors"
                                        data-id="<?= (int) $category['id'] ?>"
                                        data-name="<?= categoryEscape($category['name']) ?>"
                                        data-description="<?= categoryEscape($category['description'] ?? '') ?>">

                                        <td class="px-4 py-3.5 text-sm tabular-nums">
                                            DM-<?= str_pad($category['id'], 2, '0', STR_PAD_LEFT) ?>
                                        </td>

                                        <td class="px-4 py-3.5 font-semibold text-primary text-sm">
                                            <?= categoryEscape($category['name']) ?>
                                        </td>

                                        <td class="px-4 py-3.5 text-xs text-on-surface-variant hidden md:table-cell">
                                            <?= categoryEscape($category['description'] ?? '') ?>
                                        </td>

                                        <td class="px-4 py-3.5 text-sm text-right tabular-nums">
                                            —
                                        </td>

                                        <td class="px-4 py-3.5 text-right">

                                            <div class="inline-flex items-center gap-1">

                                                <button type="button"
                                                        onclick="editCategory(this)"
                                                        aria-label="Sửa danh mục"
                                                        class="w-8 h-8 rounded inline-flex items-center justify-center text-primary hover:bg-surface-container">

                                                    <span class="material-symbols-outlined text-lg">edit</span>

                                                </button>

                                                <a href="<?= BASE_URL . '?action=categories-delete&id=' . $category['id'] ?>"
                                                   onclick="return confirm('Xác nhận xóa danh mục?')"
                                                   aria-label="Xóa danh mục"
                                                   class="w-8 h-8 rounded inline-flex items-center justify-center text-error hover:bg-red-100">

                                                    <span class="material-symbols-outlined text-lg">delete</span>

                                                </a>

                                            </div>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="5" class="px-4 py-10 text-center text-sm text-on-surface-variant">
                                        Chưa có danh mục nào.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </section>

        </main>

    </div>

</div>


<!-- Add / Edit Modal -->
<div id="cat-modal"
     class="hidden fixed inset-0 z-50 bg-[#1A1C1C]/40 items-center justify-center p-4">

    <div class="w-full max-w-md rounded-lg bg-surface border border-outline-variant p-6 flex flex-col gap-4">

        <div class="flex items-center justify-between">

            <h2 id="cat-modal-title" class="text-xl font-semibold text-primary">
                Thêm danh mục mới
            </h2>

            <button type="button"
                    onclick="closeCategoryModal()"
                    aria-label="Đóng"
                    class="w-8 h-8 rounded inline-flex items-center justify-center text-on-surface-variant hover:bg-surface-container-low">

                <span class="material-symbols-outlined">close</span>

            </button>

        </div>


        <form id="category-form"
              action="<?= BASE_URL . '?action=categories-store' ?>"
              method="POST"
              class="flex flex-col gap-4">

            <label class="flex flex-col gap-1.5">

                <span class="text-xs font-semibold text-on-surface">
                    Mã danh mục
                </span>

                <input id="cat-code-input"
                       type="text"
                       value="Tự động tạo sau khi lưu"
                       readonly
                       class="w-full rounded border border-outline-variant bg-surface-container-low px-3.5 py-2 text-sm text-on-surface-variant">

            </label>


            <label class="flex flex-col gap-1.5">

                <span class="text-xs font-semibold text-on-surface">
                    Tên danh mục
                </span>

                <input id="cat-name-input"
                       type="text"
                       name="name"
                       required
                       maxlength="255"
                       placeholder="Cà phê đặc sản Single Origin"
                       class="w-full rounded border border-outline bg-surface px-3.5 py-2 text-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">

            </label>


            <label class="flex flex-col gap-1.5">

                <span class="text-xs font-semibold text-on-surface">
                    Mô tả ngắn
                </span>

                <input id="cat-desc-input"
                       type="text"
                       name="description"
                       placeholder="Hương vị nguyên bản từng vùng trồng"
                       class="w-full rounded border border-outline bg-surface px-3.5 py-2 text-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">

            </label>


            <div class="flex items-center justify-end gap-2 pt-2">

                <button type="button"
                        onclick="closeCategoryModal()"
                        class="px-4 py-2 rounded border border-outline-variant text-sm font-semibold text-on-surface">
                    Hủy
                </button>

                <button type="submit"
                        class="px-4 py-2 rounded bg-primary text-white text-sm font-semibold hover:opacity-90">
                    Lưu danh mục
                </button>

            </div>

        </form>

    </div>

</div>


<script>
    const modal = document.getElementById('cat-modal');
    const categoryForm = document.getElementById('category-form');

    function openCategoryModal() {
        document.getElementById('cat-modal-title').textContent = 'Thêm danh mục mới';

        categoryForm.action = '<?= BASE_URL . '?action=categories-store' ?>';

        document.getElementById('cat-code-input').value = 'Tự động tạo sau khi lưu';
        document.getElementById('cat-name-input').value = '';
        document.getElementById('cat-desc-input').value = '';

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeCategoryModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function editCategory(btn) {
        const row = btn.closest('tr');

        const id = row.dataset.id;
        const name = row.dataset.name;
        const description = row.dataset.description;

        document.getElementById('cat-modal-title').textContent = 'Chỉnh sửa danh mục';

        categoryForm.action = '<?= BASE_URL . '?action=categories-update&id=' ?>' + id;

        document.getElementById('cat-code-input').value =
            'DM-' + String(id).padStart(2, '0');

        document.getElementById('cat-name-input').value = name;
        document.getElementById('cat-desc-input').value = description;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function searchCategories(value) {
        const term = value.trim().toLowerCase();

        document.querySelectorAll('#cat-tbody tr[data-id]').forEach(row => {
            const id = row.dataset.id;
            const name = row.dataset.name.toLowerCase();
            const code = 'dm-' + String(id).padStart(2, '0');
            const description = row.dataset.description.toLowerCase();

            const matched =
                code.includes(term) ||
                name.includes(term) ||
                description.includes(term);

            row.classList.toggle('hidden', !matched);
        });
    }

    modal.addEventListener('click', function(event) {
        if (event.target === modal) {
            closeCategoryModal();
        }
    });
</script>

</body>
</html>
