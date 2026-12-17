
<?php
$productId = (int) ($product['id'] ?? 0);
$currentCategoryId = (int) ($product['category_id'] ?? 0);

$currentName = htmlspecialchars(
    (string) ($product['name'] ?? ''),
    ENT_QUOTES,
    'UTF-8'
);

$currentPrice = htmlspecialchars(
    (string) ($product['price'] ?? ''),
    ENT_QUOTES,
    'UTF-8'
);

$currentDescription = htmlspecialchars(
    (string) ($product['description'] ?? ''),
    ENT_QUOTES,
    'UTF-8'
);

$currentImageRaw = trim((string) ($product['image'] ?? ''));

// Xác định đường dẫn ảnh hiện tại
$previewImgSrc = '';

if ($currentImageRaw !== '') {
    if (preg_match('/^https?:\/\//i', $currentImageRaw)) {
        $previewImgSrc = $currentImageRaw;
    } else {
        $cleanPath = ltrim($currentImageRaw, '/');
        $baseUrlSlash = rtrim((string) BASE_URL, '/') . '/';

        $previewImgSrc = (strpos($cleanPath, 'assets/') === 0)
            ? $baseUrlSlash . $cleanPath
            : $baseUrlSlash . 'assets/uploads/' . $cleanPath;
    }
}

$productUrl = BASE_URL . '?action=products';
$updateUrl = BASE_URL . '?action=products-update&id=' . $productId;
?>

<script src="https://cdn.tailwindcss.com"></script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

<script>
tailwind.config = {
    theme: {
        extend: {
            colors: {
                forest: '#013230',
                cream: '#F3EBDD',
                canvas: '#F8F6F1',
                ink: '#192B29',
                muted: '#6C7773',
                line: '#E4E7E2'
            },
            fontFamily: {
                sans: ['Inter', 'sans-serif']
            }
        }
    }
}
</script>

<style>
    .stitch-create,
    .stitch-create * {
        box-sizing: border-box;
    }

    .stitch-create {
        font-family: 'Inter', sans-serif;
        color: #192B29;
        background: #F8F6F1;
        min-height: 100vh;
    }

    .stitch-create .material-symbols-outlined {
        font-family: 'Material Symbols Outlined';
        font-weight: normal;
        font-style: normal;
        font-size: 22px;
        line-height: 1;
        display: inline-block;
        white-space: nowrap;
        direction: ltr;
        -webkit-font-smoothing: antialiased;
    }

    .stitch-create input,
    .stitch-create textarea,
    .stitch-create select {
        font-family: inherit;
    }

    .stitch-create input:focus,
    .stitch-create textarea:focus,
    .stitch-create select:focus {
        outline: none;
        border-color: #013230;
        box-shadow: 0 0 0 2px rgba(1, 50, 48, 0.08);
    }

    .stitch-create .nav-link {
        transition: all .2s ease;
    }

    .stitch-create .nav-link:hover {
        background: rgba(255,255,255,.10);
    }

    .stitch-create .upload-area {
        transition: all .2s ease;
    }

    .stitch-create .upload-area:hover {
        border-color: #013230;
        background: #F3EBDD;
    }
</style>

<div class="stitch-create flex min-h-screen w-full">

    <!-- SIDEBAR -->
    <aside class="hidden lg:flex w-[260px] shrink-0 bg-forest text-white flex-col justify-between min-h-screen">

        <div>

            <!-- BRAND -->
            <div class="px-6 pt-7 pb-8">
                <a href="<?= BASE_URL ?>" class="flex items-center gap-3 no-underline text-white">

                    <div class="w-11 h-11 rounded-xl bg-cream text-forest flex items-center justify-center">
                        <span class="material-symbols-outlined text-3xl">coffee</span>
                    </div>

                    <div>
                        <div class="font-extrabold tracking-wider text-lg">NGUYÊN BẢN</div>
                        <div class="text-[10px] text-white/60 tracking-[2px] uppercase mt-1">
                            Coffee Administration
                        </div>
                    </div>

                </a>
            </div>

            <!-- MENU -->
            <div class="px-4">

                <p class="text-[10px] uppercase tracking-[2px] text-white/45 font-bold px-3 mb-3">
                    Quản lý cửa hàng
                </p>

                <nav class="flex flex-col gap-1">

                    <a href="<?= BASE_URL . '?action=products' ?>"
                       class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg bg-cream text-forest font-semibold no-underline">

                        <span class="material-symbols-outlined">inventory_2</span>
                        <span class="text-sm">Sản phẩm</span>

                    </a>

                    <a href="<?= BASE_URL . '?action=categories' ?>"
                       class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg text-white/80 no-underline">

                        <span class="material-symbols-outlined">category</span>
                        <span class="text-sm">Danh mục</span>

                    </a>

                    <a href="<?= BASE_URL ?>"
                       class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg text-white/80 no-underline">

                        <span class="material-symbols-outlined">storefront</span>
                        <span class="text-sm">Cửa hàng</span>

                    </a>

                </nav>

            </div>

        </div>

        <!-- ADMIN ACCOUNT -->
        <div class="p-5 border-t border-white/15">

            <div class="flex items-center gap-3">

                <div class="w-10 h-10 rounded-full bg-cream/20 flex items-center justify-center">
                    <span class="material-symbols-outlined text-cream">person</span>
                </div>

                <div class="min-w-0">
                    <p class="text-sm font-semibold truncate">
                        <?= htmlspecialchars($_SESSION['user']['name'] ?? 'Quản trị viên', ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <p class="text-xs text-white/50 mt-1">Administrator</p>
                </div>

            </div>

        </div>

    </aside>


    <!-- MAIN -->
    <main class="flex-1 min-w-0">

        <!-- TOP HEADER -->
        <header class="h-[76px] bg-white border-b border-line flex items-center justify-between px-5 md:px-10 sticky top-0 z-20">

            <div class="flex items-center gap-3">

                <a href="<?= $productUrl ?>"
                   class="w-10 h-10 rounded-lg border border-line flex items-center justify-center text-forest hover:bg-cream no-underline">

                    <span class="material-symbols-outlined">arrow_back</span>

                </a>

                <div>
                    <p class="text-[11px] uppercase tracking-widest text-muted mb-1">
                        Quản lý sản phẩm
                    </p>

                    <h1 class="text-lg md:text-xl font-bold text-forest">
                        Cập nhật sản phẩm
                    </h1>
                </div>

            </div>


            <div class="flex items-center gap-2 md:gap-3">

                <a href="<?= $productUrl ?>"
                   class="hidden sm:inline-flex items-center justify-center px-5 py-2.5 rounded-lg border border-line text-sm font-semibold text-ink hover:bg-gray-50 no-underline">

                    Hủy

                </a>

                <button type="submit"
                        form="update-product-form"
                        class="inline-flex items-center gap-2 px-4 md:px-5 py-2.5 rounded-lg bg-forest text-white text-sm font-semibold hover:bg-[#024541]">

                    <span class="material-symbols-outlined text-lg">save</span>
                    <span>Lưu sản phẩm</span>

                </button>

            </div>

        </header>


        <!-- PAGE CONTENT -->
        <div class="max-w-[1200px] mx-auto px-5 md:px-10 py-8 md:py-10">

            <!-- PAGE INTRO -->
            <div class="mb-8">

                <h2 class="text-2xl md:text-3xl font-bold text-forest tracking-tight">
                    Cập nhật sản phẩm
                </h2>

                <p class="text-sm text-muted mt-2">
                    Chỉnh sửa thông tin bên dưới để cập nhật sản phẩm trong cửa hàng của bạn.
                </p>

            </div>


            <!-- PRODUCT FORM -->
            <form id="update-product-form"
                  action="<?= $updateUrl ?>"
                  method="POST"
                  enctype="multipart/form-data"
                  class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">


                <!-- LEFT: PRODUCT INFORMATION -->
                <section class="lg:col-span-7 bg-white rounded-xl border border-line overflow-hidden">

                    <div class="px-6 py-5 border-b border-line">

                        <div class="flex items-center gap-3">

                            <div class="w-10 h-10 rounded-lg bg-cream text-forest flex items-center justify-center">
                                <span class="material-symbols-outlined">edit_note</span>
                            </div>

                            <div>
                                <h3 class="font-bold text-base text-forest">
                                    Thông tin cơ bản
                                </h3>

                                <p class="text-xs text-muted mt-1">
                                    Thông tin hiển thị của sản phẩm
                                </p>
                            </div>

                        </div>

                    </div>


                    <div class="p-6 space-y-6">

                        <!-- CATEGORY -->
                        <div>

                            <label for="category_id"
                                   class="block text-sm font-semibold text-ink mb-2">

                                Danh mục sản phẩm
                                <span class="text-red-500">*</span>

                            </label>

                            <div class="relative">

                                <select name="category_id"
                                        id="category_id"
                                        required
                                        class="appearance-none w-full h-12 px-4 pr-11 rounded-lg border border-line bg-white text-sm text-ink">

                                    <option value="">Chọn danh mục sản phẩm</option>

                                    <?php foreach ($categories as $category): ?>

                                        <option value="<?= (int) $category['id'] ?>"
                                            <?= (int) $category['id'] === $currentCategoryId ? 'selected' : '' ?>>

                                            <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>

                                        </option>

                                    <?php endforeach; ?>

                                </select>

                                <span class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 text-muted pointer-events-none">
                                    expand_more
                                </span>

                            </div>

                        </div>


                        <!-- PRODUCT NAME -->
                        <div>

                            <label for="name"
                                   class="block text-sm font-semibold text-ink mb-2">

                                Tên sản phẩm
                                <span class="text-red-500">*</span>

                            </label>

                            <input type="text"
                                   name="name"
                                   id="name"
                                   maxlength="255"
                                   required
                                   value="<?= $currentName ?>"
                                   placeholder="Nhập tên sản phẩm..."
                                   class="w-full h-12 px-4 rounded-lg border border-line bg-white text-sm placeholder:text-gray-400">

                            <p class="text-xs text-muted mt-2">
                                Tên sản phẩm nên ngắn gọn và dễ nhận biết.
                            </p>

                        </div>


                        <!-- PRICE -->
                        <div>

                            <label for="price"
                                   class="block text-sm font-semibold text-ink mb-2">

                                Giá bán
                                <span class="text-red-500">*</span>

                            </label>

                            <div class="relative">

                                <input type="number"
                                       name="price"
                                       id="price"
                                       min="0"
                                       step="1000"
                                       required
                                       value="<?= $currentPrice ?>"
                                       placeholder="Ví dụ: 150000"
                                       class="w-full h-12 px-4 pr-16 rounded-lg border border-line bg-white text-sm placeholder:text-gray-400">

                                <span class="absolute right-4 top-1/2 -translate-y-1/2 text-sm font-semibold text-muted">
                                    VNĐ
                                </span>

                            </div>

                            <p class="text-xs text-muted mt-2">
                                Nhập giá bán của sản phẩm bằng Việt Nam đồng.
                            </p>

                        </div>


                        <!-- DESCRIPTION -->
                        <div>

                            <label for="description"
                                   class="block text-sm font-semibold text-ink mb-2">

                                Mô tả sản phẩm

                            </label>

                            <textarea name="description"
                                      id="description"
                                      rows="6"
                                      placeholder="Mô tả đặc điểm, hương vị và thông tin sản phẩm..."
                                      class="w-full p-4 rounded-lg border border-line bg-white text-sm leading-6 placeholder:text-gray-400 resize-y"><?= $currentDescription ?></textarea>

                            <p class="text-xs text-muted mt-2">
                                Cung cấp thông tin giúp khách hàng hiểu rõ hơn về sản phẩm.
                            </p>

                        </div>

                    </div>

                </section>


                <!-- RIGHT: IMAGE -->
                <section class="lg:col-span-5 bg-white rounded-xl border border-line overflow-hidden">

                    <div class="px-6 py-5 border-b border-line">

                        <div class="flex items-center gap-3">

                            <div class="w-10 h-10 rounded-lg bg-cream text-forest flex items-center justify-center">
                                <span class="material-symbols-outlined">image</span>
                            </div>

                            <div>
                                <h3 class="font-bold text-base text-forest">
                                    Hình ảnh sản phẩm
                                </h3>

                                <p class="text-xs text-muted mt-1">
                                    Xem ảnh hiện tại hoặc tải ảnh mới
                                </p>
                            </div>

                        </div>

                    </div>


                    <div class="p-6">

                        <!-- IMAGE PREVIEW -->
                        <div class="relative w-full aspect-[4/3] rounded-xl overflow-hidden bg-[#F5F3ED] border border-line flex items-center justify-center mb-5">

                            <?php if ($previewImgSrc !== ''): ?>

                                <img id="preview-img"
                                     src="<?= htmlspecialchars($previewImgSrc, ENT_QUOTES, 'UTF-8') ?>"
                                     alt="Ảnh sản phẩm hiện tại"
                                     class="absolute inset-0 w-full h-full object-cover">

                                <div id="image-placeholder"
                                     class="hidden flex-col items-center justify-center text-center px-5">

                                    <div class="w-16 h-16 rounded-full bg-cream flex items-center justify-center mb-4">
                                        <span class="material-symbols-outlined text-4xl text-forest">
                                            photo_camera
                                        </span>
                                    </div>

                                    <p class="text-sm font-semibold text-forest">
                                        Chưa có ảnh sản phẩm
                                    </p>

                                </div>

                            <?php else: ?>

                                <img id="preview-img"
                                     src=""
                                     alt="Ảnh xem trước sản phẩm"
                                     class="hidden absolute inset-0 w-full h-full object-cover">

                                <div id="image-placeholder"
                                     class="flex flex-col items-center justify-center text-center px-5">

                                    <div class="w-16 h-16 rounded-full bg-cream flex items-center justify-center mb-4">
                                        <span class="material-symbols-outlined text-4xl text-forest">
                                            photo_camera
                                        </span>
                                    </div>

                                    <p class="text-sm font-semibold text-forest">
                                        Chưa có ảnh sản phẩm
                                    </p>

                                    <p class="text-xs text-muted mt-2">
                                        Chọn ảnh mới để hiển thị tại đây.
                                    </p>

                                </div>

                            <?php endif; ?>

                        </div>


                        <!-- UPLOAD -->
                        <label for="image"
                               class="upload-area flex flex-col items-center justify-center w-full py-7 px-4 rounded-xl border-2 border-dashed border-[#D7DED8] cursor-pointer bg-[#FAFAF7]">

                            <div class="w-12 h-12 rounded-full bg-cream text-forest flex items-center justify-center mb-3">

                                <span class="material-symbols-outlined text-3xl">
                                    cloud_upload
                                </span>

                            </div>

                            <p class="text-sm font-semibold text-forest">
                                Nhấn để tải ảnh mới lên
                            </p>

                            <p class="text-xs text-muted mt-2">
                                Hỗ trợ JPG, JPEG, PNG, WEBP
                            </p>

                            <p class="text-xs text-muted mt-1">
                                Chọn ảnh từ thiết bị của bạn
                            </p>

                        </label>

                        <input type="file"
                               name="image"
                               id="image"
                               accept="image/jpeg,image/png,image/webp"
                               class="hidden">


                        <!-- FILE NAME -->
                        <div id="image-info"
                             class="hidden mt-4 p-3 rounded-lg bg-[#F5F7F3] border border-line">

                            <div class="flex items-center gap-2">

                                <span class="material-symbols-outlined text-forest">
                                    image
                                </span>

                                <p id="image-name"
                                   class="text-xs text-ink truncate flex-1"></p>

                                <button type="button"
                                        id="remove-image"
                                        class="text-muted hover:text-red-600">

                                    <span class="material-symbols-outlined text-lg">
                                        close
                                    </span>

                                </button>

                            </div>

                        </div>


                        <div class="mt-5 flex gap-2 items-start text-muted">

                            <span class="material-symbols-outlined text-lg">
                                info
                            </span>

                            <p class="text-xs leading-5">
                                Nếu không chọn ảnh mới, hệ thống sẽ giữ nguyên hình ảnh hiện tại của sản phẩm.
                            </p>

                        </div>

                    </div>

                </section>


            </form>

        </div>

    </main>

</div>


<!-- IMAGE PREVIEW SCRIPT -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const input = document.getElementById('image');
    const preview = document.getElementById('preview-img');
    const placeholder = document.getElementById('image-placeholder');
    const imageInfo = document.getElementById('image-info');
    const imageName = document.getElementById('image-name');
    const removeButton = document.getElementById('remove-image');

    // Lưu ảnh hiện tại để khôi phục nếu bỏ chọn ảnh mới
    const currentImage = preview.src;

    input.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) {
            return;
        }

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Vui lòng chọn ảnh JPG, JPEG, PNG hoặc WEBP.');
            this.value = '';
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            alert('Ảnh không được vượt quá 5MB.');
            this.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {

            preview.src = event.target.result;

            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');

            imageInfo.classList.remove('hidden');
            imageName.textContent = file.name;

        };

        reader.readAsDataURL(file);

    });


    // Bỏ ảnh mới đã chọn, quay lại ảnh hiện tại
    removeButton.addEventListener('click', function () {

        input.value = '';

        if (currentImage) {
            preview.src = currentImage;
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
        } else {
            preview.src = '';
            preview.classList.add('hidden');
            placeholder.classList.remove('hidden');
        }

        imageInfo.classList.add('hidden');

    });

});
</script>
