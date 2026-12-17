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
// Xu ly quen mat khau va dat lai mat khau
if ($action === 'forgot_password' || $action === 'reset_password') {

    header('Referrer-Policy: no-referrer');
    header('Cache-Control: no-store');

    if (empty($_SESSION['reset_csrf'])) {
        $_SESSION['reset_csrf'] = bin2hex(random_bytes(32));
    }

    $csrfToken = $_SESSION['reset_csrf'];
    $error = '';
    $message = '';

    $isPost = $_SERVER['REQUEST_METHOD'] === 'POST';

    $csrfValid = !$isPost || (
        is_string($_POST['csrf_token'] ?? null)
        && hash_equals($csrfToken, $_POST['csrf_token'])
    );

    // Xu ly quen mat khau
    if ($action === 'forgot_password') {

        if ($isPost) {

            $email = trim((string) ($_POST['email'] ?? ''));

            if (!$csrfValid) {
                $error = 'Yeu cau khong hop le.';

            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Email khong hop le.';

            } elseif (time() - ($_SESSION['last_reset_request'] ?? 0) < 60) {
                $error = 'Vui long doi 60 giay truoc khi gui lai.';

            } else {

                $_SESSION['last_reset_request'] = time();

                $token = $userModel->createPasswordResetToken($email);

                if ($token !== null) {

                    $link = 'http://localhost/website_quan_ao/app/controllers/AuthController.php?action=reset_password&token='
                          . urlencode($token);

                    $subject = 'Fashion Store - Reset Password';

                    $body = "Ban da yeu cau dat lai mat khau.\r\n\r\n"
                          . "Nhan vao lien ket sau:\r\n"
                          . $link
                          . "\r\n\r\nLien ket co hieu luc trong 15 phut.";

                    $headers = "From: no-reply@fashion.test\r\n"
                             . "Content-Type: text/plain; charset=UTF-8";

                    if (!@mail($email, $subject, $body, $headers)) {
                        error_log('Password reset email failed.');
                    }
                }

                $message = 'Neu email hop le va da dang ky, lien ket dat lai mat khau se duoc gui.';
            }
        }

        require __DIR__ . '/../views/auth/forgot_password.php';
        exit;
    }

    // Xu ly dat lai mat khau
    if ($action === 'reset_password') {

        $token = $isPost
            ? ($_POST['token'] ?? '')
            : ($_GET['token'] ?? '');

        $token = is_string($token) ? $token : '';

        $tokenValid = $userModel->isPasswordResetTokenValid($token);
        $resetDone = false;

        if (!$tokenValid) {
            $error = 'Lien ket khong hop le hoac da het han.';

        } elseif ($isPost) {

            $password = $_POST['mat_khau'] ?? '';
            $confirmPassword = $_POST['xac_nhan_mat_khau'] ?? '';

            if (!$csrfValid) {
                $error = 'Yeu cau khong hop le.';

            } elseif (!is_string($password) || !is_string($confirmPassword)) {
                $error = 'Mat khau khong hop le.';

            } elseif (strlen($password) < 8 || strlen($password) > 72
                || str_contains($password, "\0")) {
                $error = 'Mat khau phai tu 8 den 72 byte.';

            } elseif ($password !== $confirmPassword) {
                $error = 'Xac nhan mat khau khong khop.';

            } elseif ($userModel->resetPasswordByToken($token, $password)) {

                $message = 'Dat lai mat khau thanh cong!';
                $resetDone = true;
                $tokenValid = false;

                unset($_SESSION['reset_csrf']);

            } else {
                $error = 'Khong the dat lai mat khau.';
            }
        }

        require __DIR__ . '/../views/auth/reset_password.php';
        exit;
    }
    }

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

        // Kiem tra vai tro
        if (!in_array($user['vai_tro'], ['customer', 'admin'], true)) {
            http_response_code(403);
            exit("Vai tro khong hop le");
        }

        session_regenerate_id(true);

        $_SESSION['ma_nguoi_dung'] = $user['ma_nguoi_dung'];
        $_SESSION['ho_ten'] = $user['ho_ten'];
        $_SESSION['vai_tro'] = $user['vai_tro'];

        // Neu la khach hang
        if ($user['vai_tro'] === 'customer') {
            header("Location: customer/HomeController.php");
            exit;
        }

        // Neu la Admin
        if ($user['vai_tro'] === 'admin') {
            header("Location: admin/UserController.php");
            exit;
        }

    } else {

        echo "Email hoac mat khau khong dung";
        exit;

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
