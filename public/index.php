<?php

// Khởi tạo session
session_start();

// Tạo mã bảo vệ biểu mẫu
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Gọi các file core
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Model.php';
require_once __DIR__ . '/../app/core/Controller.php';
require_once __DIR__ . '/../app/core/Router.php';

// Xác định trang người dùng yêu cầu
if (isset($_GET['page_layout'])) {
    $page = $_GET['page_layout'];
} else {
    $page = 'trangchu';
}

// Khởi tạo Router
$router = new Router();

// Điều hướng trang
$router->dispatch($page, $conn);
