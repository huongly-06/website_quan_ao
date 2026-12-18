<?php

session_start();

require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../../models/Product.php';

$productModel = new Product($conn);

$baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME'], 4), '/');
// Xu ly trang chi tiet san pham
$action = $_GET['action'] ?? 'index';

if ($action === 'detail') {

    $id = filter_input(
        INPUT_GET,
        'id',
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    $product = $id
        ? $productModel->getProductById($id)
        : null;

    $variants = [];
    $images = [];

    if (!$product) {
        http_response_code(404);
    } else {
        $variants = $productModel->getProductVariants($id);
        $images = $productModel->getProductImages($id);
    }
    // Kiem tra trang thai yeu thich
    $canFavorite = false;
    $isFavorite = false;
    $favoriteToken = '';
    $favoriteMessage = '';

    if ($product && !empty($_SESSION['ma_nguoi_dung'])) {

        require_once __DIR__ . '/../../models/User.php';
        require_once __DIR__ . '/../../models/Favorite.php';

        $userId = (int) $_SESSION['ma_nguoi_dung'];

        $userModel = new User($conn);
        $currentUser = $userModel->findById($userId);

        if ($currentUser
            && (int) $currentUser['trang_thai'] === 1
            && $currentUser['vai_tro'] === 'customer') {

            $canFavorite = true;

            $favoriteModel = new Favorite($conn);

            $isFavorite = $favoriteModel->isFavorite(
                $userId,
                $id
            );

            if (empty($_SESSION['favorite_token'])) {

                $_SESSION['favorite_token'] =
                    bin2hex(random_bytes(32));
            }

            $favoriteToken = $_SESSION['favorite_token'];

            $favoriteMessage =
                $_SESSION['favorite_message'] ?? '';

            unset($_SESSION['favorite_message']);

            header('Cache-Control: no-store');
        }
    }
    // Xu ly danh gia san pham
    require_once __DIR__ . '/../../models/Review.php';

    $reviewModel = new Review($conn);

    $reviews = [];
    $canReview = false;
    $hasReviewed = false;
    $reviewToken = '';
    $reviewMessage = '';

    if ($product) {

        // Lay cac danh gia da duoc kiem duyet
        $reviews = $reviewModel->getVisibleReviews($id);

        // Kiem tra tai khoan khach hang
        if (!empty($canFavorite)) {

            $reviewUserId = (int) $_SESSION['ma_nguoi_dung'];

            $canReview = $reviewModel->canReview(
                $reviewUserId,
                $id
            );

            $hasReviewed = $reviewModel->hasReviewed(
                $reviewUserId,
                $id
            );

            if (empty($_SESSION['review_token'])) {
                $_SESSION['review_token'] =
                    bin2hex(random_bytes(32));
            }

            $reviewToken = $_SESSION['review_token'];

            $reviewMessage = $_SESSION['review_message'] ?? '';

            unset($_SESSION['review_message']);
        }
    }
    $contentView = __DIR__ . '/../../views/customer/products/detail.php';

    require __DIR__ . '/../../views/layouts/customer.php';

    exit;
}
// Lay tu khoa tim kiem
$keyword = $_GET['keyword'] ?? '';
$keyword = is_string($keyword) ? trim($keyword) : '';

// Lay cac dieu kien loc
$filters = [
    'keyword' => $keyword
];

foreach (['category', 'brand', 'size', 'color'] as $field) {

    $value = filter_input(
        INPUT_GET,
        $field,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    $filters[$field] = $value ?: '';
}

// Kiem tra khoang gia
$filterError = '';

foreach (['min_price', 'max_price'] as $field) {

    $value = $_GET[$field] ?? '';

    if ($value === '') {
        $filters[$field] = '';

    } elseif (!is_string($value)
        || !is_numeric($value)
        || !is_finite((float) $value)
        || (float) $value < 0) {

        $filters[$field] = '';
        $filterError = 'Khoảng giá không hợp lệ.';

    } else {
        $filters[$field] = (float) $value;
    }
}

if ($filters['min_price'] !== ''
    && $filters['max_price'] !== ''
    && $filters['min_price'] > $filters['max_price']) {

    $filterError = 'Giá tối thiểu không được lớn hơn giá tối đa.';
}

// Lay du lieu cac bo loc
$categories = $productModel->getCategories();
$brands = $productModel->getBrands();
$sizes = $productModel->getSizes();
$colors = $productModel->getColors();

// Lay danh sach san pham
$products = $filterError === ''
    ? $productModel->searchProducts($filters)
    : [];

// Hien thi giao dien
$contentView = __DIR__ . '/../../views/customer/products/index.php';

require __DIR__ . '/../../views/layouts/customer.php';