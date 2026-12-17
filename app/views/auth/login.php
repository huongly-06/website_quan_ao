<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .login-box {
            background: white;
            padding: 30px;
            width: 350px;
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
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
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

        button:hover {
            background: #125496;
        }

        p {
            text-align: center;
        }
    </style>
</head>
<body>

<div class="login-box">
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