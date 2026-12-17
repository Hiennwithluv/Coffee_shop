
<h2><?= htmlspecialchars($title) ?></h2>

<ul>
    <li>Mã danh mục: <?= htmlspecialchars((string) $category['id']) ?></li>
    <li>Tên danh mục: <?= htmlspecialchars($category['name']) ?></li>
    <li>Mô tả: <?= htmlspecialchars($category['description'] ?? '') ?></li>
</ul>

<a href="<?= BASE_URL . '?action=categories' ?>" class="btn btn-secondary">
    Quay lại
</a>
