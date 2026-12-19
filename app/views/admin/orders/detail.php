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

    <h1>Quản lý chi tiết đơn hàng</h1>

    <p>
        <strong>Khách hàng:</strong>

        <?php
        echo htmlspecialchars(
            $donHang['ho_ten_khach_hang']
        );
        ?>
    </p>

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

        .btn-cap-nhat {
            background-color: #198754;
            color: white;
            padding: 12px 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 15px;
        }

        .btn-cap-nhat:hover {
            background-color: #146c43;
        }

        .thong-bao-thanh-cong {
            background-color: #d1e7dd;
            color: #0f5132;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .thong-bao-loi {
            background-color: #f8d7da;
            color: #842029;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
    </style>

</head>

<body>

<div class="container">

    <h1>Chi tiết đơn hàng</h1>

    <?php if (isset($_SESSION['thong_bao_don_hang'])) { ?>

        <?php
        $thongBao = $_SESSION['thong_bao_don_hang'];
        ?>

        <div class="<?php echo $thongBao['success']
            ? 'thong-bao-thanh-cong'
            : 'thong-bao-loi'; ?>">

            <?php echo htmlspecialchars($thongBao['message']); ?>

        </div>

        <?php unset($_SESSION['thong_bao_don_hang']); ?>

    <?php } ?>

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

    <h2>Lịch sử xử lý đơn hàng</h2>

    <?php
    $lichSuTrangThai = $data['lichSuTrangThai'] ?? [];

    $tenTrangThaiLichSu = [
        'pending' => 'Chờ xác nhận',
        'confirmed' => 'Đã xác nhận',
        'packing' => 'Đang đóng gói',
        'shipping' => 'Đang giao hàng',
        'delivered' => 'Đã giao hàng',
        'cancelled' => 'Đã hủy',
        'returned' => 'Đã trả hàng'
    ];
    ?>

    <table>
        <thead>
            <tr>
                <th>STT</th>
                <th>Trạng thái cũ</th>
                <th>Trạng thái mới</th>
                <th>Người thực hiện</th>
                <th>Thời gian</th>
                <th>Ghi chú</th>
            </tr>
        </thead>

        <tbody>

            <?php if (empty($lichSuTrangThai)) { ?>

                <tr>
                    <td colspan="6">
                        Chưa có lịch sử xử lý đơn hàng
                    </td>
                </tr>

            <?php } else { ?>

                <?php foreach ($lichSuTrangThai as $i => $ls) { ?>

                    <tr>
                        <td><?php echo $i + 1; ?></td>

                        <td>
                            <?php
                            echo htmlspecialchars(
                                $tenTrangThaiLichSu[
                                    $ls['trang_thai_cu']
                                ] ?? ($ls['trang_thai_cu'] ?? '-')
                            );
                            ?>
                        </td>

                        <td>
                            <?php
                            echo htmlspecialchars(
                                $tenTrangThaiLichSu[
                                    $ls['trang_thai_moi']
                                ] ?? $ls['trang_thai_moi']
                            );
                            ?>
                        </td>

                        <td>
                            <?php
                            echo htmlspecialchars(
                                $ls['nguoi_thuc_hien'] ?? 'Hệ thống'
                            );
                            ?>
                        </td>

                        <td>
                            <?php
                            echo date(
                                'd/m/Y H:i',
                                strtotime($ls['ngay_thay_doi'])
                            );
                            ?>
                        </td>

                        <td>
                            <?php
                            echo htmlspecialchars(
                                $ls['ghi_chu'] ?? ''
                            );
                            ?>
                        </td>
                    </tr>

                <?php } ?>

            <?php } ?>

        </tbody>
    </table>

    <a href="index.php?page_layout=admin_donhang" class="btn">
        Quay lại quản lý đơn hàng
    </a>

    <?php
    $trangThaiHienTai = $donHang['trang_thai_don_hang'];

    $trangThaiTiepTheo = '';
    $tenNut = '';

    if ($trangThaiHienTai == 'pending') {

        $trangThaiTiepTheo = 'confirmed';
        $tenNut = 'Xác nhận đơn hàng';

    } elseif ($trangThaiHienTai == 'confirmed') {

        $trangThaiTiepTheo = 'packing';
        $tenNut = 'Chuyển sang đóng gói';

    } elseif ($trangThaiHienTai == 'packing') {

    $trangThaiTiepTheo = 'shipping';
    $tenNut = 'Xuất kho và giao hàng';

    } elseif ($trangThaiHienTai == 'shipping'
        && $donHang['phuong_thuc_thanh_toan'] == 'cod'
        && $donHang['trang_thai_thanh_toan'] == 'unpaid') {

        $trangThaiTiepTheo = 'delivered';
        $tenNut = 'Xác nhận đã giao hàng và thu tiền COD';
    }
    ?>

    <?php if ($trangThaiTiepTheo != '') { ?>

        <form action="index.php?page_layout=admin_capnhat_trangthai"
            method="POST"
            style="display: inline-block;"
            onsubmit="return confirm(
                '<?php echo $trangThaiTiepTheo == "delivered"
                    ? "Bạn xác nhận đã giao hàng và thu đủ tiền COD?"
                    : "Bạn có chắc muốn cập nhật trạng thái?"; ?>'
            );"

            <input type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

            <input type="hidden"
                name="ma_don_hang"
                value="<?php echo $donHang['ma_don_hang']; ?>">

            <input type="hidden"
                name="trang_thai_moi"
                value="<?php echo $trangThaiTiepTheo; ?>">

            <button type="submit" class="btn-cap-nhat">
                <?php echo $tenNut; ?>
            </button>

        </form>

    <?php } ?>

</div>

</body>
</html>