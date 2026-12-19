<section class="fashion-banner">

    <div class="banner-content">

        <h1>FASHION STORE</h1>

        <h2>Định hình phong cách riêng</h2>

        <p>Thời trang hiện đại dành cho bạn.</p>

        <a href="#products" class="banner-button">
            Khám phá ngay
        </a>

    </div>

    <div class="banner-image">

        <img src="<?= htmlspecialchars($baseUrl) ?>/public/images/banners/home-banner.jpg"
             alt="Thời trang Fashion Store">

    </div>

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
    <?php if (!empty($message)): ?>

        <p class="favorite-message" role="status">
            <?= htmlspecialchars($message) ?>
        </p>

    <?php endif; ?>

    <?php if (empty($products)): ?>

        <p>Chưa có sản phẩm trong danh mục này.</p>

    <?php endif; ?>

    <div class="product-grid">

        <?php foreach ($products as $product): ?>

            <div class="product-card">
                <?php
                $isFavorite = in_array(
                    (int) $product['ma_san_pham'],
                    $favoriteIds
                );
                ?>

                <form class="favorite-form"
                      method="POST"
                      action="<?= htmlspecialchars($baseUrl) ?>/app/controllers/customer/FavoriteController.php">

                    <input type="hidden"
                           name="ma_san_pham"
                           value="<?= (int) $product['ma_san_pham'] ?>">

                    <input type="hidden"
                           name="csrf_token"
                           value="<?= htmlspecialchars($favoriteToken) ?>">

                    <input type="hidden"
                           name="return_to"
                           value="home">

                    <input type="hidden"
                           name="category"
                           value="<?= (int) $categoryId ?>">

                    <?php if ($isFavorite): ?>
                    
                        <input type="hidden"
                               name="operation"
                               value="remove">
                    
                        <button type="submit"
                                class="favorite-button active"
                                title="Xóa khỏi yêu thích"
                                aria-label="Xóa khỏi yêu thích">
                            ♥
                        </button>
                    
                    <?php else: ?>
                    
                        <input type="hidden"
                               name="operation"
                               value="add">
                    
                        <button type="submit"
                                class="favorite-button"
                                title="Thêm vào yêu thích"
                                aria-label="Thêm vào yêu thích">
                            ♡
                        </button>
                    
                    <?php endif; ?>
                    
                </form>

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