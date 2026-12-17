<?php

session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../models/Product.php';
require_once __DIR__ . '/../../models/Review.php';

// Chi chap nhan phuong thuc POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Phuong thuc khong hop le');
}

// Kiem tra dang nhap
if (empty($_SESSION['ma_nguoi_dung'])) {
    header('Location: ../AuthController.php?action=login');
    exit;
}

$userId = (int) $_SESSION['ma_nguoi_dung'];

$userModel = new User($conn);
$productModel = new Product($conn);
$reviewModel = new Review($conn);

$user = $userModel->findById($userId);

// Kiem tra tai khoan khach hang
if (!$user ||
    (int) $user['trang_thai'] !== 1 ||
    $user['vai_tro'] !== 'customer') {

    http_response_code(403);
    exit('Ban khong co quyen thuc hien');
}

// Kiem tra CSRF token
$token = $_POST['csrf_token'] ?? '';

if (
    empty($_SESSION['review_token']) ||
    !is_string($token) ||
    !hash_equals($_SESSION['review_token'], $token)
) {
    http_response_code(403);
    exit('Yeu cau khong hop le');
}

// Lay du lieu form
$productId = filter_input(
    INPUT_POST,
    'ma_san_pham',
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

$stars = filter_input(
    INPUT_POST,
    'so_sao',
    FILTER_VALIDATE_INT
);

$content = $_POST['noi_dung'] ?? '';
$content = is_string($content) ? trim($content) : '';

// Kiem tra san pham
if (!$productId ||
    !$productModel->getProductById($productId)) {

    http_response_code(404);
    exit('San pham khong ton tai');
}

// Kiem tra dieu kien danh gia
if ($stars === false || $stars === null ||
    $stars < 1 || $stars > 5) {

    $message = 'Vui lòng chọn từ 1 đến 5 sao.';

} elseif (
    preg_match('/\A.{1,1000}\z/us', $content) !== 1
) {

    $message = 'Nội dung đánh giá phải từ 1 đến 1000 ký tự.';

} elseif (!$reviewModel->canReview($userId, $productId)) {

    $message = 'Bạn chỉ được đánh giá sản phẩm đã nhận hàng thành công.';

} elseif ($reviewModel->hasReviewed($userId, $productId)) {

    $message = 'Bạn đã đánh giá sản phẩm này rồi.';

} elseif ($reviewModel->addReview(
    $userId,
    $productId,
    $stars,
    $content
)) {

    $message = 'Gửi đánh giá thành công. Vui lòng chờ kiểm duyệt.';

} else {

    $message = 'Gửi đánh giá thất bại.';
}

$_SESSION['review_message'] = $message;

// Quay lai trang chi tiet san pham
header(
    'Location: ProductController.php?action=detail&id='
    . $productId . '#reviews'
);

exit;