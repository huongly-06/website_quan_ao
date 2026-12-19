<?php

$donHang = $data['donHang'];
$chiTiet = $data['chiTiet'];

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

$phuongThucThanhToan = [
    'cod' => 'Thanh toán khi nhận hàng',
    'bank_transfer' => 'Chuyển khoản ngân hàng'
];

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Chi tiết đơn hàng - FashionStore</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 40px;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
        }

        .thong-tin {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .box {
            flex: 1;
            background: #f9f9f9;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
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

        .tong-tien {
            text-align: right;
            margin-top: 20px;
        }

        .thanh-toan {
            color: #dc3545;
            font-size: 23px;
            font-weight: bold;
        }

        .btn {
            display: inline-block;
            background: black;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
        .btn-huy {
            background: #dc3545;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-left: 10px;
        }

        .btn-huy:hover {
            background: #bb2d3b;
        }

        .timeline {
            margin: 25px 0;
            padding-left: 22px;
            border-left: 3px solid #ddd;
        }

        .timeline-item {
            position: relative;
            padding-bottom: 22px;
        }

        .timeline-item:last-child {
            padding-bottom: 0;
        }

        .timeline-dot {
            position: absolute;
            left: -31px;
            top: 5px;
            width: 14px;
            height: 14px;
            background-color: #198754;
            border: 2px solid white;
            border-radius: 50%;
        }

        .timeline-content {
            padding: 15px;
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        .timeline-content strong {
            font-size: 16px;
        }

        .timeline-content p {
            margin: 8px 0 0;
            color: #666;
            font-size: 14px;
        }
    </style>

</head>

<body>

<div class="container">

    <h1>Chi tiết đơn hàng</h1>

    <p>
        <strong>Mã đơn hàng:</strong>

        <?php
        echo htmlspecialchars($donHang['ma_tra_cuu']);
        ?>
    </p>

    <p>
        <strong>Ngày đặt hàng:</strong>

        <?php
        echo date(
            'd/m/Y H:i',
            strtotime($donHang['ngay_dat_hang'])
        );
        ?>
    </p>

    <div class="thong-tin">

        <div class="box">

            <h2>Thông tin giao hàng</h2>

            <p>
                <strong>Người nhận:</strong>

                <?php
                echo htmlspecialchars(
                    $donHang['ten_nguoi_nhan']
                );
                ?>
            </p>

            <p>
                <strong>Số điện thoại:</strong>

                <?php
                echo htmlspecialchars(
                    $donHang['sdt_nguoi_nhan']
                );
                ?>
            </p>

            <p>
                <strong>Địa chỉ:</strong>

                <?php
                echo htmlspecialchars(
                    $donHang['dia_chi_giao_hang']
                );
                ?>
            </p>

            <p>
                <strong>Ghi chú:</strong>

                <?php
                echo htmlspecialchars(
                    $donHang['ghi_chu'] ?? ''
                );
                ?>
            </p>

        </div>

        <div class="box">

            <h2>Thông tin thanh toán</h2>

            <p>
                <strong>Phương thức:</strong>

                <?php
                echo htmlspecialchars(
                    $phuongThucThanhToan[
                        $donHang['phuong_thuc_thanh_toan']
                    ] ?? 'Không xác định'
                );
                ?>
            </p>

            <p>
                <strong>Trạng thái thanh toán:</strong>

                <?php
                echo htmlspecialchars(
                    $trangThaiThanhToan[
                        $donHang['trang_thai_thanh_toan']
                    ] ?? 'Không xác định'
                );
                ?>
            </p>

            <p>
                <strong>Trạng thái đơn hàng:</strong>

                <?php
                echo htmlspecialchars(
                    $trangThaiDonHang[
                        $donHang['trang_thai_don_hang']
                    ] ?? 'Không xác định'
                );
                ?>
            </p>

        </div>

    </div>

    <h2>Danh sách sản phẩm</h2>

    <table>

        <tr>
            <th>STT</th>
            <th>Tên sản phẩm</th>
            <th>Kích thước</th>
            <th>Màu sắc</th>
            <th>Đơn giá</th>
            <th>Số lượng</th>
            <th>Thành tiền</th>
        </tr>

        <?php

        $stt = 1;

        foreach ($chiTiet as $row) {

        ?>

        <tr>

            <td><?php echo $stt++; ?></td>

            <td>
                <?php echo htmlspecialchars($row['ten_san_pham']); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row['ten_kich_thuoc']); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row['ten_mau_sac']); ?>
            </td>

            <td>
                <?php echo number_format($row['don_gia'], 0, ',', '.'); ?> đ
            </td>

            <td>
                <?php echo $row['so_luong']; ?>
            </td>

            <td>
                <?php echo number_format($row['thanh_tien'], 0, ',', '.'); ?> đ
            </td>

        </tr>

        <?php } ?>

    </table>

    <div class="tong-tien">

        <p>
            Tiền hàng:

            <?php
            echo number_format($donHang['tien_hang'], 0, ',', '.');
            ?> đ
        </p>

        <p>
            Phí vận chuyển:

            <?php
            echo number_format($donHang['phi_van_chuyen'], 0, ',', '.');
            ?> đ
        </p>

        <p>
            Giảm giá:

            <?php
            echo number_format($donHang['tien_giam_gia'], 0, ',', '.');
            ?> đ
        </p>

        <hr>

        <p class="thanh-toan">

            Tổng thanh toán:

            <?php
            echo number_format($donHang['tong_thanh_toan'], 0, ',', '.');
            ?> đ

        </p>

    </div>

    <h2>Tiến trình đơn hàng</h2>

    <?php
    $lichSuTrangThai = $data['lichSuTrangThai'] ?? [];

    $tenTrangThaiLichSu = [
        'pending' => 'Đặt hàng thành công',
        'confirmed' => 'Đã xác nhận đơn hàng',
        'packing' => 'Đang đóng gói',
        'shipping' => 'Đang giao hàng',
        'delivered' => 'Giao hàng thành công',
        'cancelled' => 'Đơn hàng đã hủy',
        'returned' => 'Đã trả hàng'
    ];
    ?>

    <?php if (empty($lichSuTrangThai)) { ?>

        <p>Chưa có lịch sử cập nhật đơn hàng.</p>

    <?php } else { ?>

        <div class="timeline">

            <?php foreach ($lichSuTrangThai as $ls) { ?>

                <div class="timeline-item">

                    <div class="timeline-dot"></div>

                    <div class="timeline-content">

                        <strong>
                            <?php
                            echo htmlspecialchars(
                                $tenTrangThaiLichSu[
                                    $ls['trang_thai_moi']
                                ] ?? $ls['trang_thai_moi']
                            );
                            ?>
                        </strong>

                        <p>
                            <?php
                            echo date(
                                'd/m/Y H:i',
                                strtotime($ls['ngay_thay_doi'])
                            );
                            ?>
                        </p>

                    </div>

                </div>

            <?php } ?>

        </div>

    <?php } ?>

    <a href="index.php?page_layout=donhang" class="btn">
        Quay lại danh sách đơn hàng
    </a>

    <?php

    if ($donHang['trang_thai_don_hang'] == 'pending'
        && $donHang['trang_thai_thanh_toan'] == 'unpaid'
        && $donHang['phuong_thuc_thanh_toan'] == 'cod'
        && $donHang['ngay_xuat_kho'] === null) {

    ?>

    <form action="index.php?page_layout=huy_donhang"
        method="POST"
        style="display: inline-block;"
        onsubmit="return confirm('Bạn có chắc muốn hủy đơn hàng này không?');">

        <input type="hidden"
            name="csrf_token"
            value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

        <input type="hidden"
            name="ma_don_hang"
            value="<?php echo $donHang['ma_don_hang']; ?>">

        <button type="submit" class="btn-huy">
            Hủy đơn hàng
        </button>

    </form>

    <?php } ?>

</div>

</body>
</html>