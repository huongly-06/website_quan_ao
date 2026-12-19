<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Quản lý đơn hàng - FashionStore</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 30px;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #222;
            color: white;
        }

        tr:hover {
            background-color: #f8f8f8;
        }

        .trang-thai {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 5px;
        }

        .pending {
            background: #fff3cd;
            color: #856404;
        }

        .confirmed, .packing, .shipping {
            background: #cfe2ff;
            color: #084298;
        }

        .delivered {
            background: #d1e7dd;
            color: #0f5132;
        }

        .cancelled, .returned {
            background: #f8d7da;
            color: #842029;
        }

        .filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 25px;
            align-items: center;
        }

        .filter-form input[type="text"],
        .filter-form select {
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        .filter-form input[type="text"] {
            width: 320px;
            max-width: 100%;
        }

        .filter-form button,
        .btn-reset {
            padding: 12px 20px;
            background: #222;
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-reset {
            background: #777;
        }
    </style>

</head>

<body>

<div class="container">

    <h1>Quản lý đơn hàng</h1>
    <a href="index.php?page_layout=admin_thongke"
    class="btn">
        Thống kê bán hàng
    </a>

    <form method="GET" action="index.php" class="filter-form">

        <input type="hidden"
            name="page_layout"
            value="admin_donhang">

        <input type="text"
            name="tu_khoa"
            placeholder="Nhập mã đơn hàng hoặc tên khách hàng"
            value="<?php echo htmlspecialchars($data['tuKhoa'] ?? ''); ?>">

        <select name="trang_thai">
            <?php
            $cacTrangThai = [
                '' => 'Tất cả trạng thái',
                'pending' => 'Chờ xác nhận',
                'confirmed' => 'Đã xác nhận',
                'packing' => 'Đang đóng gói',
                'shipping' => 'Đang giao hàng',
                'delivered' => 'Đã giao hàng',
                'cancelled' => 'Đã hủy',
                'returned' => 'Đã trả hàng'
            ];

            foreach ($cacTrangThai as $giaTri => $ten) {
            ?>
                <option value="<?php echo $giaTri; ?>"
                    <?php
                    if (($data['trangThai'] ?? '') == $giaTri) {
                        echo 'selected';
                    }
                    ?>>
                    <?php echo $ten; ?>
                </option>
            <?php } ?>
        </select>

        <button type="submit">Tìm kiếm</button>

        <a href="index.php?page_layout=admin_donhang"
        class="btn-reset">
            Đặt lại
        </a>

    </form>

    <?php

    $danhSachDonHang = $data['danhSachDonHang'];

    // Việt hóa trạng thái đơn hàng
    $trangThaiDonHang = [
        'pending' => 'Chờ xác nhận',
        'confirmed' => 'Đã xác nhận',
        'packing' => 'Đang đóng gói',
        'shipping' => 'Đang giao hàng',
        'delivered' => 'Giao thành công',
        'cancelled' => 'Đã hủy',
        'returned' => 'Đã trả hàng'
    ];

    // Việt hóa trạng thái thanh toán
    $trangThaiThanhToan = [
        'unpaid' => 'Chưa thanh toán',
        'paid' => 'Đã thanh toán',
        'partially_refunded' => 'Hoàn tiền một phần',
        'refunded' => 'Đã hoàn tiền'
    ];

    $phuongThucThanhToan = [
        'cod' => 'COD',
        'bank_transfer' => 'Chuyển khoản'
    ];

    ?>

    <p>
        Tổng số đơn hàng:

        <strong>
            <?php echo count($danhSachDonHang); ?>
        </strong>
    </p>

    <?php if (empty($danhSachDonHang)) { ?>

        <p>Chưa có đơn hàng nào.</p>

    <?php } else { ?>

    <div class="table-wrapper">

        <table>

            <tr>
                <th>STT</th>
                <th>Mã đơn hàng</th>
                <th>Khách hàng</th>
                <th>Ngày đặt hàng</th>
                <th>Tổng tiền</th>
                <th>Phương thức</th>
                <th>Thanh toán</th>
                <th>Trạng thái đơn hàng</th>
                <th>Thao tác</th>
            </tr>

            <?php

            $stt = 1;

            foreach ($danhSachDonHang as $row) {

            ?>

            <tr>

                <td><?php echo $stt++; ?></td>

                <td>
                    <?php
                    echo htmlspecialchars($row['ma_tra_cuu']);
                    ?>
                </td>

                <td>
                    <?php
                    echo htmlspecialchars($row['ho_ten']);
                    ?>
                </td>

                <td>
                    <?php
                    echo date(
                        'd/m/Y H:i',
                        strtotime($row['ngay_dat_hang'])
                    );
                    ?>
                </td>

                <td>
                    <?php
                    echo number_format(
                        $row['tong_thanh_toan'], 0, ',', '.'
                    );
                    ?> đ
                </td>

                <td>
                    <?php
                    echo htmlspecialchars(
                        $phuongThucThanhToan[
                            $row['phuong_thuc_thanh_toan']
                        ] ?? 'Không xác định'
                    );
                    ?>
                </td>

                <td>
                    <?php
                    echo htmlspecialchars(
                        $trangThaiThanhToan[
                            $row['trang_thai_thanh_toan']
                        ] ?? 'Không xác định'
                    );
                    ?>
                </td>

                <td>
                    <span class="trang-thai <?php
                        echo htmlspecialchars(
                            $row['trang_thai_don_hang']
                        );
                    ?>">

                        <?php
                        echo htmlspecialchars(
                            $trangThaiDonHang[
                                $row['trang_thai_don_hang']
                            ] ?? 'Không xác định'
                        );
                        ?>
                    </span>
                </td>

                <td>
                    <a href="index.php?page_layout=admin_chitiet_donhang&id=<?php echo $row['ma_don_hang']; ?>"
                    style="color: blue; text-decoration: none;">
                        Xem chi tiết
                    </a>
                </td>

            </tr>

            <?php } ?>

        </table>

    </div>

    <?php } ?>

</div>

</body>
</html>