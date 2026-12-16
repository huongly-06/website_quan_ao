<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
// Goi file ket noi database va model User
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/User.php';

// Khoi tao session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Tao doi tuong User
$userModel = new User($conn);

// Lay hanh dong tu URL
$action = $_GET['action'] ?? 'login';

// Xu ly dang ky
if ($action == 'register' && $_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = trim($_POST['ho_ten'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['mat_khau'] ?? '';
    $confirm = $_POST['xac_nhan_mat_khau'] ?? '';
    $phone = trim($_POST['so_dien_thoai'] ?? '');

    if ($password != $confirm) {
        echo "Mat khau xac nhan khong khop";
        exit;
    }

    if ($name == '' || !filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($password) < 8) {
        echo "Thong tin dang ky khong hop le";
        exit;
    }

    $result = $userModel->register(
        $email, $password, $name, $phone
    );

    if ($result) {
        header("Location: AuthController.php?action=login");
        exit;
    } else {
        echo "Dang ky that bai hoac email da ton tai";
    }
}

// Xu ly dang nhap
elseif ($action == 'login' && $_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['mat_khau'] ?? '';

    $user = $userModel->login($email, $password);

    if ($user) {
        session_regenerate_id(true);

        $_SESSION['ma_nguoi_dung'] = $user['ma_nguoi_dung'];
        $_SESSION['ho_ten'] = $user['ho_ten'];
        $_SESSION['vai_tro'] = $user['vai_tro'];

        if ($user['vai_tro'] == 'customer') {
            header("Location: customer/HomeController.php");
            exit;
        }

        echo "Dang nhap thanh cong";
    } else {
        echo "Email hoac mat khau khong dung";
    }
}

// Xu ly dang xuat
elseif ($action == 'logout') {

    $_SESSION = array();
    session_destroy();

    header("Location: AuthController.php?action=login");
    exit;
}

// Hien thi form dang ky
elseif ($action == 'register') {
    require __DIR__ . '/../views/auth/register.php';
}

// Hien thi form dang nhap
elseif ($action == 'login') {
    require __DIR__ . '/../views/auth/login.php';
}
?>
