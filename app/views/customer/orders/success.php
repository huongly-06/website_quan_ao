<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Đặt hàng thành công - FashionStore</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }

        .success-box {
            max-width: 500px;
            margin: 100px auto;
            padding: 40px;
            text-align: center;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px #ddd;
        }

        .icon-success {
            color: green;
            font-size: 60px;
        }

        .ma-don-hang {
            font-size: 20px;
            font-weight: bold;
        }

        .btn {
            display: inline-block;
            padding: 12px 25px;
            background: black;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 15px;
        }
    </style>

</head>

<body>

<div class="success-box">

    <div class="icon-success">&#10004;</div>

    <h1>Đặt hàng thành công!</h1>

    <p>Cảm ơn bạn đã mua sắm tại FashionStore.</p>

    <p>Mã đơn hàng của bạn:</p>

    <p class="ma-don-hang">
        <?php
        echo htmlspecialchars(
            $data['donHang']['ma_tra_cuu']
        );
        ?>
    </p>

    <p>Đơn hàng đang chờ xác nhận.</p>

    <p>Phương thức thanh toán: COD</p>

    <a href="index.php?page_layout=sanpham" class="btn">
        Tiếp tục mua sắm
    </a>

    <a href="index.php?page_layout=donhang" class="btn">
        Xem đơn hàng của tôi
    </a>

</div>

</body>
</html>