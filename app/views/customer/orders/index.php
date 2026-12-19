<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Đơn hàng của tôi - FashionStore</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 40px;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 15px;
            text-align: center;
        }

        th {
            background: #222;
            color: white;
        }

        .trang-thai {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 5px;
            background: #fff3cd;
            color: #856404;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: black;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
    </style>

</head>

<body>

<div class="container">

    <h1>Đơn hàng của tôi</h1>

    <?php

    if (isset($_SESSION['thong_bao_don_hang'])) {

        echo '<p style="color: blue;">';

        echo htmlspecialchars(
            $_SESSION['thong_bao_don_hang']
        );

        echo '</p>';

        unset($_SESSION['thong_bao_don_hang']);
    }

    ?>

    <?php

    $danhSachDonHang = $data['danhSachDonHang'];

    // Việt hóa trạng thái đơn hàng
    $trangThaiDonHang = [
        'pending' => 'Chờ xác nhận',
        'confirmed' => 'Đã xác nhận',
        'packing' => 'Đang đóng gói',
        'shipping' => 'Đang giao hàng',
        'delivered' => 'Giao hàng thành công',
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

    // Phương thức thanh toán
    $phuongThucThanhToan = [
        'cod' => 'COD',
        'bank_transfer' => 'Chuyển khoản'
    ];

    if (empty($danhSachDonHang)) {

        echo "<p>Bạn chưa có đơn hàng nào.</p>";

    } else {

    ?>

    <table>

        <tr>
            <th>STT</th>
            <th>Mã đơn hàng</th>
            <th>Ngày đặt hàng</th>
            <th>Tổng tiền</th>
            <th>Phương thức thanh toán</th>
            <th>Trạng thái thanh toán</th>
            <th>Trạng thái đơn hàng</th>
            <th>Thao tác</th>
        </tr>

        <?php

        $stt = 1;

        foreach ($danhSachDonHang as $row) {

        ?>

        <td>
            <a href="index.php?page_layout=chitiet_donhang&id=<?php echo $row['ma_don_hang']; ?>"
            style="color: blue; text-decoration: none;">
                Xem chi tiết
            </a>
        </td>

        <tr>

            <td>
                <?php echo $stt++; ?>
            </td>

            <td>
                <?php
                echo htmlspecialchars($row['ma_tra_cuu']);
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
                <span class="trang-thai">

                    <?php
                    echo htmlspecialchars(
                        $trangThaiDonHang[
                            $row['trang_thai_don_hang']
                        ] ?? 'Không xác định'
                    );
                    ?>

                </span>
            </td>

        </tr>

        <?php } ?>

    </table>

    <?php } ?>

    <a href="index.php?page_layout=sanpham" class="btn">
        Tiếp tục mua sắm
    </a>

</div>

</body>
</html>