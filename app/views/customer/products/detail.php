<?php

$productUrl = $baseUrl . '/app/controllers/customer/ProductController.php';

?>

<section class="detail-page">

    <a href="<?= htmlspecialchars($productUrl) ?>">
        Quay lại danh sách sản phẩm
    </a>

    <?php if (!$product): ?>

        <h2>Không tìm thấy sản phẩm</h2>

    <?php else: ?>

        <?php

        // Tap hop hinh anh
        $photos = [];

        if (!empty($product['anh_dai_dien'])) {
            $photos[] = $product['anh_dai_dien'];
        }

        foreach ($images as $image) {
            if (!empty($image['duong_dan_anh'])) {
                $photos[] = $image['duong_dan_anh'];
            }
        }

        $photos = array_unique($photos);

        // Lay cac kich thuoc
        $sizeOptions = [];

        foreach ($variants as $variant) {
            $sizeOptions[$variant['ma_kich_thuoc']] =
                $variant['ten_kich_thuoc'];
        }

        // Tim gia nho nhat trong danh sach bien the
        $minPrice = null;
        foreach ($variants as $variant) {
            $price = (float) $variant['gia_hien_tai'];
            if ($minPrice === null || $price < $minPrice) {
                $minPrice = $price;
            }
        }

        ?>

        <div class="detail-layout">

            <!-- Hinh anh san pham -->
            <div class="detail-gallery">

                <?php if (!empty($photos)): ?>

                    <img id="main-product-image"
                         class="detail-main-image"
                         src="<?= htmlspecialchars(
                             $baseUrl . '/public/' .
                             ltrim(reset($photos), '/')
                         ) ?>"
                         alt="<?= htmlspecialchars($product['ten_san_pham']) ?>">

                    <div class="detail-thumbnails">

                        <?php foreach ($photos as $photo): ?>

                            <button type="button"
                                    class="detail-thumbnail">

                                <img src="<?= htmlspecialchars(
                                    $baseUrl . '/public/' .
                                    ltrim($photo, '/')
                                ) ?>" alt="Ảnh sản phẩm">

                            </button>

                        <?php endforeach; ?>

                    </div>

                <?php else: ?>

                    <div class="catalog-no-image">
                        Chưa có ảnh
                    </div>

                <?php endif; ?>

            </div>

            <!-- Thong tin san pham -->
            <div class="detail-info">

                <p>
                    <?= htmlspecialchars($product['ten_danh_muc']) ?>
                </p>

                <h1>
                    <?= htmlspecialchars($product['ten_san_pham']) ?>
                </h1>

                <p class="detail-price" id="detail-price">

                    <?= $minPrice !== null
                        ? 'Từ ' . number_format($minPrice, 0, ',', '.') . 'đ'
                        : 'Chưa có giá' ?>

                </p>

                <?php if (!empty($product['ten_thuong_hieu'])): ?>

                    <p>
                        Thương hiệu:
                        <?= htmlspecialchars($product['ten_thuong_hieu']) ?>
                    </p>

                <?php endif; ?>

                <label for="detail-size">Kích thước</label>

                <select id="detail-size" required>

                    <option value="">Chọn kích thước</option>

                    <?php foreach ($sizeOptions as $id => $name): ?>

                        <option value="<?= (int) $id ?>">
                            <?= htmlspecialchars($name) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

                <details class="size-guide">
                    <summary>Hướng dẫn chọn kích thước</summary>
                    <p>
                        Chọn kích thước phù hợp với số đo cơ thể.
                        Sản phẩm chưa có bảng số đo chi tiết.
                    </p>
                </details>

                <label for="detail-color">Màu sắc</label>

                <select id="detail-color" disabled>
                    <option value="">Chọn màu sắc</option>
                </select>

                <p id="detail-stock">
                    Vui lòng chọn kích thước và màu sắc.
                </p>

                <p id="detail-sku"></p>

                <input type="hidden"
                       name="ma_bien_the"
                       id="detail-variant">

                <label for="detail-quantity">Số lượng</label>

                <input type="number"
                       id="detail-quantity"
                       name="so_luong"
                       value="1"
                       min="1"
                       step="1"
                       disabled>

                <button type="button"
                        class="detail-add-cart"
                        disabled>
                    THÊM VÀO GIỎ HÀNG
                </button>

                <small>Chức năng giỏ hàng đang chờ kết nối.</small>
                <?php if (!empty($favoriteMessage)): ?>

                    <p class="favorite-message">
                        <?= htmlspecialchars($favoriteMessage) ?>
                    </p>

                <?php endif; ?>

                <?php if ($canFavorite): ?>

                    <form method="POST"
                          action="<?= htmlspecialchars($baseUrl) ?>/app/controllers/customer/FavoriteController.php">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= htmlspecialchars($favoriteToken) ?>">

                        <input type="hidden"
                               name="ma_san_pham"
                               value="<?= (int) $product['ma_san_pham'] ?>">

                        <input type="hidden"
                               name="operation"
                               value="<?= $isFavorite ? 'remove' : 'add' ?>">

                        <input type="hidden"
                               name="return_to"
                               value="detail">

                        <button type="submit" class="favorite-toggle">

                            <?= $isFavorite
                                ? '♥ Đã yêu thích - Bỏ yêu thích'
                                : '♡ Thêm vào yêu thích' ?>

                        </button>

                    </form>

                <?php elseif (empty($_SESSION['ma_nguoi_dung'])): ?>

                    <a class="catalog-detail-link"
                       href="<?= htmlspecialchars($baseUrl) ?>/app/controllers/AuthController.php?action=login">

                        Đăng nhập để yêu thích sản phẩm

                    </a>

                <?php endif; ?>

            </div>

        </div>

        <!-- Mo ta san pham -->
        <div class="detail-description">

            <h2>Thông tin sản phẩm</h2>

            <p>
                <strong>Chất liệu:</strong>
                <?= htmlspecialchars($product['chat_lieu'] ?? 'Chưa cập nhật') ?>
            </p>

            <p>
                <strong>Xuất xứ:</strong>
                <?= htmlspecialchars($product['xuat_xu'] ?? 'Chưa cập nhật') ?>
            </p>

            <h3>Mô tả sản phẩm</h3>

            <p>
                <?= nl2br(htmlspecialchars(
                    $product['mo_ta'] ?? 'Chưa cập nhật mô tả.'
                )) ?>
            </p>

        </div>
        <?php if (!empty($product)): ?>

<section class="review-section" id="reviews">

    <h2>Đánh giá sản phẩm</h2>

    <?php
        $reviewCount = count($reviews);

        $totalStars = 0;
        foreach ($reviews as $review) {
            $totalStars += (int) $review['so_sao'];
        }

        $averageStars = 0;
        if ($reviewCount > 0) {
            $averageStars = $totalStars / $reviewCount;
        }
    ?>

    <div class="review-summary">

        <strong>
            <?= number_format($averageStars, 1) ?>/5
        </strong>

        <span class="review-stars">
            <?= str_repeat('★', (int) round($averageStars)) ?>
            <?= str_repeat('☆', 5 - (int) round($averageStars)) ?>
        </span>

        <p><?= $reviewCount ?> lượt đánh giá</p>

    </div>

    <?php if (!empty($reviewMessage)): ?>

        <div class="review-message">
            <?= htmlspecialchars($reviewMessage) ?>
        </div>

    <?php endif; ?>

    <?php if (empty($reviews)): ?>

        <p>Chưa có đánh giá nào cho sản phẩm này.</p>

    <?php else: ?>

        <?php foreach ($reviews as $review): ?>

            <div class="review-item">

                <strong>
                    <?= htmlspecialchars($review['ho_ten']) ?>
                </strong>

                <div class="review-stars">
                    <?= str_repeat(
                        '★',
                        max(0, min(5, (int) $review['so_sao']))
                    ) ?>
                </div>

                <small>
                    <?= htmlspecialchars($review['ngay_tao']) ?>
                </small>

                <p>
                    <?= nl2br(htmlspecialchars($review['noi_dung'])) ?>
                </p>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

    <div class="review-form">

        <?php if (empty($_SESSION['ma_nguoi_dung'])): ?>

            <p>Vui lòng đăng nhập để đánh giá sản phẩm.</p>

            <a href="<?= htmlspecialchars($baseUrl) ?>/app/controllers/AuthController.php?action=login">
                Đăng nhập
            </a>

        <?php elseif ($hasReviewed): ?>

            <p>Bạn đã gửi đánh giá cho sản phẩm này.</p>

        <?php elseif ($canReview): ?>

            <h3>Viết đánh giá của bạn</h3>

            <form method="POST"
                  action="<?= htmlspecialchars($baseUrl) ?>/app/controllers/customer/ReviewController.php">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= htmlspecialchars($reviewToken) ?>">

                <input type="hidden"
                       name="ma_san_pham"
                       value="<?= (int) $product['ma_san_pham'] ?>">

                <label>Mức độ hài lòng</label>

                <select name="so_sao" required>

                    <option value="">Chọn số sao</option>
                    <option value="5">5 sao - Rất hài lòng</option>
                    <option value="4">4 sao - Hài lòng</option>
                    <option value="3">3 sao - Bình thường</option>
                    <option value="2">2 sao - Không hài lòng</option>
                    <option value="1">1 sao - Rất không hài lòng</option>

                </select>

                <label>Nội dung đánh giá</label>

                <textarea name="noi_dung"
                          rows="5"
                          maxlength="1000"
                          placeholder="Nhập đánh giá của bạn..."
                          required></textarea>

                <button type="submit">
                    Gửi đánh giá
                </button>

            </form>

        <?php else: ?>

            <p>Bạn chỉ được đánh giá sản phẩm sau khi nhận hàng thành công.</p>

        <?php endif; ?>

    </div>

</section>

<?php endif; ?>

        <script>

            // Chuyen mang PHP thanh du lieu JavaScript
            const variants = <?= json_encode(
                $variants,
                JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS |
                JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE
            ) ?>;

            const sizeSelect = document.getElementById('detail-size');
            const colorSelect = document.getElementById('detail-color');
            const priceElement = document.getElementById('detail-price');
            const stockElement = document.getElementById('detail-stock');
            const skuElement = document.getElementById('detail-sku');
            const quantity = document.getElementById('detail-quantity');
            const variantInput = document.getElementById('detail-variant');
            const originalPrice = priceElement.textContent.trim();

            // Tim bien the theo kich thuoc va mau da chon
            function updateVariant() {
                let variant = null;

                for (let i = 0; i < variants.length; i++) {
                    if (String(variants[i].ma_kich_thuoc) === sizeSelect.value &&
                        String(variants[i].ma_mau_sac) === colorSelect.value) {
                        variant = variants[i];
                        break;
                    }
                }

                if (variant === null) {
                    priceElement.textContent = originalPrice;
                    stockElement.textContent = 'Vui lòng chọn kích thước và màu sắc.';
                    skuElement.textContent = '';
                    variantInput.value = '';
                    quantity.disabled = true;
                    quantity.removeAttribute('max');
                    return;
                }

                priceElement.textContent =
                    Number(variant.gia_hien_tai).toLocaleString('vi-VN') + 'đ';
                skuElement.textContent = 'SKU: ' + variant.ma_sku;
                variantInput.value = variant.ma_bien_the;

                const stock = Number(variant.ton_kha_dung);

                if (stock > 0) {
                    stockElement.textContent = 'Tồn khả dụng: ' + stock;
                    quantity.disabled = false;
                    quantity.max = stock;
                    checkQuantity();
                } else {
                    stockElement.textContent = 'Hết hàng';
                    quantity.disabled = true;
                    quantity.removeAttribute('max');
                }
            }

            // Khi chon size, chi hien thi mau cua size do
            sizeSelect.addEventListener('change', function () {
                colorSelect.innerHTML = '<option value="">Chọn màu sắc</option>';
                const colorIds = [];

                for (let i = 0; i < variants.length; i++) {
                    const item = variants[i];
                    const colorId = String(item.ma_mau_sac);

                    if (String(item.ma_kich_thuoc) === sizeSelect.value &&
                        colorIds.indexOf(colorId) === -1) {
                        const option = document.createElement('option');
                        option.value = colorId;
                        option.textContent = item.ten_mau_sac;
                        colorSelect.appendChild(option);
                        colorIds.push(colorId);
                    }
                }

                colorSelect.disabled = colorIds.length === 0;
                quantity.value = 1;
                updateVariant();
            });

            colorSelect.addEventListener('change', function () {
                quantity.value = 1;
                updateVariant();
            });

            // So luong phai la so nguyen tu 1 den ton kha dung
            function checkQuantity() {
                if (quantity.disabled) {
                    return;
                }

                let value = Math.floor(Number(quantity.value));
                const stock = Number(quantity.max);

                if (!Number.isFinite(value) || value < 1) {
                    value = 1;
                }
                if (value > stock) {
                    value = stock;
                }
                quantity.value = value;
            }

            quantity.addEventListener('change', checkQuantity);

            // Bam anh nho de thay doi anh chinh
            const thumbnails = document.querySelectorAll('.detail-thumbnail');
            const mainImage = document.getElementById('main-product-image');

            for (let i = 0; i < thumbnails.length; i++) {
                thumbnails[i].addEventListener('click', function () {
                    mainImage.src = this.querySelector('img').src;
                });
            }

        </script>

    <?php endif; ?>

</section>