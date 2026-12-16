<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Home.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME'], 4), '/');

// Khoi tao Model
$homeModel = new Home($conn);

// Lay danh muc dang duoc chon
$categoryId = max(0, (int) ($_GET['category'] ?? 0));

// Lay du lieu tu database
$categories = $homeModel->getCategories();

$products = $homeModel->getProducts($categoryId);

// Duong dan giao dien trang chu
$contentView = __DIR__ .
    '/../../views/customer/home/index.php';

// Goi layout
require __DIR__ . '/../../views/layouts/customer.php';