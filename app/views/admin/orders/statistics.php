<?php
$thongKe = $data['thongKe'];

$doanhThuTheoThang = $data['doanhThuTheoThang'];

$nam = $data['nam'];
$sanPhamBanChay = $data['sanPhamBanChay'];

$loiNhuan = $data['loiNhuan'];

$tongDoanhThuNam = 0;
$doanhThuCaoNhat = 0;

foreach ($doanhThuTheoThang as $item) {

    $tongDoanhThuNam += $item['doanh_thu'];

    if ($item['doanh_thu'] > $doanhThuCaoNhat) {
        $doanhThuCaoNhat = $item['doanh_thu'];
    }
}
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

        .monthly-statistics {
            background: white;
            padding: 25px;
            margin-top: 30px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .filter-year {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 25px;
        }

        .filter-year input {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            width: 100px;
        }

        .filter-year button {
            background: #222;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .monthly-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .monthly-table th,
        .monthly-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        .monthly-table th {
            background: #222;
            color: white;
        }

        .monthly-table tr:nth-child(even) {
            background: #f8f9fa;
        }

        .bar-background {
            width: 100%;
            height: 20px;
            background: #e9ecef;
            border-radius: 4px;
            overflow: hidden;
        }

        .bar-fill {
            height: 100%;
            background: #198754;
            border-radius: 4px;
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

    <div class="monthly-statistics">

        <h2>Thống kê theo tháng</h2>

        <form method="GET" action="index.php"
            class="filter-year">

            <input type="hidden"
                name="page_layout"
                value="admin_thongke">

            <label>Chọn năm:</label>

            <input type="number"
                name="nam"
                min="2000"
                max="2100"
                value="<?php echo $nam; ?>"
                required>

            <button type="submit">Thống kê</button>

        </form>

        <h3>
            Tổng tiền COD đã thu năm <?php echo $nam; ?>:

            <span class="green">
                <?php
                echo number_format(
                    $tongDoanhThuNam, 0, ',', '.'
                );
                ?> đ
            </span>
        </h3>

        <table class="monthly-table">

            <thead>
                <tr>
                    <th>Tháng</th>
                    <th>Số đơn đã thu tiền</th>
                    <th>Tổng tiền COD đã thu</th>
                    <th>Biểu đồ</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($doanhThuTheoThang as $item) { ?>

                    <?php
                    $phanTram = 0;

                    if ($doanhThuCaoNhat > 0) {
                        $phanTram =
                            $item['doanh_thu']
                            / $doanhThuCaoNhat * 100;
                    }
                    ?>

                    <tr>
                        <td>
                            Tháng <?php echo $item['thang']; ?>
                        </td>

                        <td>
                            <?php echo $item['so_don_hang']; ?>
                        </td>

                        <td>
                            <?php
                            echo number_format(
                                $item['doanh_thu'], 0, ',', '.'
                            );
                            ?> đ
                        </td>

                        <td>
                            <div class="bar-background">

                                <div class="bar-fill"
                                    style="width: <?php echo $phanTram; ?>%;">
                                </div>

                            </div>
                        </td>
                    </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

    <div class="monthly-statistics">

        <h2>Kết quả kinh doanh năm <?php echo $nam; ?></h2>

        <div class="statistics">

            <div class="card">

                <h3>Doanh thu tiền hàng</h3>

                <p class="blue">
                    <?php
                    echo number_format(
                        $loiNhuan['doanh_thu'], 0, ',', '.'
                    );
                    ?> đ
                </p>

            </div>

            <div class="card">

                <h3>Tổng giá vốn</h3>

                <p class="red">

                    <?php if ($loiNhuan['thieu_gia_von'] > 0) { ?>

                        Chưa đầy đủ

                    <?php } else { ?>

                        <?php
                        echo number_format(
                            $loiNhuan['tong_gia_von'], 0, ',', '.'
                        );
                        ?> đ

                    <?php } ?>

                </p>

            </div>

            <div class="card">

                <h3>Lợi nhuận gộp</h3>

                <p class="<?php
                    echo $loiNhuan['loi_nhuan'] < 0
                        ? 'red' : 'green';
                ?>">

                    <?php if ($loiNhuan['loi_nhuan'] === null) { ?>

                        Chưa đủ dữ liệu

                    <?php } else { ?>

                        <?php
                        echo number_format(
                            $loiNhuan['loi_nhuan'], 0, ',', '.'
                        );
                        ?> đ

                    <?php } ?>

                </p>

            </div>

        </div>

        <?php if ($loiNhuan['thieu_gia_von'] > 0) { ?>

            <p class="red">
                Có chi tiết đơn hàng chưa có giá vốn hợp lệ.
                Vui lòng kiểm tra dữ liệu xuất kho.
            </p>

        <?php } ?>
    </div>

    <div class="monthly-statistics">

        <h2>Top 5 sản phẩm bán chạy</h2>

        <table class="monthly-table">

            <thead>
                <tr>
                    <th>Xếp hạng</th>
                    <th>Mã sản phẩm</th>
                    <th>Tên sản phẩm</th>
                    <th>Số lượng đã bán</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($sanPhamBanChay)) { ?>

                    <tr>
                        <td colspan="4">
                            Chưa có dữ liệu bán hàng
                        </td>
                    </tr>

                <?php } else { ?>

                    <?php foreach ($sanPhamBanChay as $i => $sp) { ?>

                        <tr>

                            <td>
                                <?php echo $i + 1; ?>
                            </td>

                            <td>
                                <?php echo $sp['ma_san_pham']; ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $sp['ten_san_pham']
                                );
                                ?>
                            </td>

                            <td>
                                <?php echo $sp['so_luong_ban']; ?>
                            </td>

                        </tr>

                    <?php } ?>

                <?php } ?>

            </tbody>

        </table>

    </div>

    <a href="index.php?page_layout=admin_donhang"
       class="btn">
        Quay lại quản lý đơn hàng
    </a>

</div>

</body>
</html>