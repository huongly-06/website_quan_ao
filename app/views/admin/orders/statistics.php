<?php
$thongKe = $data['thongKe'];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thống kê bán hàng</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .statistics {
            display: grid;
            grid-template-columns:
                repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-top: 25px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .card h3 {
            margin-top: 0;
            font-size: 17px;
            color: #555;
        }

        .card p {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 0;
        }

        .blue {
            color: #2563eb;
        }

        .orange {
            color: #d97706;
        }

        .green {
            color: #198754;
        }

        .red {
            color: #dc3545;
        }

        .purple {
            color: #7c3aed;
        }

        .btn {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 20px;
            background: #222;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Thống kê bán hàng</h1>

    <div class="statistics">

        <div class="card">
            <h3>Tổng đơn hàng</h3>
            <p class="blue">
                <?php echo $thongKe['tong_don_hang']; ?>
            </p>
        </div>

        <div class="card">
            <h3>Chờ xác nhận</h3>
            <p class="orange">
                <?php echo $thongKe['cho_xac_nhan']; ?>
            </p>
        </div>

        <div class="card">
            <h3>Đang giao hàng</h3>
            <p class="purple">
                <?php echo $thongKe['dang_giao']; ?>
            </p>
        </div>

        <div class="card">
            <h3>Giao hàng thành công</h3>
            <p class="green">
                <?php echo $thongKe['giao_thanh_cong']; ?>
            </p>
        </div>

        <div class="card">
            <h3>Đơn hàng đã hủy</h3>
            <p class="red">
                <?php echo $thongKe['da_huy']; ?>
            </p>
        </div>

        <div class="card">
            <h3>Tổng tiền COD đã thu</h3>
            <p class="green">
                <?php
                echo number_format(
                    $thongKe['tong_tien_da_thu'],
                    0,
                    ',',
                    '.'
                );
                ?> đ
            </p>
        </div>

    </div>

    <a href="index.php?page_layout=admin_donhang"
       class="btn">
        Quay lại quản lý đơn hàng
    </a>

</div>

</body>
</html>