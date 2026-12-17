<?php

session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../models/AdminReview.php';

// Kiem tra dang nhap
if (empty($_SESSION['ma_nguoi_dung'])) {
    header('Location: ../AuthController.php?action=login');
    exit;
}

$userModel = new User($conn);

$admin = $userModel->findById(
    (int) $_SESSION['ma_nguoi_dung']
);

// Kiem tra quyen Admin
if (!$admin ||
    $admin['vai_tro'] !== 'admin' ||
    (int) $admin['trang_thai'] !== 1) {

    http_response_code(403);
    exit('Ban khong co quyen truy cap');
}

header('Cache-Control: no-store');

$reviewModel = new AdminReview($conn);

$baseUrl = rtrim(
    dirname($_SERVER['SCRIPT_NAME'], 4),
    '/'
);

// Tao CSRF token
if (empty($_SESSION['admin_review_token'])) {
    $_SESSION['admin_review_token'] =
        bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['admin_review_token'];

// Xu ly duyet hoac an danh gia
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($csrfToken, $token)
    ) {
        http_response_code(403);
        exit('Yeu cau khong hop le');
    }

    $id = filter_input(
        INPUT_POST,
        'ma_danh_gia',
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    $status = filter_input(
        INPUT_POST,
        'hien_thi',
        FILTER_VALIDATE_INT
    );

    if (!$id || !in_array($status, [0, 1], true)) {

        $message = 'Dữ liệu không hợp lệ.';

    } elseif ($reviewModel->updateVisibility($id, $status)) {

        $message = $status === 1
            ? 'Duyệt đánh giá thành công.'
            : 'Ẩn đánh giá thành công.';

    } else {

        $message = 'Không có thay đổi hoặc đánh giá không tồn tại.';
    }

    $_SESSION['admin_review_message'] = $message;

    header('Location: ReviewController.php');
    exit;
}

// Loc danh gia
$filter = $_GET['status'] ?? 'all';

if (!in_array($filter, ['all', '0', '1'], true)) {
    $filter = 'all';
}

$status = $filter === 'all'
    ? -1
    : (int) $filter;

$reviews = $reviewModel->getReviews($status);

$message = $_SESSION['admin_review_message'] ?? '';

unset($_SESSION['admin_review_message']);

// Hien thi giao dien
require __DIR__ . '/../../views/admin/reviews/index.php';