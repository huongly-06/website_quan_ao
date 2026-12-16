<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thông tin cá nhân</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }

        .profile-box {
            width: 400px;
            max-width: 90%;
            margin: 60px auto;
            padding: 30px;
            box-sizing: border-box;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 15px #0002;
        }

        h2 {
            text-align: center;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0 18px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #1668b9;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .message {
            text-align: center;
        }

        .logout {
            display: block;
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>

<body>

<div class="profile-box">
    <a href="HomeController.php">Quay lại trang chủ</a>

    <h2>Thông tin cá nhân</h2>

    <p class="message">
        <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
    </p>

    <form action="AccountController.php" method="POST">
        <hr>

<h2>Đổi mật khẩu</h2>

<form action="AccountController.php" method="POST">

    <input type="hidden" name="operation"
           value="change_password">

    <input type="hidden" name="csrf_token"
        value="<?= htmlspecialchars(
            $_SESSION['profile_token'],
            ENT_QUOTES, 'UTF-8'
        ) ?>">

    <label>Mật khẩu cũ</label>
    <input type="password"
           name="mat_khau_cu"
           autocomplete="current-password"
           required>

    <label>Mật khẩu mới</label>
    <input type="password"
           name="mat_khau_moi"
           autocomplete="new-password"
           minlength="8"
           required>

    <label>Xác nhận mật khẩu mới</label>
    <input type="password"
           name="xac_nhan_mat_khau"
           autocomplete="new-password"
           required>

    <button type="submit">Đổi mật khẩu</button>

</form>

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

    <a class="logout"
        href="../AuthController.php?action=logout"
        Đăng xuất
    </a>

</div>

</body>
</html>