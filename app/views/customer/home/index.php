<section class="banner">

    <h1>FASHION STORE</h1>

    <p>Thời trang dành cho phong cách của bạn</p>

</section>

<section class="home-section">

    <h2>Danh mục sản phẩm</h2>

    <div class="category-list">

        <a href="HomeController.php#products"
           class="category-item">
            Tất cả
        </a>

        <?php foreach ($categories as $category): ?>

            <a class="category-item"
                href="HomeController.php?category=<?= (int) $category['ma_danh_muc'] ?>#products">

                <?= htmlspecialchars(
                    $category['ten_danh_muc']
                ) ?>

            </a>

        <?php endforeach; ?>

    </div>

</section>

<section class="home-section" id="products">

    <h2>Sản phẩm</h2>

    <?php if (empty($products)): ?>

        <p>Chưa có sản phẩm trong danh mục này.</p>

    <?php endif; ?>

    <div class="product-grid">

        <?php foreach ($products as $product): ?>

            <div class="product-card">

                <?php if (!empty($product['anh_dai_dien'])): ?>

                    <?php
                    $image = $product['anh_dai_dien'];

                    if (preg_match('/^https?:\/\//i', $image)) {
                        $imageUrl = $image;
                    } elseif (strpos($image, '/') === 0) {
                        $imageUrl = $image;
                    } elseif (strpos($image, 'public/') === 0) {
                        $imageUrl = $baseUrl . '/' . $image;
                    } else {
                        $imageUrl = $baseUrl . '/public/' . $image;
                    }
                    ?>

                    <img class="product-image"
                         src="<?= htmlspecialchars($imageUrl) ?>"
                         alt="<?= htmlspecialchars(
                             $product['ten_san_pham']
                         ) ?>"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">

                    <div class="product-placeholder"
                         style="display:none">
                        Chưa có ảnh
                    </div>

                <?php else: ?>

                    <div class="product-placeholder">
                        Chưa có ảnh
                    </div>

                <?php endif; ?>

                <h3>
                    <?= htmlspecialchars(
                        $product['ten_san_pham']
                    ) ?>
                </h3>

                <?php if ($product['gia_hien_thi'] !== null): ?>

                    <p class="price">
                        Từ <?= number_format(
                            $product['gia_hien_thi'], 0, ',', '.'
                        ) ?>đ
                    </p>

                <?php else: ?>

                    <p>Chưa có giá</p>

                <?php endif; ?>

            </div>

        <?php endforeach; ?>

    </div>

</section>