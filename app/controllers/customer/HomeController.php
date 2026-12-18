<?php

require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../../models/Home.php';
require_once __DIR__ . '/../../models/Favorite.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME'], 4), '/');

// Khoi tao Model
$homeModel = new Home($conn);
$favoriteModel = new Favorite($conn);

// Lay danh muc dang duoc chon
$categoryId = max(0, (int) ($_GET['category'] ?? 0));

// Lay du lieu tu database
$categories = $homeModel->getCategories();
$products = $homeModel->getProducts($categoryId);

// Lay danh sach ma san pham yeu thich
$favoriteIds = [];

if (!empty($_SESSION['ma_nguoi_dung'])) {

    $userId = (int) $_SESSION['ma_nguoi_dung'];

    $favorites = $favoriteModel->getByUser($userId);

    foreach ($favorites as $favorite) {

        $favoriteIds[] = (int) $favorite['ma_san_pham'];
    }
}

// Tao token bao ve form
if (empty($_SESSION['favorite_token'])) {
    $_SESSION['favorite_token'] = bin2hex(random_bytes(32));
}

$favoriteToken = $_SESSION['favorite_token'];

// Lay thong bao yeu thich
$message = $_SESSION['favorite_message'] ?? '';
unset($_SESSION['favorite_message']);

// Duong dan giao dien trang chu
$contentView = __DIR__ .
    '/../../views/customer/home/index.php';

// Goi layout
require __DIR__ . '/../../views/layouts/customer.php';