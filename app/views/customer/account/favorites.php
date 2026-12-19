<?php

$productUrl = $baseUrl .
    '/app/controllers/customer/ProductController.php';

$favoriteUrl = $baseUrl .
    '/app/controllers/customer/FavoriteController.php';

?>

<section class="catalog-page">

    <h1>Sản phẩm yêu thích</h1>

    <?php if (!empty($message)): ?>

        <p class="message">
            <?= htmlspecialchars($message) ?>
        </p>

    <?php endif; ?>

    <?php if (empty($products)): ?>

        <div class="catalog-empty">

            <p>Bạn chưa có sản phẩm yêu thích.</p>

            <a href="<?= htmlspecialchars($productUrl) ?>">
                Tiếp tục mua sắm
            </a>

        </div>

    <?php else: ?>

        <p>Bạn có <?= count($products) ?> sản phẩm yêu thích.</p>

        <div class="catalog-grid">

            <?php foreach ($products as $product): ?>

                <article class="catalog-card">

                    <?php if (!empty($product['anh_dai_dien'])): ?>

                        <img src="<?= htmlspecialchars(
                            $baseUrl . '/public/' .
                            ltrim($product['anh_dai_dien'], '/')
                        ) ?>"
                        alt="<?= htmlspecialchars($product['ten_san_pham']) ?>">

                    <?php else: ?>

                        <div class="catalog-no-image">
                            Chưa có ảnh
                        </div>

                    <?php endif; ?>

                    <h3>
                        <?= htmlspecialchars($product['ten_san_pham']) ?>
                    </h3>

                    <p class="catalog-price">

                        <?= $product['gia_thap_nhat'] !== null
                            ? 'Từ ' . number_format(
                                $product['gia_thap_nhat'], 0, ',', '.'
                            ) . 'đ'
                            : 'Chưa có giá' ?>

                    </p>

                    <a class="catalog-detail-link"
                       href="<?= htmlspecialchars($productUrl) ?>?action=detail&id=<?= (int) $product['ma_san_pham'] ?>">

                        Xem chi tiết

                    </a>

                    <form method="POST"
                          action="<?= htmlspecialchars($favoriteUrl) ?>">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= htmlspecialchars($favoriteToken) ?>">

                        <input type="hidden"
                               name="operation"
                               value="remove">

                        <input type="hidden"
                               name="ma_san_pham"
                               value="<?= (int) $product['ma_san_pham'] ?>">

                        <button type="submit"
                                class="favorite-remove">
                            Xóa khỏi yêu thích
                        </button>

                    </form>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</section>