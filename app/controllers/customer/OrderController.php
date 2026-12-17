<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../models/Cart.php';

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
}