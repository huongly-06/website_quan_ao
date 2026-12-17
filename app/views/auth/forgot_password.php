<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quên mật khẩu</title>

    <link rel="stylesheet" href="../../public/css/base.css">
    <link rel="stylesheet" href="../../public/css/customer.css">
</head>

<body class="customer-form-page">

<div class="form-card">

    <h2>QUÊN MẬT KHẨU</h2>

    <p>Nhập email đã đăng ký để đặt lại mật khẩu.</p>

    <?php if (!empty($error)): ?>
        <p style="color: red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <?php if (!empty($message)): ?>
        <p style="color: green;">
            <?= htmlspecialchars($message) ?>
        </p>
    <?php endif; ?>

    <form method="POST"
          action="AuthController.php?action=forgot_password">

        <input type="hidden"
               name="csrf_token"
               value="<?= htmlspecialchars($csrfToken) ?>">

        <input type="email"
               name="email"
               placeholder="Nhập email của bạn"
               required>

        <button type="submit">
            GỬI YÊU CẦU
        </button>

    </form>

    <p>
        <a href="AuthController.php?action=login">
            Quay lại đăng nhập
        </a>
    </p>

</div>

</body>
</html>