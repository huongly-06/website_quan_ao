<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thông tin cá nhân</title>
    <link rel="stylesheet" href="../../../public/css/base.css">

    <link rel="stylesheet" href="../../../public/css/customer.css">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">
</head>

<body class="customer-form-page account-page">

<div class="profile-box form-card">
    <a href="HomeController.php">Quay lại trang chủ</a>

    <h2>Thông tin cá nhân</h2>

    <p class="message">
        <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
    </p>

    <!-- Form cap nhat thong tin -->
    <form action="AccountController.php" method="POST">
        <input type="hidden" name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['profile_token'], ENT_QUOTES, 'UTF-8') ?>">

        <label>Email</label>
        <input type="email"
            value="<?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>"
            readonly>

        <label>Họ và tên</label>
        <input type="text" name="ho_ten"
            value="<?= htmlspecialchars($user['ho_ten'], ENT_QUOTES, 'UTF-8') ?>"
            required>

        <label>Số điện thoại</label>
        <input type="tel" name="so_dien_thoai"
            value="<?= htmlspecialchars($user['so_dien_thoai'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

        <button type="submit">Lưu thông tin</button>

    </form>

    <hr>

    <h2>Đổi mật khẩu</h2>

    <!-- Form doi mat khau rieng, khong long vao form tren -->
    <form action="AccountController.php" method="POST">

        <input type="hidden" name="operation" value="change_password">
        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION['profile_token'], ENT_QUOTES, 'UTF-8') ?>">

        <label>Mật khẩu cũ</label>
        <input type="password" name="mat_khau_cu"
               autocomplete="current-password" required>

        <label>Mật khẩu mới</label>
        <input type="password" name="mat_khau_moi"
               autocomplete="new-password" minlength="8" required>

        <label>Xác nhận mật khẩu mới</label>
        <input type="password" name="xac_nhan_mat_khau"
               autocomplete="new-password" required>

        <button type="submit">Đổi mật khẩu</button>

    </form>

    <a class="logout"
        href="../AuthController.php?action=logout">
        Đăng xuất
    </a>

</div>

</body>
</html>