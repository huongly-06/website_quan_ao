<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký - Fashion Store</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }
        .form-box {
            width: 360px;
            max-width: 90%;
            margin: 70px auto;
            padding: 25px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 0 10px #ddd;
        }
        h2 {
            text-align: center;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #222;
            color: white;
            border: none;
            cursor: pointer;
        }
        p {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="form-box">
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
            <a href="../../controllers/AuthController.php?action=login">
                Đăng nhập
            </a>
        </p>
    </div>
</body>
</html>
