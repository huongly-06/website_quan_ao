<?php

if (!isset($admin, $customers, $csrfToken)) {
    http_response_code(404);
    exit;
}

?>

<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Quản lý khách hàng</title>

    <link rel="stylesheet"
          href="<?= htmlspecialchars($baseUrl) ?>/public/css/admin-customer.css">

</head>

<body>

    <header class="admin-header">

        <strong>FASHION ADMIN</strong>
        <a href="ReviewController.php">
            Quản lý đánh giá
        </a>

        <span>
            Xin chào, <?= htmlspecialchars($admin['ho_ten']) ?>
        </span>

        <a href="../AuthController.php?action=logout">
            Đăng xuất
        </a>

    </header>

    <main class="admin-container">

        <h1>Quản lý khách hàng</h1>

        <?php if (!empty($message)): ?>

            <div class="admin-message">
                <?= htmlspecialchars($message) ?>
            </div>

        <?php endif; ?>

        <form method="GET" class="admin-search">

            <input type="text"
                   name="keyword"
                   placeholder="Tìm tên, email, số điện thoại..."
                   value="<?= htmlspecialchars($keyword) ?>">

            <button type="submit">Tìm kiếm</button>

            <a href="UserController.php">Xóa bộ lọc</a>

        </form>

        <p>Tìm thấy <?= count($customers) ?> khách hàng</p>

        <div class="admin-table-wrapper">

            <table class="admin-table">

                <thead>
                    <tr>
                        <th>Mã KH</th>
                        <th>Họ tên</th>
                        <th>Email</th>
                        <th>Số điện thoại</th>
                        <th>Ngày đăng ký</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($customers)): ?>

                        <tr>
                            <td colspan="7">
                                Không tìm thấy khách hàng.
                            </td>
                        </tr>

                    <?php endif; ?>

                    <?php foreach ($customers as $customer): ?>

                        <?php
                            $active =
                                (int) $customer['trang_thai'] === 1;
                        ?>

                        <tr>

                            <td>
                                <?= (int) $customer['ma_nguoi_dung'] ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($customer['ho_ten']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($customer['email']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($customer['so_dien_thoai'] ?? '') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($customer['ngay_tao']) ?>
                            </td>

                            <td>

                                <?php if ($active): ?>

                                    <span class="status-active">
                                        Hoạt động
                                    </span>

                                <?php else: ?>

                                    <span class="status-locked">
                                        Bị khóa
                                    </span>

                                <?php endif; ?>

                            </td>

                            <td>

                                <form method="POST">

                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?= htmlspecialchars($csrfToken) ?>">

                                    <input type="hidden"
                                           name="ma_nguoi_dung"
                                           value="<?= (int) $customer['ma_nguoi_dung'] ?>">

                                    <input type="hidden"
                                           name="trang_thai"
                                           value="<?= $active ? 0 : 1 ?>">

                                    <button type="submit"
                                            class="<?= $active ? 'btn-lock' : 'btn-unlock' ?>"
                                            onclick="return confirm('Bạn có chắc chắn muốn thay đổi trạng thái tài khoản?')">

                                        <?= $active ? 'Khóa' : 'Mở khóa' ?>

                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </main>

</body>

</html>