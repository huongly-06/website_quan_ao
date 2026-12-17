<?php

require_once __DIR__ . '/../config/database.php';

// Kết nối cơ sở dữ liệu
$conn = new mysqli(
    DB_HOST,
    DB_USER,
    DB_PASS,
    DB_NAME
);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối cơ sở dữ liệu thất bại");
}

// Thiết lập bảng mã tiếng Việt
mysqli_set_charset($conn, DB_CHARSET);