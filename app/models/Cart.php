<?php

require_once __DIR__ . '/../core/Model.php';

class Cart extends Model
{
    // Lấy danh sách sản phẩm trong giỏ hàng
    public function layGioHang($maNguoiDung)
    {
        $maNguoiDung = (int)$maNguoiDung;

        $sql = "SELECT
                    gh.ma_gio_hang,
                    gh.ma_bien_the,
                    gh.so_luong,
                    sp.ten_san_pham,
                    sp.anh_dai_dien,
                    kt.ten_kich_thuoc,
                    ms.ten_mau_sac,
                    bt.gia_ban,
                    bt.gia_khuyen_mai,
                    bt.so_luong_ton - bt.so_luong_giu
                        AS so_luong_kha_dung,
                    bt.trang_thai AS trang_thai_bien_the,
                    sp.trang_thai AS trang_thai_san_pham

                FROM gio_hang gh

                JOIN bien_the_san_pham bt
                    ON gh.ma_bien_the = bt.ma_bien_the

                JOIN san_pham sp
                    ON bt.ma_san_pham = sp.ma_san_pham

                JOIN kich_thuoc kt
                    ON bt.ma_kich_thuoc = kt.ma_kich_thuoc

                JOIN mau_sac ms
                    ON bt.ma_mau_sac = ms.ma_mau_sac

                WHERE gh.ma_nguoi_dung = $maNguoiDung";

        return $this->layDanhSach($sql);
    }
    //Thêm sản phẩm
    public function themSanPham($maNguoiDung, $maBienThe, $soLuong)
    {
        $maNguoiDung = (int)$maNguoiDung;
        $maBienThe = (int)$maBienThe;
        $soLuong = (int)$soLuong;

        // Kiểm tra dữ liệu đầu vào
        if ($maNguoiDung <= 0 || $maBienThe <= 0 || $soLuong <= 0) {
            return "Dữ liệu không hợp lệ";
        }

        try {
            mysqli_begin_transaction($this->conn);

            // Bước 1: Kiểm tra biến thể và tồn kho
            $sql = "SELECT bt.so_luong_ton,
                        bt.so_luong_giu
                    FROM bien_the_san_pham bt
                    JOIN san_pham sp
                        ON bt.ma_san_pham = sp.ma_san_pham
                    WHERE bt.ma_bien_the = $maBienThe
                        AND bt.trang_thai = 1
                        AND sp.trang_thai = 1
                    FOR UPDATE";

            $result = mysqli_query($this->conn, $sql);
            $bienThe = mysqli_fetch_assoc($result);

            if (!$bienThe) {
                mysqli_rollback($this->conn);
                return "Sản phẩm không tồn tại hoặc ngừng kinh doanh";
            }

            // Tính số lượng có thể bán
            $tonKhaDung = $bienThe['so_luong_ton']
                        - $bienThe['so_luong_giu'];

            // Bước 2: Kiểm tra sản phẩm trong giỏ hàng
            $sql = "SELECT * FROM gio_hang
                    WHERE ma_nguoi_dung = $maNguoiDung
                    AND ma_bien_the = $maBienThe
                    FOR UPDATE";

            $result = mysqli_query($this->conn, $sql);
            $gioHang = mysqli_fetch_assoc($result);

            $soLuongCu = 0;

            if ($gioHang) {
                $soLuongCu = $gioHang['so_luong'];
            }

            $soLuongMoi = $soLuongCu + $soLuong;

            // Bước 3: Kiểm tra số lượng tồn kho
            if ($soLuongMoi > $tonKhaDung || $soLuongMoi > 65535) {
                mysqli_rollback($this->conn);
                return "Số lượng sản phẩm vượt quá giới hạn cho phép";
            }

            // Bước 4: Thêm hoặc cập nhật giỏ hàng
            if ($gioHang) {

                $sql = "UPDATE gio_hang
                        SET so_luong = $soLuongMoi
                        WHERE ma_nguoi_dung = $maNguoiDung
                        AND ma_bien_the = $maBienThe";

            } else {

                $sql = "INSERT INTO gio_hang
                        (ma_nguoi_dung, ma_bien_the, so_luong)
                        VALUES
                        ($maNguoiDung, $maBienThe, $soLuong)";
            }

            $result = mysqli_query($this->conn, $sql);

            if (!$result || !mysqli_commit($this->conn)) {
                mysqli_rollback($this->conn);
                return "Thêm sản phẩm thất bại";
            }

            return "Thêm sản phẩm thành công";

        } catch (Throwable $e) {
            mysqli_rollback($this->conn);
            return "Thêm sản phẩm thất bại";
        }
    }

    public function capNhatSoLuong($maNguoiDung, $maBienThe, $soLuong)
    {
        $maNguoiDung = (int)$maNguoiDung;
        $maBienThe = (int)$maBienThe;
        $soLuong = (int)$soLuong;

        // Kiểm tra dữ liệu đầu vào
        if ($maNguoiDung <= 0 || $maBienThe <= 0
            || $soLuong <= 0 || $soLuong > 65535) {

            return "Dữ liệu không hợp lệ";
        }

        // Cập nhật số lượng và kiểm tra tồn kho
        $sql = "UPDATE gio_hang gh

                JOIN bien_the_san_pham bt
                    ON gh.ma_bien_the = bt.ma_bien_the

                JOIN san_pham sp
                    ON bt.ma_san_pham = sp.ma_san_pham

                SET gh.so_luong = $soLuong

                WHERE gh.ma_nguoi_dung = $maNguoiDung
                    AND gh.ma_bien_the = $maBienThe
                    AND bt.trang_thai = 1
                    AND sp.trang_thai = 1
                    AND $soLuong <=
                        bt.so_luong_ton - bt.so_luong_giu";

        try {
            $result = mysqli_query($this->conn, $sql);

            if (!$result) {
                return "Cập nhật thất bại";
            }

            if (mysqli_affected_rows($this->conn) > 0) {
                return "Cập nhật số lượng thành công";
            }

            return "Số lượng không thay đổi hoặc sản phẩm không đủ điều kiện cập nhật";

        } catch (Throwable $e) {
            return "Cập nhật thất bại";
        }
    }

    public function xoaSanPham($maNguoiDung, $maBienThe)
    {
        $maNguoiDung = (int)$maNguoiDung;
        $maBienThe = (int)$maBienThe;

        // Kiểm tra dữ liệu đầu vào
        if ($maNguoiDung <= 0 || $maBienThe <= 0) {
            return "Dữ liệu không hợp lệ";
        }

        // Xóa sản phẩm khỏi giỏ hàng
        $sql = "DELETE FROM gio_hang
                WHERE ma_nguoi_dung = $maNguoiDung
                AND ma_bien_the = $maBienThe";

        try {
            $result = mysqli_query($this->conn, $sql);

            if ($result && mysqli_affected_rows($this->conn) > 0) {
                return "Xóa sản phẩm thành công";
            }

            return "Không tìm thấy sản phẩm trong giỏ hàng";

        } catch (Throwable $e) {
            return "Xóa sản phẩm thất bại";
        }
    }
}