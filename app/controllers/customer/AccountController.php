<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/User.php';

// Khoi tao session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Kiem tra dang nhap
if (empty($_SESSION['ma_nguoi_dung'])) {
    header("Location: ../AuthController.php?action=login");
    exit;
}

// Tao doi tuong User
$userModel = new User($conn);

$id = (int) $_SESSION['ma_nguoi_dung'];
$user = $userModel->findById($id);

// Kiem tra tai khoan
if (!$user || $user['trang_thai'] != 1) {
    session_destroy();
    header("Location: ../AuthController.php?action=login");
    exit;
}

// Tao CSRF token
if (empty($_SESSION['profile_token'])) {
    $_SESSION['profile_token'] = bin2hex(random_bytes(32));
}

// Lay thong bao
$message = $_SESSION['profile_message'] ?? '';
unset($_SESSION['profile_message']);

// Xu ly cap nhat thong tin ca nhan
// Quan ly dia chi
if (($_GET['action'] ?? '') == 'addresses') {

    require_once __DIR__ . '/../../models/Address.php';

    $addressModel = new Address($conn);

    $message = $_SESSION['address_message'] ?? '';
    unset($_SESSION['address_message']);

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $token = $_POST['csrf_token'] ?? '';

        if (!is_string($token) ||
            !hash_equals($_SESSION['profile_token'], $token)) {
            http_response_code(403);
            exit("Yeu cau khong hop le");
        }

        $operation = $_POST['operation'] ?? 'create';

        $addressId = (int) ($_POST['ma_dia_chi'] ?? 0);

        try {

            // Them hoac sua dia chi
            if ($operation == 'create' ||
                $operation == 'update') {

                $name = trim($_POST['ten_nguoi_nhan'] ?? '');
                $phone = trim($_POST['so_dien_thoai'] ?? '');
                $province = trim($_POST['tinh_thanh'] ?? '');
                $district = trim($_POST['quan_huyen'] ?? '');
                $ward = trim($_POST['phuong_xa'] ?? '');
                $detail = trim($_POST['dia_chi_cu_the'] ?? '');

                $district = $district === '' ? null : $district;

                if ($name == '' || $phone == '' ||
                    $province == '' || $ward == '' ||
                    $detail == '') {

                    $message = "Vui lòng nhập đầy đủ thông tin";

                } elseif ($operation == 'create') {

                    $result = $addressModel->create(
                        $id, $name, $phone,
                        $province, $district, $ward, $detail
                    );

                    $message = $result
                        ? "Thêm địa chỉ thành công"
                        : "Thêm địa chỉ thất bại";

                } else {

                    $result = $addressModel->update(
                        $addressId, $id, $name, $phone,
                        $province, $district, $ward, $detail
                    );

                    $message = $result
                        ? "Cập nhật địa chỉ thành công"
                        : "Cập nhật địa chỉ thất bại";
                }
            }

            // Xoa dia chi
            elseif ($operation == 'delete') {

                $result = $addressModel->delete(
                    $addressId, $id
                );

                $message = $result
                    ? "Xóa địa chỉ thành công"
                    : "Xóa địa chỉ thất bại";
            }

            // Dat dia chi mac dinh
            elseif ($operation == 'default') {

                $result = $addressModel->setDefault(
                    $addressId, $id
                );

                $message = $result
                    ? "Đặt địa chỉ mặc định thành công"
                    : "Đặt địa chỉ mặc định thất bại";

            } else {

                $message = "Thao tác không hợp lệ";
            }

        } catch (Throwable $e) {

            $message = "Không thể thực hiện thao tác";
        }

        $_SESSION['address_message'] = $message;

        header("Location: AccountController.php?action=addresses");
        exit;
    }

    $addresses = $addressModel->getByUserId($id);

    require __DIR__ .
        '/../../views/customer/account/addresses.php';

    exit;
}
// Xu ly doi mat khau
if ($_SERVER['REQUEST_METHOD'] == 'POST'
    && ($_POST['operation'] ?? '') == 'change_password') {

    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) ||
        !hash_equals($_SESSION['profile_token'], $token)) {
        http_response_code(403);
        exit("Yeu cau khong hop le");
    }

    $oldPass = $_POST['mat_khau_cu'] ?? '';
    $newPass = $_POST['mat_khau_moi'] ?? '';
    $confirm = $_POST['xac_nhan_mat_khau'] ?? '';

    if ($newPass != $confirm) {

        $message = "Mật khẩu xác nhận không khớp";

    } elseif (strlen($newPass) < 8) {

        $message = "Mật khẩu mới phải có ít nhất 8 ký tự";

    } elseif ($userModel->changePassword(
        $id, $oldPass, $newPass
    )) {

        session_regenerate_id(true);
        $message = "Đổi mật khẩu thành công";

    } else {

        $message = "Mật khẩu cũ không đúng hoặc đổi mật khẩu thất bại";
    }

    $_SESSION['profile_message'] = $message;

    header("Location: AccountController.php");
    exit;
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) ||
        !hash_equals($_SESSION['profile_token'], $token)) {
        http_response_code(403);
        exit("Yeu cau khong hop le");
    }

    $name = trim($_POST['ho_ten'] ?? '');
    $phone = trim($_POST['so_dien_thoai'] ?? '');

    if ($name == '') {
        $message = "Họ tên không được để trống";
    } elseif ($userModel->updateProfile($id, $name, $phone)) {

        $_SESSION['ho_ten'] = $name;

        $_SESSION['profile_message'] =
            "Cập nhật thông tin thành công";

        header("Location: AccountController.php");
        exit;

    } else {
        $message = "Cập nhật thông tin thất bại";
    }
}

// Hien thi giao dien thong tin ca nhan
require __DIR__ . '/../../views/customer/account/profile.php';