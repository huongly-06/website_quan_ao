<?php

if (!isset($admin, $reviews, $csrfToken)) {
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

    <title>Quản lý đánh giá</title>

    <link rel="stylesheet"
          href="<?= htmlspecialchars($baseUrl) ?>/public/css/admin-customer.css">

</head>

<body>

    <header class="admin-header">

        <strong>FASHION ADMIN</strong>

        <a href="UserController.php">
            Quản lý khách hàng
        </a>

        <span>
            Xin chào, <?= htmlspecialchars($admin['ho_ten']) ?>
        </span>

        <a href="../AuthController.php?action=logout">
            Đăng xuất
        </a>

    </header>

    <main class="admin-container">

        <h1>Kiểm duyệt đánh giá sản phẩm</h1>

        <?php if (!empty($message)): ?>

            <div class="admin-message">
                <?= htmlspecialchars($message) ?>
            </div>

        <?php endif; ?>

        <form method="GET" class="admin-search">

            <label>Trạng thái:</label>

            <select name="status">

                <option value="all"
                    <?= $filter === 'all' ? 'selected' : '' ?>>
                    Tất cả
                </option>

                <option value="0"
                    <?= $filter === '0' ? 'selected' : '' ?>>
                    Chưa hiển thị
                </option>

                <option value="1"
                    <?= $filter === '1' ? 'selected' : '' ?>>
                    Đã hiển thị
                </option>

            </select>

            <button type="submit">Lọc đánh giá</button>

            <a href="ReviewController.php">
                Xóa bộ lọc
            </a>

        </form>

        <p>Tìm thấy <?= count($reviews) ?> đánh giá</p>

        <div class="admin-table-wrapper">

            <table class="admin-table admin-review-table">

                <thead>

                    <tr>
                        <th>Mã</th>
                        <th>Khách hàng</th>
                        <th>Sản phẩm</th>
                        <th>Số sao</th>
                        <th>Nội dung</th>
                        <th>Ngày đánh giá</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if (empty($reviews)): ?>

                        <tr>
                            <td colspan="8">
                                Chưa có đánh giá nào.
                            </td>
                        </tr>

                    <?php endif; ?>

                    <?php foreach ($reviews as $review): ?>

                        <?php
                            $visible =
                                (int) $review['hien_thi'] === 1;
                        ?>

                        <tr>

                            <td>
                                <?= (int) $review['ma_danh_gia'] ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($review['ho_ten']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($review['ten_san_pham']) ?>
                            </td>

                            <td class="admin-review-stars">
                                <?= str_repeat(
                                    '★',
                                    max(0, min(5, (int) $review['so_sao']))
                                ) ?>
                            </td>

                            <td class="admin-review-content">
                                <?= nl2br(htmlspecialchars($review['noi_dung'])) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($review['ngay_tao']) ?>
                            </td>

                            <td>

                                <?php if ($visible): ?>

                                    <span class="status-active">
                                        Đã hiển thị
                                    </span>

                                <?php else: ?>

                                    <span class="status-locked">
                                        Chưa hiển thị
                                    </span>

                                <?php endif; ?>

                            </td>

                            <td>

                                <form method="POST">

                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?= htmlspecialchars($csrfToken) ?>">

                                    <input type="hidden"
                                           name="ma_danh_gia"
                                           value="<?= (int) $review['ma_danh_gia'] ?>">

                                    <input type="hidden"
                                           name="hien_thi"
                                           value="<?= $visible ? 0 : 1 ?>">

                                    <button type="submit"
                                            class="<?= $visible ? 'btn-lock' : 'btn-unlock' ?>"
                                            onclick="return confirm('Xác nhận thay đổi trạng thái đánh giá?')">

                                        <?= $visible ? 'Ẩn' : 'Duyệt' ?>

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