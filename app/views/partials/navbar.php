<header class="header">

    <a class="logo"
       href="<?= $baseUrl ?>/public/index.php">
        FASHION
    </a>

    <nav>

        <a href="<?= $baseUrl ?>/public/index.php">
            Trang chủ
        </a>
        <a href="<?= htmlspecialchars($baseUrl) ?>/app/controllers/customer/ProductController.php">
            Sản phẩm
        </a>

        <?php if (!empty($_SESSION['ma_nguoi_dung'])): ?>

            <a href="<?= $baseUrl ?>/app/controllers/customer/AccountController.php">
                Xin chào,
                <?= htmlspecialchars($_SESSION['ho_ten']) ?>
            </a>

            <a href="<?= $baseUrl ?>/app/controllers/customer/AccountController.php?action=addresses">
                Địa chỉ nhận hàng
            </a>
            <a href="<?= htmlspecialchars($baseUrl) ?>/app/controllers/customer/FavoriteController.php">
                Yêu thích
            </a>

            <a href="<?= $baseUrl ?>/app/controllers/AuthController.php?action=logout">
                Đăng xuất
            </a>

        <?php else: ?>

            <a href="<?= $baseUrl ?>/app/controllers/AuthController.php?action=login">
                Đăng nhập
            </a>

            <a href="<?= $baseUrl ?>/app/controllers/AuthController.php?action=register">
                Đăng ký
            </a>

        <?php endif; ?>

    </nav>

</header>