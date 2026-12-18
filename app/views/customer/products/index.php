<?php

$productUrl = $baseUrl . '/app/controllers/customer/ProductController.php';

$filterGroups = [
    'category' => ['label' => 'Danh mục', 'items' => $categories, 'id' => 'ma_danh_muc', 'name' => 'ten_danh_muc'],
    'brand' => ['label' => 'Thương hiệu', 'items' => $brands, 'id' => 'ma_thuong_hieu', 'name' => 'ten_thuong_hieu'],
    'size' => ['label' => 'Kích thước', 'items' => $sizes, 'id' => 'ma_kich_thuoc', 'name' => 'ten_kich_thuoc'],
    'color' => ['label' => 'Màu sắc', 'items' => $colors, 'id' => 'ma_mau_sac', 'name' => 'ten_mau_sac']
];

?>

<section class="catalog-page">

    <h1>Danh sách sản phẩm</h1>

    <div class="catalog-layout">

        <!-- Bo loc san pham -->
        <aside class="catalog-filter">

            <h2>Bộ lọc sản phẩm</h2>

            <form method="GET"
                  action="<?= htmlspecialchars($productUrl) ?>">

                <label for="keyword">Tìm kiếm</label>

                <input type="text"
                       id="keyword"
                       name="keyword"
                       placeholder="Nhập tên sản phẩm..."
                       value="<?= htmlspecialchars($filters['keyword']) ?>">

                <?php foreach ($filterGroups as $field => $group): ?>

                    <label for="<?= $field ?>">
                        <?= $group['label'] ?>
                    </label>

                    <select name="<?= $field ?>" id="<?= $field ?>">

                        <option value="">Tất cả</option>

                        <?php foreach ($group['items'] as $item): ?>

                            <option
                                value="<?= (int) $item[$group['id']] ?>"
                                <?= (string) $filters[$field] ===
                                    (string) $item[$group['id']]
                                    ? 'selected' : '' ?>>

                                <?= htmlspecialchars($item[$group['name']]) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                <?php endforeach; ?>

                <label for="min_price">Giá từ (VNĐ)</label>

                <input type="number"
                       id="min_price"
                       name="min_price"
                       min="0"
                       step="any"
                       placeholder="Giá thấp nhất"
                       value="<?= htmlspecialchars((string) $filters['min_price']) ?>">

                <label for="max_price">Giá đến (VNĐ)</label>

                <input type="number"
                       id="max_price"
                       name="max_price"
                       min="0"
                       step="any"
                       placeholder="Giá cao nhất"
                       value="<?= htmlspecialchars((string) $filters['max_price']) ?>">

                <button type="submit" class="catalog-submit">
                    Tìm kiếm và lọc
                </button>

                <a class="catalog-clear"
                   href="<?= htmlspecialchars($productUrl) ?>">
                    Xóa bộ lọc
                </a>

            </form>

        </aside>

        <!-- Danh sach san pham -->
        <div class="catalog-results">

            <?php if (!empty($filterError)): ?>

                <p class="catalog-error">
                    <?= htmlspecialchars($filterError) ?>
                </p>

            <?php else: ?>

                <p>Tìm thấy <?= count($products) ?> sản phẩm</p>

                <?php if (empty($products)): ?>

                    <div class="catalog-empty">
                        Không tìm thấy sản phẩm phù hợp.
                    </div>

                <?php else: ?>

                    <div class="catalog-grid">

                        <?php foreach ($products as $product): ?>

                            <article class="catalog-card">

                                <?php if (!empty($product['anh_dai_dien'])): ?>

                                    <img
                                        src="<?= htmlspecialchars(
                                            $baseUrl . '/public/' .
                                            ltrim($product['anh_dai_dien'], '/')
                                        ) ?>"
                                        alt="<?= htmlspecialchars($product['ten_san_pham']) ?>">

                                <?php else: ?>

                                    <div class="catalog-no-image">
                                        Chưa có ảnh
                                    </div>

                                <?php endif; ?>

                                <p class="catalog-category">
                                    <?= htmlspecialchars($product['ten_danh_muc']) ?>
                                </p>

                                <h3>
                                    <?= htmlspecialchars($product['ten_san_pham']) ?>
                                </h3>

                                <p class="catalog-price">
                                    Từ <?= number_format(
                                        $product['gia_thap_nhat'], 0, ',', '.'
                                    ) ?>đ
                                </p>
                                <a class="catalog-detail-link"
                                   href="<?= htmlspecialchars($productUrl) ?>?action=detail&id=<?= (int) $product['ma_san_pham'] ?>">
                                                                
                                    Xem chi tiết
                                                                
                                </a>
                            </article>

                        <?php endforeach; ?>

                    </div>

                <?php endif; ?>

            <?php endif; ?>

        </div>

    </div>

</section>