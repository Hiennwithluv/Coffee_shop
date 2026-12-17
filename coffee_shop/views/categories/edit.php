
<h2><?= htmlspecialchars($title) ?></h2>

<form action="<?= BASE_URL . '?action=categories-update&id=' . $category['id'] ?>"
      method="POST">

    <div class="mb-3">
        <label class="form-label">Tên danh mục:</label>

        <input
            type="text"
            name="name"
            class="form-control"
            value="<?= htmlspecialchars($category['name']) ?>"
            placeholder="Nhập tên danh mục"
            required
        >
    </div>

    <div class="mb-3">
        <label class="form-label">Mô tả:</label>

        <textarea
            name="description"
            rows="5"
            class="form-control"
            placeholder="Nhập mô tả danh mục"
        ><?= htmlspecialchars($category['description'] ?? '') ?></textarea>
    </div>

    <div class="mt-3">
        <button type="submit" class="btn btn-success">
            Cập nhật
        </button>

        <a href="<?= BASE_URL . '?action=categories' ?>"
           class="btn btn-secondary">
            Quay lại
        </a>
    </div>

</form>
