<?php

session_start();

require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../models/Product.php';
require_once __DIR__ . '/../../models/Favorite.php';

// Kiem tra dang nhap
if (empty($_SESSION['ma_nguoi_dung'])) {
    header('Location: ../AuthController.php?action=login');
    exit;
}

$userId = (int) $_SESSION['ma_nguoi_dung'];

$userModel = new User($conn);
$user = $userModel->findById($userId);

// Kiem tra quyen truy cap
if (!$user
    || (int) $user['trang_thai'] !== 1
    || $user['vai_tro'] !== 'customer') {

    http_response_code(403);
    exit('Bạn không có quyền truy cập.');
}

$favoriteModel = new Favorite($conn);
$productModel = new Product($conn);

$baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME'], 4), '/');

// Tao CSRF token
if (empty($_SESSION['favorite_token'])) {
    $_SESSION['favorite_token'] = bin2hex(random_bytes(32));
}

$favoriteToken = $_SESSION['favorite_token'];

// Xu ly them va xoa san pham yeu thich
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token)
        || !hash_equals($favoriteToken, $token)) {

        http_response_code(403);
        exit('Yêu cầu không hợp lệ.');
    }

    $productId = filter_input(
        INPUT_POST,
        'ma_san_pham',
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    $operation = $_POST['operation'] ?? '';

    if (!$productId) {
        http_response_code(400);
        exit('Mã sản phẩm không hợp lệ.');
    }

    if ($operation === 'add') {

        if ($productModel->getProductById($productId)
            && $favoriteModel->add($userId, $productId)) {

            $_SESSION['favorite_message'] =
                'Đã thêm sản phẩm vào yêu thích.';

        } else {

            $_SESSION['favorite_message'] =
                'Không thể thêm sản phẩm.';
        }

    } elseif ($operation === 'remove') {

        if ($favoriteModel->remove($userId, $productId)) {

            $_SESSION['favorite_message'] =
                'Đã xóa sản phẩm khỏi yêu thích.';

        } else {

            $_SESSION['favorite_message'] =
                'Không thể xóa sản phẩm.';
        }

    } else {

        http_response_code(400);
        exit('Thao tác không hợp lệ.');
    }

    if (($_POST['return_to'] ?? '') === 'detail') {

        header(
            'Location: ProductController.php?action=detail&id='
            . $productId
        );

    } elseif (($_POST['return_to'] ?? '') === 'home') {
        
        $categoryId = (int) ($_POST['category'] ?? 0);
        
        if ($categoryId > 0) {
        
            header(
                'Location: HomeController.php?category='
                . $categoryId . '#products'
            );
        
        } else {
        
            header('Location: HomeController.php#products');
        }
        
    } else {
        
        header('Location: FavoriteController.php');
    }
        exit;
    }

    

// Lay danh sach yeu thich
$products = $favoriteModel->getByUser($userId);

$message = $_SESSION['favorite_message'] ?? '';

unset($_SESSION['favorite_message']);

header('Cache-Control: no-store');

// Hien thi giao dien
$contentView = __DIR__ . '/../../views/customer/account/favorites.php';

require __DIR__ . '/../../views/layouts/customer.php';