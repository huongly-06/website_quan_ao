<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký - Fashion Store</title>
    <link rel="stylesheet" href="../../public/css/base.css">

    <link rel="stylesheet" href="../../public/css/customer.css">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
</head>
<body class="customer-form-page">
    <div class="register-box form-card">
        <h2>ĐĂNG KÝ TÀI KHOẢN</h2>

        <form action="/website_quan_ao/app/controllers/AuthController.php?action=register" method="POST">

            <input type="text" name="ho_ten"
                   placeholder="Họ và tên" required>

            <input type="email" name="email"
                   placeholder="Email" required>

            <input type="text" name="so_dien_thoai"
                   placeholder="Số điện thoại">

            <input type="password" name="mat_khau"
                   placeholder="Mật khẩu (ít nhất 8 ký tự)"
                   minlength="8" required>

            <input type="password" name="xac_nhan_mat_khau"
                   placeholder="Xác nhận mật khẩu"
                   minlength="8" required>

            <button type="submit">ĐĂNG KÝ</button>
        </form>

        <p>
            Đã có tài khoản?
            <a href="/website_quan_ao/app/controllers/AuthController.php?action=login">
                Đăng nhập
            </a>
        </p>        
    </div>
</body>
</html>
