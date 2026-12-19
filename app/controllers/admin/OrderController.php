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

        // Truyền dữ liệu sang View
        $this->view('admin/orders/detail', [
            'donHang' => $donHang,
            'chiTiet' => $chiTiet
        ]);
    }
}