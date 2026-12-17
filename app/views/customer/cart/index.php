<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ hàng - FashionStore</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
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
            background-color: #f2f2f2;
        }

        .tong-tien {
            text-align: right;
            font-size: 22px;
            margin-top: 20px;
        }

        .canh-bao {
            color: red;
            font-size: 13px;
        }
        .btn-xoa {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn-xoa:hover {
            background-color: #bb2d3b;
        }
    </style>
</head>

<body>

<h1>Giỏ hàng của bạn</h1>

<?php

if (isset($_SESSION['thong_bao_gio_hang'])) {

    echo '<p style="color: blue;">';

    echo htmlspecialchars(
        $_SESSION['thong_bao_gio_hang']
    );

    echo '</p>';

    unset($_SESSION['thong_bao_gio_hang']);
}

?>

<?php

$gioHang = $data['gioHang'];
$tongTien = 0;

if (empty($gioHang)) {
    echo "<p>Giỏ hàng của bạn đang trống.</p>";
} else {

?>

<table>
    <tr>
        <th>STT</th>
        <th>Tên sản phẩm</th>
        <th>Kích thước</th>
        <th>Màu sắc</th>
        <th>Đơn giá</th>
        <th>Số lượng</th>
        <th>Thành tiền</th>

        <td>
            <form action="index.php?page_layout=xoa_giohang"
                method="POST"
                onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này không?');">

                <input type="hidden"
                    name="csrf_token"
                    value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

                <input type="hidden"
                    name="ma_bien_the"
                    value="<?php echo $row['ma_bien_the']; ?>">

                <button type="submit" class="btn-xoa">
                    Xóa
                </button>

            </form>
        </td>

        <th>Thao tác</th>
    </tr>

    <?php

    $stt = 1;

    foreach ($gioHang as $row) {

        // Ưu tiên giá khuyến mãi nếu có
        if ($row['gia_khuyen_mai'] !== null) {
            $donGia = $row['gia_khuyen_mai'];
        } else {
            $donGia = $row['gia_ban'];
        }

        // Tính thành tiền
        $thanhTien = $donGia * $row['so_luong'];

        // Cộng vào tổng tiền giỏ hàng
        $tongTien += $thanhTien;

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
            <?php echo number_format($donGia, 0, ',', '.'); ?> đ
        </td>

        <td>
            <form action="index.php?page_layout=capnhat_giohang"
                method="POST">

                <input type="hidden"
                    name="csrf_token"
                    value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

                <input type="hidden"
                    name="ma_bien_the"
                    value="<?php echo $row['ma_bien_the']; ?>">

                <input type="number"
                    name="so_luong"
                    value="<?php echo $row['so_luong']; ?>"
                    min="1"
                    max="65535"
                    required
                    style="width: 60px;">

                <button type="submit">
                    Cập nhật
                </button>

            </form>

            <?php
            if ($row['trang_thai_san_pham'] == 0 ||
                $row['trang_thai_bien_the'] == 0) {
                echo '<p class="canh-bao">Ngừng kinh doanh</p>';
            } elseif ($row['so_luong'] > $row['so_luong_kha_dung']) {
                echo '<p class="canh-bao">Không đủ hàng</p>';
            }
            ?>
        </td>

        <td>
            <?php echo number_format($thanhTien, 0, ',', '.'); ?> đ
        </td>
    </tr>

    <?php } ?>

</table>

<div class="tong-tien">
    Tạm tính:
    <strong>
        <?php echo number_format($tongTien, 0, ',', '.'); ?> đ
    </strong>
</div>

<div style="text-align: right; margin-top: 20px;">

    <a href="index.php?page_layout=dathang"
       style="background: black;
              color: white;
              padding: 12px 25px;
              text-decoration: none;
              border-radius: 5px;">

        Tiến hành đặt hàng

    </a>

</div>

<?php } ?>

<a href="index.php?page_layout=sanpham">
    Tiếp tục mua sắm
</a>

</body>
</html>