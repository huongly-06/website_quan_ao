<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../models/Cart.php';
require_once __DIR__ . '/../../models/Order.php';

class OrderController extends Controller
{
    public function checkout($conn)
    {
        // Kiểm tra đăng nhập
        if (!isset($_SESSION['ma_nguoi_dung'])) {
            $this->redirect('index.php?page_layout=dangnhap');
        }

        // Lấy mã người dùng
        $maNguoiDung = $_SESSION['ma_nguoi_dung'];

        // Lấy dữ liệu giỏ hàng
        $cart = new Cart($conn);
        $gioHang = $cart->layGioHang($maNguoiDung);

        // Kiểm tra giỏ hàng trống
        if (empty($gioHang)) {
            $_SESSION['thong_bao_gio_hang'] =
                "Giỏ hàng của bạn đang trống";

            $this->redirect('index.php?page_layout=giohang');
        }
        

        $tienHang = 0;

        foreach ($gioHang as $row) {

            // Kiểm tra sản phẩm và tồn kho
            if ($row['trang_thai_san_pham'] == 0
                || $row['trang_thai_bien_the'] == 0
                || $row['so_luong'] > $row['so_luong_kha_dung']) {

                $_SESSION['thong_bao_gio_hang'] =
                    "Vui lòng kiểm tra lại sản phẩm trong giỏ hàng";

                $this->redirect('index.php?page_layout=giohang');
            }

            // Xác định giá sản phẩm
            if ($row['gia_khuyen_mai'] !== null) {
                $donGia = $row['gia_khuyen_mai'];
            } else {
                $donGia = $row['gia_ban'];
            }

            // Tính tổng tiền hàng
            $tienHang += $donGia * $row['so_luong'];
        }

        // Phí vận chuyển cố định
        $phiVanChuyen = 30000;

        // Tổng tiền cần thanh toán
        $tongThanhToan = $tienHang + $phiVanChuyen;

        // Truyền dữ liệu sang View
        $this->view('customer/orders/checkout', [
            'gioHang' => $gioHang,
            'tienHang' => $tienHang,
            'phiVanChuyen' => $phiVanChuyen,
            'tongThanhToan' => $tongThanhToan
        ]);
    }

    public function datHang($conn)
    {
        // Kiểm tra đăng nhập
        if (!isset($_SESSION['ma_nguoi_dung'])) {
            $this->redirect('index.php?page_layout=dangnhap');
        }

        // Kiểm tra phương thức gửi dữ liệu
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            $this->redirect('index.php?page_layout=dathang');
        }

        // Kiểm tra mã bảo vệ biểu mẫu
        if (!isset($_SESSION['csrf_token'], $_POST['csrf_token'])
            || !is_string($_POST['csrf_token'])
            || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {

            http_response_code(403);
            echo "Yêu cầu không hợp lệ";
            return;
        }

        // Lấy mã người dùng đang đăng nhập
        $maNguoiDung = $_SESSION['ma_nguoi_dung'];

        // Nhận thông tin từ form đặt hàng
        $tenNguoiNhan = $_POST['ten_nguoi_nhan'] ?? '';
        $sdtNguoiNhan = $_POST['sdt_nguoi_nhan'] ?? '';
        $diaChiGiaoHang = $_POST['dia_chi_giao_hang'] ?? '';
        $ghiChu = $_POST['ghi_chu'] ?? '';
        $phuongThucThanhToan =
            $_POST['phuong_thuc_thanh_toan'] ?? 'cod';

        // Kiểm tra kiểu dữ liệu
        if (!is_string($tenNguoiNhan)
            || !is_string($sdtNguoiNhan)
            || !is_string($diaChiGiaoHang)
            || !is_string($ghiChu)
            || !is_string($phuongThucThanhToan)) {

            echo "Dữ liệu không hợp lệ";
            return;
        }

        // Loại bỏ khoảng trắng thừa
        $tenNguoiNhan = trim($tenNguoiNhan);
        $sdtNguoiNhan = trim($sdtNguoiNhan);
        $diaChiGiaoHang = trim($diaChiGiaoHang);
        $ghiChu = trim($ghiChu);

        // Kiểm tra thông tin bắt buộc
        if (empty($tenNguoiNhan)
            || empty($sdtNguoiNhan)
            || empty($diaChiGiaoHang)
            || mb_strlen($tenNguoiNhan) > 150
            || mb_strlen($sdtNguoiNhan) > 20
            || mb_strlen($diaChiGiaoHang) > 500
            || mb_strlen($ghiChu) > 500) {

            $_SESSION['thong_bao_dat_hang'] =
                "Vui lòng nhập thông tin giao hàng hợp lệ";

            $this->redirect('index.php?page_layout=dathang');
        }

        // Kiểm tra số điện thoại
        if (!preg_match('/^[0-9+(). -]{8,20}$/', $sdtNguoiNhan)
            || strlen(preg_replace('/\D/', '', $sdtNguoiNhan)) < 8) {

            $_SESSION['thong_bao_dat_hang'] =
                "Số điện thoại không hợp lệ";

            $this->redirect('index.php?page_layout=dathang');
        }

        // Khởi tạo Model đơn hàng
        $order = new Order($conn);

        // Gọi hàm tạo đơn hàng
        $ketQua = $order->taoDonHang(
            $maNguoiDung,
            $tenNguoiNhan,
            $sdtNguoiNhan,
            $diaChiGiaoHang,
            $ghiChu,
            $phuongThucThanhToan
        );

        // Kiểm tra kết quả đặt hàng
        if ($ketQua['success']) {

            $_SESSION['don_hang_vua_dat'] = [
                'ma_nguoi_dung' => $maNguoiDung,
                'ma_don_hang' => $ketQua['ma_don_hang'],
                'ma_tra_cuu' => $ketQua['ma_tra_cuu']
            ];

            $this->redirect(
                'index.php?page_layout=dathang_thanhcong'
            );

        } else {

            $_SESSION['thong_bao_gio_hang'] =
                $ketQua['message'];

            $this->redirect('index.php?page_layout=giohang');
        }
    }

    public function thanhCong()
    {
        // Kiểm tra đăng nhập
        if (!isset($_SESSION['ma_nguoi_dung'])) {
            $this->redirect('index.php?page_layout=dangnhap');
        }

        // Kiểm tra thông tin đơn hàng vừa đặt
        if (!isset($_SESSION['don_hang_vua_dat'])
            || $_SESSION['don_hang_vua_dat']['ma_nguoi_dung']
                != $_SESSION['ma_nguoi_dung']) {

            $this->redirect('index.php?page_layout=giohang');
        }

        // Hiển thị giao diện thành công
        $this->view('customer/orders/success', [
            'donHang' => $_SESSION['don_hang_vua_dat']
        ]);
    }

    public function index($conn)
    {
        // Kiểm tra đăng nhập
        if (!isset($_SESSION['ma_nguoi_dung'])) {
            $this->redirect('index.php?page_layout=dangnhap');
        }

        // Lấy mã người dùng
        $maNguoiDung = $_SESSION['ma_nguoi_dung'];

        // Khởi tạo Model
        $order = new Order($conn);

        // Lấy danh sách đơn hàng
        $danhSachDonHang =
            $order->layDanhSachDonHang($maNguoiDung);

        // Truyền dữ liệu sang View
        $this->view('customer/orders/index', [
            'danhSachDonHang' => $danhSachDonHang
        ]);
    }

    public function chiTiet($conn)
    {
        // Kiểm tra đăng nhập
        if (!isset($_SESSION['ma_nguoi_dung'])) {
            $this->redirect('index.php?page_layout=dangnhap');
        }

        // Lấy mã người dùng
        $maNguoiDung = $_SESSION['ma_nguoi_dung'];

        // Lấy mã đơn hàng từ URL
        $maDonHang = filter_var(
            $_GET['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        // Kiểm tra mã đơn hàng
        if ($maDonHang <= 0) {
            $this->redirect('index.php?page_layout=donhang');
        }

        // Khởi tạo Model
        $order = new Order($conn);

        // Lấy thông tin đơn hàng
        $donHang = $order->layDonHang(
            $maDonHang,
            $maNguoiDung
        );

        $lichSuTrangThai = $order->layLichSuTrangThai(
            $maDonHang,
            $maNguoiDung
        );

        // Kiểm tra đơn hàng có tồn tại không
        if (!$donHang) {
            http_response_code(404);

            echo "Không tìm thấy đơn hàng";
            return;
        }

        // Lấy chi tiết sản phẩm
        $chiTiet = $order->layChiTietDonHang(
            $maDonHang,
            $maNguoiDung
        );

        // Truyền dữ liệu sang View
        $this->view('customer/orders/detail', [
            'donHang' => $donHang,
            'chiTiet' => $chiTiet,
            'lichSuTrangThai' => $lichSuTrangThai
        ]);
    }

    public function huy($conn)
    {
        // Kiểm tra đăng nhập
        if (!isset($_SESSION['ma_nguoi_dung'])) {
            $this->redirect('index.php?page_layout=dangnhap');
        }

        // Chỉ nhận dữ liệu POST
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            $this->redirect('index.php?page_layout=donhang');
        }

        // Kiểm tra mã bảo vệ biểu mẫu
        if (!isset($_SESSION['csrf_token'], $_POST['csrf_token'])
            || !is_string($_POST['csrf_token'])
            || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {

            http_response_code(403);
            echo "Yêu cầu không hợp lệ";
            return;
        }

        // Lấy mã người dùng
        $maNguoiDung = $_SESSION['ma_nguoi_dung'];

        // Nhận mã đơn hàng
        $maDonHang = filter_var(
            $_POST['ma_don_hang'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($maDonHang <= 0) {

            $_SESSION['thong_bao_don_hang'] =
                "Mã đơn hàng không hợp lệ";

            $this->redirect('index.php?page_layout=donhang');
        }

        // Khởi tạo Model
        $order = new Order($conn);

        // Gọi chức năng hủy đơn hàng
        $ketQua = $order->huyDonHang(
            $maDonHang,
            $maNguoiDung
        );

        // Xóa thông tin đặt hàng thành công cũ nếu đơn đã bị hủy
        if ($ketQua['success']
            && isset($_SESSION['don_hang_vua_dat'])
            && $_SESSION['don_hang_vua_dat']['ma_don_hang']
                == $maDonHang) {

            unset($_SESSION['don_hang_vua_dat']);
        }

        // Lưu thông báo
        $_SESSION['thong_bao_don_hang'] = $ketQua['message'];

        // Quay lại danh sách đơn hàng
        $this->redirect('index.php?page_layout=donhang');
    }
}