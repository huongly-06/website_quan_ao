<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../models/Order.php';

class AdminOrderController extends Controller
{
    // Kiểm tra quyền quản trị viên
    private function kiemTraAdmin($conn)
    {
        if (!isset($_SESSION['ma_nguoi_dung'])) {
            $this->redirect('index.php?page_layout=dangnhap');
        }

        $maNguoiDung = (int)$_SESSION['ma_nguoi_dung'];

        $sql = "SELECT ma_nguoi_dung
                FROM nguoi_dung
                WHERE ma_nguoi_dung = $maNguoiDung
                AND vai_tro = 'admin'
                AND trang_thai = 1";

        $result = mysqli_query($conn, $sql);

        if (!$result || mysqli_num_rows($result) == 0) {

            http_response_code(403);

            echo "Bạn không có quyền truy cập";
            exit;
        }
    }

    // Hiển thị danh sách đơn hàng
    public function index($conn)
    {
        $this->kiemTraAdmin($conn);

        $tuKhoa = trim($_GET['tu_khoa'] ?? '');
        $trangThai = $_GET['trang_thai'] ?? '';

        $trangThaiHopLe = [
            '', 'pending', 'confirmed',
            'packing', 'shipping', 'delivered',
            'cancelled', 'returned'
        ];

        if (!in_array($trangThai, $trangThaiHopLe)) {
            $trangThai = '';
        }

        $order = new Order($conn);

        $danhSachDonHang = $order->layTatCaDonHang(
            $tuKhoa, $trangThai
        );

        $this->view('admin/orders/index', [
            'danhSachDonHang' => $danhSachDonHang,
            'tuKhoa' => $tuKhoa,
            'trangThai' => $trangThai
        ]);
    }

    public function chiTiet($conn)
    {
        // Kiểm tra quyền quản trị viên
        $this->kiemTraAdmin($conn);

        // Nhận mã đơn hàng từ URL
        $maDonHang = filter_var(
            $_GET['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        // Kiểm tra mã đơn hàng
        if ($maDonHang <= 0) {
            $this->redirect(
                'index.php?page_layout=admin_donhang'
            );
        }

        // Khởi tạo Model
        $order = new Order($conn);

        // Lấy thông tin đơn hàng
        $donHang = $order->layDonHangAdmin($maDonHang);

        // Kiểm tra đơn hàng tồn tại
        if (!$donHang) {
            http_response_code(404);

            echo "Không tìm thấy đơn hàng";
            return;
        }

        // Lấy danh sách sản phẩm trong đơn hàng
        $chiTiet = $order->layChiTietDonHang(
            $maDonHang,
            $donHang['ma_nguoi_dung']
        );

        $lichSuTrangThai = $order->layLichSuTrangThai(
            $maDonHang
        );

        // Truyền dữ liệu sang View
        $this->view('admin/orders/detail', [
            'donHang' => $donHang,
            'chiTiet' => $chiTiet,
            'lichSuTrangThai' => $lichSuTrangThai
        ]);
    }

    public function capNhatTrangThai($conn)
    {
        $this->kiemTraAdmin($conn);

        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            http_response_code(405);
            exit('Phương thức không hợp lệ');
        }

        // Kiểm tra CSRF token
        $token = $_POST['csrf_token'] ?? '';

        if (!is_string($token)
            || empty($_SESSION['csrf_token'])
            || !hash_equals($_SESSION['csrf_token'], $token)) {

            http_response_code(403);
            exit('Yêu cầu không hợp lệ');
        }

        $maDonHang = filter_input(
            INPUT_POST,
            'ma_don_hang',
            FILTER_VALIDATE_INT
        );

        $trangThaiMoi = $_POST['trang_thai_moi'] ?? '';

        $maAdmin = (int)$_SESSION['ma_nguoi_dung'];

        if (!$maDonHang || $maDonHang <= 0) {
            exit('Mã đơn hàng không hợp lệ');
        }

        $order = new Order($conn);

        $ketQua = $order->capNhatTrangThaiAdmin(
            $maDonHang,
            $trangThaiMoi,
            $maAdmin
        );

        $_SESSION['thong_bao_don_hang'] = $ketQua;

        $this->redirect(
            'index.php?page_layout=admin_chitiet_donhang&id='
            . $maDonHang
        );
    }

    public function thongKe($conn)
    {
        $this->kiemTraAdmin($conn);

        $nam = filter_input(
            INPUT_GET,
            'nam',
            FILTER_VALIDATE_INT
        );

        if (!$nam || $nam < 2000 || $nam > 2100) {
            $nam = (int)date('Y');
        }

        $order = new Order($conn);

        // Thống kê tổng quan
        $thongKe = $order->thongKeTongQuan();

        // Thống kê theo tháng
        $doanhThuTheoThang =
            $order->thongKeDoanhThuTheoThang($nam);

        // Thống kê sản phẩm bán chạy
        $sanPhamBanChay =
            $order->thongKeSanPhamBanChay($nam);

        // Thống kê lợi nhuận
        $loiNhuan = $order->thongKeLoiNhuan($nam);

        $this->view('admin/orders/statistics', [
            'thongKe' => $thongKe,
            'doanhThuTheoThang' => $doanhThuTheoThang,
            'nam' => $nam,
            'sanPhamBanChay' => $sanPhamBanChay,
            'loiNhuan' => $loiNhuan
        ]);
    }
}