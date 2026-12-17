<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../models/Cart.php';

class CartController extends Controller
{
    public function index($conn)
    {
        // Kiểm tra người dùng đã đăng nhập chưa
        if (!isset($_SESSION['ma_nguoi_dung'])) {
            $this->redirect('index.php?page_layout=dangnhap');
        }

        // Lấy mã người dùng
        $maNguoiDung = $_SESSION['ma_nguoi_dung'];

        // Khởi tạo Model giỏ hàng
        $cart = new Cart($conn);

        // Lấy danh sách sản phẩm
        $gioHang = $cart->layGioHang($maNguoiDung);

        // Truyền dữ liệu sang View
        $this->view('customer/cart/index', [
            'gioHang' => $gioHang
        ]);
    }

    public function them($conn)
    {
        // Kiểm tra đăng nhập
        if (!isset($_SESSION['ma_nguoi_dung'])) {
            $this->redirect('index.php?page_layout=dangnhap');
        }

        // Chỉ nhận dữ liệu từ phương thức POST
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            $this->redirect('index.php?page_layout=giohang');
        }

        // Kiểm tra mã bảo vệ biểu mẫu
        if (!isset($_SESSION['csrf_token'], $_POST['csrf_token'])
            || !is_string($_POST['csrf_token'])
            || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {

            http_response_code(403);
            echo "Yêu cầu không hợp lệ";
            return;
        }

        // Kiểm tra dữ liệu gửi lên
        $maBienThe = filter_var(
            $_POST['ma_bien_the'] ?? null,
            FILTER_VALIDATE_INT
        );

        $soLuong = filter_var(
            $_POST['so_luong'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($maBienThe <= 0 || $soLuong <= 0) {
            $_SESSION['thong_bao_gio_hang'] = "Dữ liệu không hợp lệ";

            $this->redirect('index.php?page_layout=giohang');
        }

        // Lấy mã người dùng đang đăng nhập
        $maNguoiDung = $_SESSION['ma_nguoi_dung'];

        // Gọi Model
        $cart = new Cart($conn);

        $thongBao = $cart->themSanPham(
            $maNguoiDung,
            $maBienThe,
            $soLuong
        );

        // Lưu thông báo vào Session
        $_SESSION['thong_bao_gio_hang'] = $thongBao;

        // Chuyển sang trang giỏ hàng
        $this->redirect('index.php?page_layout=giohang');
    }

    public function capNhat($conn)
    {
        // Kiểm tra đăng nhập
        if (!isset($_SESSION['ma_nguoi_dung'])) {
            $this->redirect('index.php?page_layout=dangnhap');
        }

        // Kiểm tra phương thức gửi dữ liệu
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            $this->redirect('index.php?page_layout=giohang');
        }

        // Kiểm tra mã bảo vệ
        if (!isset($_SESSION['csrf_token'], $_POST['csrf_token'])
            || !is_string($_POST['csrf_token'])
            || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {

            http_response_code(403);
            echo "Yêu cầu không hợp lệ";
            return;
        }

        // Nhận dữ liệu từ form
        $maBienThe = filter_var(
            $_POST['ma_bien_the'] ?? null,
            FILTER_VALIDATE_INT
        );

        $soLuong = filter_var(
            $_POST['so_luong'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($maBienThe <= 0 || $soLuong <= 0) {
            $_SESSION['thong_bao_gio_hang'] = "Dữ liệu không hợp lệ";

            $this->redirect('index.php?page_layout=giohang');
        }

        $maNguoiDung = $_SESSION['ma_nguoi_dung'];

        // Gọi Model
        $cart = new Cart($conn);

        $thongBao = $cart->capNhatSoLuong(
            $maNguoiDung,
            $maBienThe,
            $soLuong
        );

        // Lưu thông báo
        $_SESSION['thong_bao_gio_hang'] = $thongBao;

        // Quay lại giỏ hàng
        $this->redirect('index.php?page_layout=giohang');
    }

    public function xoa($conn)
    {
        // Kiểm tra đăng nhập
        if (!isset($_SESSION['ma_nguoi_dung'])) {
            $this->redirect('index.php?page_layout=dangnhap');
        }

        // Kiểm tra phương thức POST
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            $this->redirect('index.php?page_layout=giohang');
        }

        // Kiểm tra mã bảo vệ
        if (!isset($_SESSION['csrf_token'], $_POST['csrf_token'])
            || !is_string($_POST['csrf_token'])
            || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {

            http_response_code(403);
            echo "Yêu cầu không hợp lệ";
            return;
        }

        // Nhận mã biến thể
        $maBienThe = filter_var(
            $_POST['ma_bien_the'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($maBienThe <= 0) {
            $_SESSION['thong_bao_gio_hang'] = "Dữ liệu không hợp lệ";

            $this->redirect('index.php?page_layout=giohang');
        }

        // Lấy mã người dùng
        $maNguoiDung = $_SESSION['ma_nguoi_dung'];

        // Gọi Model
        $cart = new Cart($conn);

        $thongBao = $cart->xoaSanPham(
            $maNguoiDung,
            $maBienThe
        );

        // Lưu thông báo
        $_SESSION['thong_bao_gio_hang'] = $thongBao;

        // Quay lại giỏ hàng
        $this->redirect('index.php?page_layout=giohang');
    }
}