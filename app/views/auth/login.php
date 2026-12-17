<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập</title>
    <link rel="stylesheet" href="../../public/css/base.css">

    <link rel="stylesheet" href="../../public/css/customer.css">
    
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
</head>
<body class="customer-form-page">

<div class="login-box form-card">
    <h2>Đăng nhập</h2>

    <form action="AuthController.php?action=login" 
          method="POST">

        <label>Email</label>
        <input type="email" name="email"
               placeholder="Nhập email" required>

        <label>Mật khẩu</label>
        <input type="password" name="mat_khau"
               placeholder="Nhập mật khẩu" required>

        <button type="submit">Đăng nhập</button>
    </form>
    <p>
        Chưa có tài khoản?
        <a href="AuthController.php?action=register">
            Đăng ký
        </a>
    </p>
    <p>
    <a href="/website_quan_ao/app/controllers/AuthController.php?action=forgot_password">
        Quên mật khẩu?
    </a>
</p>
</div>

</body>
</html>