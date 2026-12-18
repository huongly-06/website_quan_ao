<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt hàng - FashionStore</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background: #f5f5f5;
        }

        .checkout {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
        }

        .thong-tin,
        .don-hang {
            flex: 1;
            min-width: 280px;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group input:not([type="radio"]),
        textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        .tong-tien {
            color: #dc3545;
            font-size: 22px;
        }

        .btn-dat-hang {
            background: black;
            color: white;
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 5px;
        }

        .btn-dat-hang:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
    </style>

</head>

<body>

<h1>Đặt hàng</h1>

<?php

if (isset($_SESSION['thong_bao_dat_hang'])) {

    echo '<p style="color: red;">';

    echo htmlspecialchars(
        $_SESSION['thong_bao_dat_hang']
    );

    echo '</p>';

    unset($_SESSION['thong_bao_dat_hang']);
}

?>

<form action="index.php?page_layout=tao_donhang"
      method="POST">

    <input type="hidden"
           name="csrf_token"
           value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

    <div class="checkout">

        <!-- Thông tin giao hàng -->
        <div class="thong-tin">

            <h2>Thông tin giao hàng</h2>

            <div class="form-group">
                <label>Họ tên người nhận</label>

                <input type="text"
                       name="ten_nguoi_nhan"
                       maxlength="150"
                       required>
            </div>

            <div class="form-group">
                <label>Số điện thoại</label>

                <input type="tel"
                       name="sdt_nguoi_nhan"
                       maxlength="20"
                       required>
            </div>

            <div class="form-group">
                <label>Địa chỉ giao hàng</label>

                <textarea name="dia_chi_giao_hang"
                          rows="3"
                          maxlength="500"
                          required></textarea>
            </div>

            <div class="form-group">
                <label>Ghi chú đơn hàng</label>

                <textarea name="ghi_chu"
                          rows="3"
                          maxlength="500"></textarea>
            </div>

            <h2>Phương thức thanh toán</h2>

            <div class="form-group">

                <label>
                    <input type="radio"
                           name="phuong_thuc_thanh_toan"
                           value="cod"
                           checked>

                    Thanh toán khi nhận hàng (COD)
                </label>

            </div>

        </div>

        <!-- Thông tin đơn hàng -->
        <div class="don-hang">

            <h2>Đơn hàng của bạn</h2>

            <table>

                <tr>
                    <th>Sản phẩm</th>
                    <th>SL</th>
                    <th>Thành tiền</th>
                </tr>

                <?php

                foreach ($data['gioHang'] as $row) {

                    if ($row['gia_khuyen_mai'] !== null) {
                        $donGia = $row['gia_khuyen_mai'];
                    } else {
                        $donGia = $row['gia_ban'];
                    }

                    $thanhTien = $donGia * $row['so_luong'];

                ?>

                <tr>

                    <td>
                        <?php
                        echo htmlspecialchars($row['ten_san_pham']);
                        ?>

                        <br>

                        <small>
                            <?php
                            echo htmlspecialchars($row['ten_kich_thuoc']);
                            ?>

                            /

                            <?php
                            echo htmlspecialchars($row['ten_mau_sac']);
                            ?>
                        </small>
                    </td>

                    <td>
                        <?php echo $row['so_luong']; ?>
                    </td>

                    <td>
                        <?php
                        echo number_format($thanhTien, 0, ',', '.');
                        ?> đ
                    </td>

                </tr>

                <?php } ?>

            </table>

            <p>
                Tiền hàng:

                <?php
                echo number_format($data['tienHang'], 0, ',', '.');
                ?> đ
            </p>

            <p>
                Phí vận chuyển:

                <?php
                echo number_format($data['phiVanChuyen'], 0, ',', '.');
                ?> đ
            </p>

            <hr>

            <p class="tong-tien">

                Tổng thanh toán:

                <strong>
                    <?php
                    echo number_format(
                        $data['tongThanhToan'], 0, ',', '.'
                    );
                    ?> đ
                </strong>

            </p>

            <button type="submit" class="btn-dat-hang">
                Đặt hàng
            </button>

        </div>

    </div>

</form>

<p>
    <a href="index.php?page_layout=giohang">
        Quay lại giỏ hàng
    </a>
</p>

</body>

</html>