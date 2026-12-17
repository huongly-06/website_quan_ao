<?php

session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../models/AdminCustomer.php';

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
    exit('Ban khong co quyen truy cap trang quan tri');
}

header('Cache-Control: no-store');

$customerModel = new AdminCustomer($conn);

$baseUrl = rtrim(
    dirname($_SERVER['SCRIPT_NAME'], 4),
    '/'
);

// Tao CSRF token
if (empty($_SESSION['admin_customer_token'])) {
    $_SESSION['admin_customer_token'] =
        bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['admin_customer_token'];

// Xu ly khoa va mo khoa tai khoan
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
        'ma_nguoi_dung',
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    $status = filter_input(
        INPUT_POST,
        'trang_thai',
        FILTER_VALIDATE_INT
    );

    if (!$id || !in_array($status, [0, 1], true)) {

        $message = 'Dữ liệu không hợp lệ.';

    } elseif ($customerModel->updateStatus($id, $status)) {

        $message = $status === 0
            ? 'Khóa tài khoản thành công.'
            : 'Mở khóa tài khoản thành công.';

    } else {

        $message = 'Không có thay đổi hoặc tài khoản không tồn tại.';
    }

    $_SESSION['admin_customer_message'] = $message;

    header('Location: UserController.php');
    exit;
}

// Lay tu khoa tim kiem
$keyword = $_GET['keyword'] ?? '';

$keyword = is_string($keyword)
    ? trim($keyword)
    : '';

// Lay danh sach khach hang
$customers = $customerModel->getCustomers($keyword);

// Lay thong bao
$message = $_SESSION['admin_customer_message'] ?? '';

unset($_SESSION['admin_customer_message']);

// Hien thi giao dien
require __DIR__ . '/../../views/admin/users/index.php';