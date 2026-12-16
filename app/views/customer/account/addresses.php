<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý địa chỉ</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }

        .container {
            max-width: 650px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0 12px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            background: #1668b9;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }

        .address {
            border: 1px solid #ddd;
            padding: 15px;
            margin: 15px 0;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="container">

    <a href="AccountController.php">
        Quay lại thông tin cá nhân
    </a>

    <h2>Thêm địa chỉ nhận hàng</h2>

    <p>
        <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
    </p>

    <form action="AccountController.php?action=addresses"
          method="POST">

        <input type="hidden" name="csrf_token"
            value="<?= htmlspecialchars(
                $_SESSION['profile_token'],
                ENT_QUOTES, 'UTF-8'
            ) ?>">

        <input type="text" name="ten_nguoi_nhan"
               placeholder="Tên người nhận"
               maxlength="150" required>

        <input type="tel" name="so_dien_thoai"
               placeholder="Số điện thoại"
               maxlength="20" required>

        <input type="text" name="tinh_thanh"
               placeholder="Tỉnh/Thành phố"
               maxlength="100" required>

        <input type="text" name="quan_huyen"
               placeholder="Quận/Huyện (không bắt buộc)"
               maxlength="100">

        <input type="text" name="phuong_xa"
               placeholder="Phường/Xã"
               maxlength="100" required>

        <input type="text" name="dia_chi_cu_the"
               placeholder="Địa chỉ cụ thể"
               maxlength="255" required>

        <button type="submit">Thêm địa chỉ</button>

    </form>

    <h2>Danh sách địa chỉ</h2>

    <?php if (empty($addresses)): ?>

        <p>Chưa có địa chỉ nhận hàng.</p>

    <?php endif; ?>

    <?php foreach ($addresses as $address): ?>

<div class="address">

    <strong>
        <?= htmlspecialchars($address['ten_nguoi_nhan']) ?>
    </strong>

    <?php if ($address['mac_dinh'] == 1): ?>
        <span style="color:green">
            (Mặc định)
        </span>
    <?php endif; ?>

    <p>
        <?= htmlspecialchars($address['so_dien_thoai']) ?>
    </p>

    <p>
        <?= htmlspecialchars($address['dia_chi_cu_the']) ?>,
        <?= htmlspecialchars($address['phuong_xa']) ?>,

        <?php if (!empty($address['quan_huyen'])): ?>
            <?= htmlspecialchars($address['quan_huyen']) ?>,
        <?php endif; ?>

        <?= htmlspecialchars($address['tinh_thanh']) ?>
    </p>

    <!-- Form sua dia chi -->
    <details>

        <summary>Sửa địa chỉ</summary>

        <form action="AccountController.php?action=addresses"
              method="POST">

            <input type="hidden" name="operation"
                   value="update">

            <input type="hidden" name="ma_dia_chi"
                   value="<?= (int)$address['ma_dia_chi'] ?>">

            <input type="hidden" name="csrf_token"
                value="<?= htmlspecialchars(
                    $_SESSION['profile_token']
                ) ?>">

            <label>Tên người nhận</label>
            <input type="text" name="ten_nguoi_nhan"
                maxlength="150"
                value="<?= htmlspecialchars(
                    $address['ten_nguoi_nhan']
                ) ?>" required>

            <label>Số điện thoại</label>
            <input type="tel" name="so_dien_thoai"
                maxlength="20"
                value="<?= htmlspecialchars(
                    $address['so_dien_thoai']
                ) ?>" required>

            <label>Tỉnh/Thành phố</label>
            <input type="text" name="tinh_thanh"
                maxlength="100"
                value="<?= htmlspecialchars(
                    $address['tinh_thanh']
                ) ?>" required>

            <label>Quận/Huyện</label>
            <input type="text" name="quan_huyen"
                maxlength="100"
                value="<?= htmlspecialchars(
                    $address['quan_huyen'] ?? ''
                ) ?>">

            <label>Phường/Xã</label>
            <input type="text" name="phuong_xa"
                maxlength="100"
                value="<?= htmlspecialchars(
                    $address['phuong_xa']
                ) ?>" required>

            <label>Địa chỉ cụ thể</label>
            <input type="text" name="dia_chi_cu_the"
                maxlength="255"
                value="<?= htmlspecialchars(
                    $address['dia_chi_cu_the']
                ) ?>" required>

            <button type="submit">
                Lưu thay đổi
            </button>

        </form>

    </details>

    <br>

    <!-- Form dat mac dinh -->
    <?php if ($address['mac_dinh'] != 1): ?>

    <form action="AccountController.php?action=addresses"
          method="POST">

        <input type="hidden" name="operation"
               value="default">

        <input type="hidden" name="ma_dia_chi"
               value="<?= (int)$address['ma_dia_chi'] ?>">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars(
                   $_SESSION['profile_token']
               ) ?>">

        <button type="submit"
                style="background:green">
            Đặt mặc định
        </button>

    </form>

    <br>

    <?php endif; ?>

    <!-- Form xoa dia chi -->
    <form action="AccountController.php?action=addresses"
          method="POST"
          onsubmit="return confirm('Bạn có chắc muốn xóa địa chỉ này không?');">

        <input type="hidden" name="operation"
               value="delete">

        <input type="hidden" name="ma_dia_chi"
               value="<?= (int)$address['ma_dia_chi'] ?>">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars(
                   $_SESSION['profile_token']
               ) ?>">

        <button type="submit"
                style="background:#dc3545">
            Xóa địa chỉ
        </button>

    </form>

</div>

<?php endforeach; ?>

</div>

</body>
</html>