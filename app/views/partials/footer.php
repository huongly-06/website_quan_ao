<footer class="footer store-footer">

    <div class="footer-content">

        <div class="footer-column">

            <h3>FASHION STORE</h3>

            <p>
                Thời trang hiện đại,
                phù hợp với phong cách của bạn.
            </p>

        </div>

        <div class="footer-column">

            <h3>Mua sắm</h3>

            <a href="<?= htmlspecialchars($baseUrl) ?>/app/controllers/customer/HomeController.php">
                Trang chủ
            </a>

            <a href="<?= htmlspecialchars($baseUrl) ?>/app/controllers/customer/ProductController.php">
                Sản phẩm
            </a>

        </div>

        <div class="footer-column">

            <h3>Tài khoản</h3>

            <?php if (empty($_SESSION['ma_nguoi_dung'])): ?>

                <a href="<?= htmlspecialchars($baseUrl) ?>/app/controllers/AuthController.php?action=login">
                    Đăng nhập
                </a>

                <a href="<?= htmlspecialchars($baseUrl) ?>/app/controllers/AuthController.php?action=register">
                    Đăng ký
                </a>

            <?php endif; ?>

            <a href="<?= htmlspecialchars($baseUrl) ?>/app/controllers/customer/FavoriteController.php">
                Sản phẩm yêu thích
            </a>

        </div>

        <div class="footer-column">

            <h3>Liên hệ</h3>

            <p>Email: fashionstore.support@gmail.com</p>

            

        </div>

    </div>

    <div class="footer-bottom">

        <p>
            &copy; <?= date('Y') ?> Fashion Store
        </p>

    </div>

</footer>