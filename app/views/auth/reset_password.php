<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="referrer" content="no-referrer">

    <title>Đặt lại mật khẩu</title>

    <link rel="stylesheet" href="../../public/css/base.css">
    <link rel="stylesheet" href="../../public/css/customer.css">
</head>

<body class="customer-form-page">

<div class="form-card">

    <h2>ĐẶT LẠI MẬT KHẨU</h2>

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

    <?php if ($tokenValid && !$resetDone): ?>

        <form method="POST"
              action="AuthController.php?action=reset_password">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= htmlspecialchars($csrfToken) ?>">

            <input type="hidden"
                   name="token"
                   value="<?= htmlspecialchars($token) ?>">

            <input type="password"
                   name="mat_khau"
                   placeholder="Nhập mật khẩu mới"
                   autocomplete="new-password"
                   minlength="8"
                   required>

            <input type="password"
                   name="xac_nhan_mat_khau"
                   placeholder="Xác nhận mật khẩu mới"
                   autocomplete="new-password"
                   minlength="8"
                   required>

            <button type="submit">
                ĐẶT LẠI MẬT KHẨU
            </button>

        </form>

    <?php elseif (!$resetDone): ?>

        <p>
            <a href="AuthController.php?action=forgot_password">
                Yêu cầu liên kết mới
            </a>
        </p>

    <?php endif; ?>

    <p>
        <a href="AuthController.php?action=login">
            Quay lại đăng nhập
        </a>
    </p>

</div>

</body>
</html>