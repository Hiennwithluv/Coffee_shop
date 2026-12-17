
<?php
$isProductFormPage = isset($view) && in_array($view, [
    'products/create',
    'products/edit'
], true);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($title ?? 'Coffee Shop') ?></title>

    <?php if (!$isProductFormPage): ?>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?php endif; ?>
</head>

<body>

    <?php if (!$isProductFormPage): ?>

        <nav class="navbar navbar-expand-md bg-light">
            <div class="container">

                <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>">
                    COFFEE SHOP
                </a>

                <button class="navbar-toggler" type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#navbarMenu">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarMenu">
                    <ul class="navbar-nav ms-auto">

                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>">
                                Trang chủ
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL . '?action=categories' ?>">
                                Quản lý danh mục
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL . '?action=products' ?>">
                                Quản lý sản phẩm
                            </a>
                        </li>

                    </ul>
                </div>

            </div>
        </nav>

        <div class="container mt-4">

            <h1 class="mb-4">
                <?= htmlspecialchars($title ?? 'Coffee Shop') ?>
            </h1>

    <?php endif; ?>

    <?php
    if (isset($view)) {
        require_once PATH_VIEW . $view . '.php';
    }
    ?>

    <?php if (!$isProductFormPage): ?>
        </div>
    <?php endif; ?>

</body>
</html>
