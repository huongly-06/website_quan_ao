<?php

require_once __DIR__ . '/../core/Model.php';

class Order extends Model
{
    // Hàm thực hiện truy vấn
    private function truyVan($sql)
    {
        $result = mysqli_query($this->conn, $sql);

        if (!$result) {
            throw new Exception("Lỗi truy vấn");
        }

        return $result;
    }

    // Hàm tạo đơn hàng
    public function taoDonHang(
        $maNguoiDung,
        $tenNguoiNhan,
        $sdtNguoiNhan,
        $diaChiGiaoHang,
        $ghiChu,
        $phuongThucThanhToan
    ) {
        $maNguoiDung = (int)$maNguoiDung;

        // Kiểm tra thông tin đặt hàng
        if ($maNguoiDung <= 0
            || trim($tenNguoiNhan) == ''
            || trim($sdtNguoiNhan) == ''
            || trim($diaChiGiaoHang) == '') {

            return [
                'success' => false,
                'message' => 'Thông tin đặt hàng không hợp lệ'
            ];
        }

        // Hiện tại chỉ hỗ trợ COD
        if ($phuongThucThanhToan != 'cod') {
            return [
                'success' => false,
                'message' => 'Phương thức thanh toán chưa được hỗ trợ'
            ];
        }

        try {

            // Bắt đầu giao dịch
            if (!mysqli_begin_transaction($this->conn)) {
                throw new Exception("Không thể bắt đầu giao dịch");
            }

            // Kiểm tra tài khoản khách hàng
            $sql = "SELECT ma_nguoi_dung
                    FROM nguoi_dung
                    WHERE ma_nguoi_dung = $maNguoiDung
                    AND trang_thai = 1
                    AND vai_tro = 'customer'
                    FOR UPDATE";

            $result = $this->truyVan($sql);

            if (mysqli_num_rows($result) == 0) {
                mysqli_rollback($this->conn);

                return [
                    'success' => false,
                    'message' => 'Tài khoản không hợp lệ'
                ];
            }

            // 1. Lấy dữ liệu giỏ hàng
            $sql = "SELECT
                        gh.ma_bien_the,
                        gh.so_luong,
                        bt.so_luong_ton,
                        bt.so_luong_giu,
                        bt.trang_thai AS trang_thai_bien_the,
                        sp.trang_thai AS trang_thai_san_pham

                    FROM gio_hang gh

                    JOIN bien_the_san_pham bt
                        ON gh.ma_bien_the = bt.ma_bien_the

                    JOIN san_pham sp
                        ON bt.ma_san_pham = sp.ma_san_pham

                    WHERE gh.ma_nguoi_dung = $maNguoiDung

                    ORDER BY bt.ma_bien_the
                    FOR UPDATE";

            $result = $this->truyVan($sql);

            $gioHang = [];

            while ($row = mysqli_fetch_assoc($result)) {
                $gioHang[] = $row;
            }

            // 2. Kiểm tra giỏ hàng trống
            if (empty($gioHang)) {
                mysqli_rollback($this->conn);

                return [
                    'success' => false,
                    'message' => 'Giỏ hàng đang trống'
                ];
            }

            // 3. Kiểm tra tồn kho
            foreach ($gioHang as $row) {

                $tonKhaDung = $row['so_luong_ton']
                            - $row['so_luong_giu'];

                if ($row['trang_thai_bien_the'] == 0
                    || $row['trang_thai_san_pham'] == 0
                    || $row['so_luong'] <= 0
                    || $row['so_luong'] > $tonKhaDung) {

                    mysqli_rollback($this->conn);

                    return [
                        'success' => false,
                        'message' => 'Sản phẩm không đủ điều kiện đặt hàng'
                    ];
                }
            }

            // 4. Tạo mã tra cứu đơn hàng
            $maTraCuu = 'DH' . date('YmdHis')
                      . strtoupper(bin2hex(random_bytes(4)));

            // 5. Thêm đơn hàng
            $sql = "INSERT INTO don_hang (
                        ma_tra_cuu,
                        ma_nguoi_dung,
                        ten_nguoi_nhan,
                        sdt_nguoi_nhan,
                        dia_chi_giao_hang,
                        tien_hang,
                        phi_van_chuyen,
                        tien_giam_gia,
                        tong_thanh_toan,
                        phuong_thuc_thanh_toan,
                        ghi_chu
                    )

                    SELECT
                        ?, ?, ?, ?, ?,

                        SUM(gh.so_luong *
                            COALESCE(bt.gia_khuyen_mai, bt.gia_ban)),

                        30000,
                        0,

                        SUM(gh.so_luong *
                            COALESCE(bt.gia_khuyen_mai, bt.gia_ban))
                            + 30000,

                        ?, ?

                    FROM gio_hang gh

                    JOIN bien_the_san_pham bt
                        ON gh.ma_bien_the = bt.ma_bien_the

                    WHERE gh.ma_nguoi_dung = ?";

            $stmt = mysqli_prepare($this->conn, $sql);

            if (!$stmt) {
                throw new Exception("Lỗi chuẩn bị truy vấn");
            }

            mysqli_stmt_bind_param(
                $stmt,
                "sisssssi",
                $maTraCuu,
                $maNguoiDung,
                $tenNguoiNhan,
                $sdtNguoiNhan,
                $diaChiGiaoHang,
                $phuongThucThanhToan,
                $ghiChu,
                $maNguoiDung
            );

            if (!mysqli_stmt_execute($stmt)) {
                throw new Exception("Lỗi tạo đơn hàng");
            }

            // Lấy mã đơn hàng vừa tạo
            $maDonHang = (int)mysqli_insert_id($this->conn);

            mysqli_stmt_close($stmt);

            // 6. Thêm chi tiết đơn hàng
            $sql = "INSERT INTO chi_tiet_don_hang (
                        ma_don_hang,
                        ma_bien_the,
                        ten_san_pham,
                        ma_sku,
                        ten_kich_thuoc,
                        ten_mau_sac,
                        so_luong,
                        don_gia,
                        thanh_tien
                    )

                    SELECT
                        $maDonHang,
                        bt.ma_bien_the,
                        sp.ten_san_pham,
                        bt.ma_sku,
                        kt.ten_kich_thuoc,
                        ms.ten_mau_sac,
                        gh.so_luong,

                        COALESCE(bt.gia_khuyen_mai, bt.gia_ban),

                        gh.so_luong *
                            COALESCE(bt.gia_khuyen_mai, bt.gia_ban)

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

            $this->truyVan($sql);

            if (mysqli_affected_rows($this->conn) != count($gioHang)) {
                throw new Exception("Lỗi lưu chi tiết đơn hàng");
            }

            // 7. Cập nhật số lượng giữ trong kho
            $sql = "UPDATE bien_the_san_pham bt

                    JOIN gio_hang gh
                        ON bt.ma_bien_the = gh.ma_bien_the

                    SET bt.so_luong_giu =
                        bt.so_luong_giu + gh.so_luong

                    WHERE gh.ma_nguoi_dung = $maNguoiDung

                    AND gh.so_luong <=
                        bt.so_luong_ton - bt.so_luong_giu";

            $this->truyVan($sql);

            if (mysqli_affected_rows($this->conn) != count($gioHang)) {
                throw new Exception("Lỗi giữ hàng trong kho");
            }

            // 8. Lưu lịch sử trạng thái đơn hàng
            $sql = "INSERT INTO lich_su_trang_thai_don_hang (
                        ma_don_hang,
                        trang_thai_cu,
                        trang_thai_moi,
                        nguoi_thay_doi,
                        ghi_chu
                    )

                    VALUES (
                        $maDonHang,
                        NULL,
                        'pending',
                        $maNguoiDung,
                        'Khách hàng tạo đơn hàng'
                    )";

            $this->truyVan($sql);

            // 9. Xóa giỏ hàng sau khi đặt
            $sql = "DELETE FROM gio_hang
                    WHERE ma_nguoi_dung = $maNguoiDung";

            $this->truyVan($sql);

            if (mysqli_affected_rows($this->conn) != count($gioHang)) {
                throw new Exception("Lỗi xóa giỏ hàng");
            }

            // 10. Hoàn thành giao dịch
            if (!mysqli_commit($this->conn)) {
                throw new Exception("Lỗi lưu giao dịch");
            }

            return [
                'success' => true,
                'message' => 'Đặt hàng thành công',
                'ma_don_hang' => $maDonHang,
                'ma_tra_cuu' => $maTraCuu
            ];

        } catch (Throwable $e) {

            // Hủy các thay đổi nếu có lỗi
            mysqli_rollback($this->conn);

            return [
                'success' => false,
                'message' => 'Đặt hàng thất bại'
            ];
        }
    }

    // Lấy danh sách đơn hàng của khách hàng
    public function layDanhSachDonHang($maNguoiDung)
    {
        $maNguoiDung = (int)$maNguoiDung;

        $sql = "SELECT
                    ma_don_hang,
                    ma_tra_cuu,
                    ngay_dat_hang,
                    tong_thanh_toan,
                    phuong_thuc_thanh_toan,
                    trang_thai_thanh_toan,
                    trang_thai_don_hang

                FROM don_hang

                WHERE ma_nguoi_dung = $maNguoiDung

                ORDER BY ngay_dat_hang DESC,
                        ma_don_hang DESC";

        return $this->layDanhSach($sql);
    }

    public function layDonHang($maDonHang, $maNguoiDung)
    {
        $maDonHang = (int)$maDonHang;
        $maNguoiDung = (int)$maNguoiDung;

        $sql = "SELECT *
                FROM don_hang
                WHERE ma_don_hang = $maDonHang
                AND ma_nguoi_dung = $maNguoiDung";

        $result = $this->truyVan($sql);

        return mysqli_fetch_assoc($result);
    }

    public function layChiTietDonHang($maDonHang, $maNguoiDung)
    {
        $maDonHang = (int)$maDonHang;
        $maNguoiDung = (int)$maNguoiDung;

        $sql = "SELECT
                    ct.ten_san_pham,
                    ct.ma_sku,
                    ct.ten_kich_thuoc,
                    ct.ten_mau_sac,
                    ct.so_luong,
                    ct.don_gia,
                    ct.thanh_tien

                FROM chi_tiet_don_hang ct

                JOIN don_hang dh
                    ON ct.ma_don_hang = dh.ma_don_hang

                WHERE ct.ma_don_hang = $maDonHang
                    AND dh.ma_nguoi_dung = $maNguoiDung

                ORDER BY ct.ma_chi_tiet_don_hang ASC";

        return $this->layDanhSach($sql);
    }

    public function huyDonHang($maDonHang, $maNguoiDung)
    {
        $maDonHang = (int)$maDonHang;
        $maNguoiDung = (int)$maNguoiDung;

        if ($maDonHang <= 0 || $maNguoiDung <= 0) {
            return [
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ'
            ];
        }

        try {

            // Bắt đầu Transaction
            if (!mysqli_begin_transaction($this->conn)) {
                throw new Exception("Lỗi bắt đầu giao dịch");
            }

            // Bước 1: Kiểm tra đơn hàng
            $sql = "SELECT *
                    FROM don_hang
                    WHERE ma_don_hang = $maDonHang
                    AND ma_nguoi_dung = $maNguoiDung
                    FOR UPDATE";

            $result = $this->truyVan($sql);

            $donHang = mysqli_fetch_assoc($result);

            if (!$donHang) {

                mysqli_rollback($this->conn);

                return [
                    'success' => false,
                    'message' => 'Không tìm thấy đơn hàng'
                ];
            }

            // Bước 2: Kiểm tra điều kiện hủy
            if ($donHang['trang_thai_don_hang'] != 'pending'
                || $donHang['trang_thai_thanh_toan'] != 'unpaid'
                || $donHang['phuong_thuc_thanh_toan'] != 'cod'
                || $donHang['ngay_xuat_kho'] !== null) {

                mysqli_rollback($this->conn);

                return [
                    'success' => false,
                    'message' => 'Đơn hàng không đủ điều kiện hủy'
                ];
            }

            // Bước 3: Đếm số dòng chi tiết đơn hàng
            $sql = "SELECT COUNT(*) AS so_dong
                    FROM chi_tiet_don_hang
                    WHERE ma_don_hang = $maDonHang";

            $result = $this->truyVan($sql);

            $row = mysqli_fetch_assoc($result);

            $soDong = (int)$row['so_dong'];

            if ($soDong == 0) {
                throw new Exception("Đơn hàng không có sản phẩm");
            }

            // Bước 4: Giải phóng số lượng hàng đã giữ
            $sql = "UPDATE bien_the_san_pham bt

                    JOIN chi_tiet_don_hang ct
                        ON bt.ma_bien_the = ct.ma_bien_the

                    SET bt.so_luong_giu =
                        bt.so_luong_giu - ct.so_luong

                    WHERE ct.ma_don_hang = $maDonHang

                    AND bt.so_luong_giu >= ct.so_luong";

            $this->truyVan($sql);

            if (mysqli_affected_rows($this->conn) != $soDong) {
                throw new Exception("Lỗi giải phóng hàng trong kho");
            }

            // Bước 5: Cập nhật trạng thái đơn hàng
            $sql = "UPDATE don_hang

                    SET trang_thai_don_hang = 'cancelled',
                        ngay_huy = NOW()

                    WHERE ma_don_hang = $maDonHang
                    AND ma_nguoi_dung = $maNguoiDung
                    AND trang_thai_don_hang = 'pending'";

            $this->truyVan($sql);

            if (mysqli_affected_rows($this->conn) != 1) {
                throw new Exception("Lỗi cập nhật trạng thái");
            }

            // Bước 6: Giải phóng lượt sử dụng mã giảm giá nếu có
            $sql = "UPDATE lich_su_su_dung_ma

                    SET trang_thai = 'released'

                    WHERE ma_don_hang = $maDonHang
                    AND trang_thai = 'reserved'";

            $this->truyVan($sql);

            // Bước 7: Ghi lịch sử trạng thái
            $sql = "INSERT INTO lich_su_trang_thai_don_hang (
                        ma_don_hang,
                        trang_thai_cu,
                        trang_thai_moi,
                        nguoi_thay_doi,
                        ghi_chu
                    )

                    VALUES (
                        $maDonHang,
                        'pending',
                        'cancelled',
                        $maNguoiDung,
                        'Khách hàng hủy đơn hàng'
                    )";

            $this->truyVan($sql);

            // Lưu toàn bộ thay đổi
            if (!mysqli_commit($this->conn)) {
                throw new Exception("Lỗi lưu giao dịch");
            }

            return [
                'success' => true,
                'message' => 'Hủy đơn hàng thành công'
            ];

        } catch (Throwable $e) {

            mysqli_rollback($this->conn);

            return [
                'success' => false,
                'message' => 'Hủy đơn hàng thất bại'
            ];
        }
    }

    // Lấy toàn bộ danh sách đơn hàng
    public function layTatCaDonHang($tuKhoa = '', $trangThai = '')
    {
        $sql = "SELECT dh.ma_don_hang,
                    dh.ma_tra_cuu,
                    nd.ho_ten,
                    dh.ngay_dat_hang,
                    dh.tong_thanh_toan,
                    dh.phuong_thuc_thanh_toan,
                    dh.trang_thai_thanh_toan,
                    dh.trang_thai_don_hang
                FROM don_hang dh
                JOIN nguoi_dung nd
                    ON dh.ma_nguoi_dung = nd.ma_nguoi_dung
                WHERE 1 = 1";

        if ($tuKhoa != '') {
            $tuKhoa = mysqli_real_escape_string(
                $this->conn, $tuKhoa
            );

            $sql .= " AND (
                dh.ma_tra_cuu LIKE '%$tuKhoa%'
                OR nd.ho_ten LIKE '%$tuKhoa%'
            )";
        }

        if ($trangThai != '') {
            $trangThai = mysqli_real_escape_string(
                $this->conn, $trangThai
            );

            $sql .= " AND dh.trang_thai_don_hang = '$trangThai'";
        }

        $sql .= " ORDER BY dh.ngay_dat_hang DESC";

        return $this->layDanhSach($sql);
    }

    // Admin lấy thông tin chi tiết đơn hàng
    public function layDonHangAdmin($maDonHang)
    {
        $maDonHang = (int)$maDonHang;

        $sql = "SELECT
                    dh.*,
                    nd.ho_ten AS ho_ten_khach_hang

                FROM don_hang dh

                JOIN nguoi_dung nd
                    ON dh.ma_nguoi_dung = nd.ma_nguoi_dung

                WHERE dh.ma_don_hang = $maDonHang";

        $result = $this->truyVan($sql);

        return mysqli_fetch_assoc($result);
    }

    public function capNhatTrangThaiAdmin(
        $maDonHang,
        $trangThaiMoi,
        $maAdmin
    ) {
        $maDonHang = (int)$maDonHang;
        $maAdmin = (int)$maAdmin;

        mysqli_begin_transaction($this->conn);

        try {
            // Lấy thông tin đơn hàng
            $sql = "SELECT trang_thai_don_hang,
                    trang_thai_thanh_toan,
                    phuong_thuc_thanh_toan,
                    tong_thanh_toan,
                    ngay_xuat_kho
                FROM don_hang
                WHERE ma_don_hang = $maDonHang
                FOR UPDATE";

            $result = $this->truyVan($sql);
            $donHang = mysqli_fetch_assoc($result);

            if (!$donHang) {
                throw new Exception('Đơn hàng không tồn tại');
            }

            $trangThaiCu = $donHang['trang_thai_don_hang'];
            if (in_array($trangThaiCu, [
                    'pending', 'confirmed', 'packing'
                ])
                && $donHang['ngay_xuat_kho'] !== null) {

                throw new Exception('Đơn hàng đã xuất kho');
            }

            // Kiểm tra trạng thái hợp lệ
            if ($trangThaiCu == 'pending'
                && $trangThaiMoi == 'confirmed') {

                $ghiChu = 'Admin xác nhận đơn hàng';

                $sql = "UPDATE don_hang
                        SET trang_thai_don_hang = 'confirmed',
                            ngay_xac_nhan = NOW()
                        WHERE ma_don_hang = $maDonHang";

            } elseif ($trangThaiCu == 'confirmed'
                && $trangThaiMoi == 'packing') {

                $ghiChu = 'Admin chuyển sang đóng gói';

                $sql = "UPDATE don_hang
                        SET trang_thai_don_hang = 'packing'
                        WHERE ma_don_hang = $maDonHang";
            } elseif ($trangThaiCu == 'packing'
                && $trangThaiMoi == 'shipping') {

                if ($donHang['ngay_xuat_kho'] !== null) {
                    throw new Exception('Đơn hàng đã xuất kho');
                }

                // Xử lý xuất kho
                $this->xuLyXuatKho($maDonHang, $maAdmin);

                $ghiChu = 'Admin xuất kho và giao hàng';

                $sql = "UPDATE don_hang
                        SET trang_thai_don_hang = 'shipping',
                            ngay_xuat_kho = NOW()
                        WHERE ma_don_hang = $maDonHang";
            } elseif ($trangThaiCu == 'shipping'
                && $trangThaiMoi == 'delivered') 
            {
                // Kiểm tra đơn hàng đã xuất kho
                if ($donHang['ngay_xuat_kho'] === null) {
                    throw new Exception('Đơn hàng chưa xuất kho');
                }

                // Chỉ xử lý thanh toán COD
                if ($donHang['phuong_thuc_thanh_toan'] != 'cod') {
                    throw new Exception(
                        'Đơn hàng không sử dụng thanh toán COD'
                    );
                }

                // Kiểm tra trạng thái thanh toán
                if ($donHang['trang_thai_thanh_toan'] != 'unpaid') {
                    throw new Exception(
                        'Trạng thái thanh toán không hợp lệ'
                    );
                }

                // Kiểm tra giao dịch đã tồn tại hay chưa
                $sql = "SELECT ma_thanh_toan
                        FROM thanh_toan
                        WHERE ma_don_hang = $maDonHang
                        AND loai_giao_dich = 'charge'
                        AND trang_thai IN ('pending', 'success')";

                $result = $this->truyVan($sql);

                if (mysqli_num_rows($result) > 0) {
                    throw new Exception(
                        'Đơn hàng đã có giao dịch thanh toán'
                    );
                }

                // Tạo mã giao dịch COD
                $maGiaoDich = 'COD-DH' . $maDonHang;

                // Lưu giao dịch thanh toán
                $sql = "INSERT INTO thanh_toan
                        (
                            ma_don_hang,
                            ma_giao_dich,
                            loai_giao_dich,
                            phuong_thuc,
                            so_tien,
                            trang_thai,
                            ngay_hoan_thanh,
                            ghi_chu
                        )
                        SELECT ma_don_hang,
                            '$maGiaoDich',
                            'charge',
                            'cod',
                            tong_thanh_toan,
                            'success',
                            NOW(),
                            'Đã thu tiền khi giao hàng'
                        FROM don_hang
                        WHERE ma_don_hang = $maDonHang";

                $this->truyVan($sql);

                $ghiChu = 'Đã giao hàng và thu tiền COD';

                // Cập nhật đơn hàng
                $sql = "UPDATE don_hang
                        SET trang_thai_don_hang = 'delivered',
                            trang_thai_thanh_toan = 'paid',
                            ngay_giao_thanh_cong = NOW()
                        WHERE ma_don_hang = $maDonHang";
            } else {
                throw new Exception(
                    'Không thể chuyển sang trạng thái này'
                );
            }

            // Cập nhật trạng thái đơn hàng
            $this->truyVan($sql);

            // Lưu lịch sử thay đổi
            $sql = "INSERT INTO lich_su_trang_thai_don_hang
                    (
                        ma_don_hang,
                        trang_thai_cu,
                        trang_thai_moi,
                        nguoi_thay_doi,
                        ghi_chu
                    )
                    VALUES
                    (
                        $maDonHang,
                        '$trangThaiCu',
                        '$trangThaiMoi',
                        $maAdmin,
                        '$ghiChu'
                    )";

            $this->truyVan($sql);

            mysqli_commit($this->conn);

            return [
                'success' => true,
                'message' => 'Cập nhật trạng thái thành công'
            ];

        } catch (Exception $e) {

            mysqli_rollback($this->conn);

            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    private function xuLyXuatKho($maDonHang, $maAdmin)
    {
        // Lấy danh sách sản phẩm trong đơn hàng
        $sql = "SELECT ma_bien_the, so_luong
                FROM chi_tiet_don_hang
                WHERE ma_don_hang = $maDonHang
                ORDER BY ma_bien_the ASC";

        $danhSach = $this->truyVan($sql);

        if (mysqli_num_rows($danhSach) == 0) {
            throw new Exception('Đơn hàng không có sản phẩm');
        }

        while ($chiTiet = mysqli_fetch_assoc($danhSach)) {

            $maBienThe = (int)$chiTiet['ma_bien_the'];
            $soLuong = (int)$chiTiet['so_luong'];

            if ($soLuong <= 0) {
                throw new Exception('Số lượng không hợp lệ');
            }

            // Lấy thông tin tồn kho
            $sql = "SELECT so_luong_ton, so_luong_giu
                    FROM bien_the_san_pham
                    WHERE ma_bien_the = $maBienThe
                    FOR UPDATE";

            $result = $this->truyVan($sql);
            $bienThe = mysqli_fetch_assoc($result);

            if (!$bienThe) {
                throw new Exception('Biến thể không tồn tại');
            }

            $tonTruoc = (int)$bienThe['so_luong_ton'];
            $soLuongGiu = (int)$bienThe['so_luong_giu'];

            // Kiểm tra số lượng
            if ($tonTruoc < $soLuong
                || $soLuongGiu < $soLuong
                || $tonTruoc < $soLuongGiu) {

                throw new Exception(
                    'Dữ liệu tồn kho hoặc số lượng giữ không hợp lệ'
                );
            }

            $tonSau = $tonTruoc - $soLuong;

            // Cập nhật tồn kho và số lượng giữ
            $sql = "UPDATE bien_the_san_pham
                    SET so_luong_ton = so_luong_ton - $soLuong,
                        so_luong_giu = so_luong_giu - $soLuong
                    WHERE ma_bien_the = $maBienThe";

            $this->truyVan($sql);

            // Ghi nhận giá vốn tại thời điểm xuất kho
            $sql = "UPDATE chi_tiet_don_hang ct
                    JOIN bien_the_san_pham bt
                        ON ct.ma_bien_the = bt.ma_bien_the
                    SET ct.gia_von_don_vi = bt.gia_von_binh_quan
                    WHERE ct.ma_don_hang = $maDonHang
                    AND ct.ma_bien_the = $maBienThe";

            $this->truyVan($sql);

            // Lưu lịch sử xuất kho
            $sql = "INSERT INTO lich_su_ton_kho
                    (
                        ma_bien_the,
                        loai_giao_dich,
                        so_luong_thay_doi,
                        ton_truoc,
                        ton_sau,
                        loai_tham_chieu,
                        ma_tham_chieu,
                        nguoi_tao,
                        ghi_chu
                    )
                    VALUES
                    (
                        $maBienThe,
                        'sale',
                        -$soLuong,
                        $tonTruoc,
                        $tonSau,
                        'order',
                        $maDonHang,
                        $maAdmin,
                        'Xuất kho đơn hàng'
                    )";

            $this->truyVan($sql);
        }
    }

    public function layLichSuTrangThai(
        $maDonHang,
        $maNguoiDung = null
    ) {
        $maDonHang = (int)$maDonHang;

        $sql = "SELECT ls.ma_lich_su,
                    ls.trang_thai_cu,
                    ls.trang_thai_moi,
                    ls.ghi_chu,
                    ls.ngay_thay_doi,
                    nd.ho_ten AS nguoi_thuc_hien
                FROM lich_su_trang_thai_don_hang ls
                JOIN don_hang dh
                    ON ls.ma_don_hang = dh.ma_don_hang
                LEFT JOIN nguoi_dung nd
                    ON ls.nguoi_thay_doi = nd.ma_nguoi_dung
                WHERE ls.ma_don_hang = $maDonHang";

        // Kiểm tra quyền sở hữu đối với khách hàng
        if ($maNguoiDung !== null) {
            $maNguoiDung = (int)$maNguoiDung;

            $sql .= " AND dh.ma_nguoi_dung = $maNguoiDung";
        }

        $sql .= " ORDER BY ls.ngay_thay_doi ASC,
                        ls.ma_lich_su ASC";

        return $this->layDanhSach($sql);
    }

    public function thongKeTongQuan()
    {
        // Thống kê số lượng đơn hàng
        $sql = "SELECT
                    COUNT(*) AS tong_don_hang,

                    COALESCE(SUM(
                        CASE
                            WHEN trang_thai_don_hang = 'pending'
                            THEN 1 ELSE 0
                        END
                    ), 0) AS cho_xac_nhan,

                    COALESCE(SUM(
                        CASE
                            WHEN trang_thai_don_hang = 'shipping'
                            THEN 1 ELSE 0
                        END
                    ), 0) AS dang_giao,

                    COALESCE(SUM(
                        CASE
                            WHEN trang_thai_don_hang = 'delivered'
                            THEN 1 ELSE 0
                        END
                    ), 0) AS giao_thanh_cong,

                    COALESCE(SUM(
                        CASE
                            WHEN trang_thai_don_hang = 'cancelled'
                            THEN 1 ELSE 0
                        END
                    ), 0) AS da_huy

                FROM don_hang";

        $result = $this->truyVan($sql);

        $thongKe = mysqli_fetch_assoc($result);

        // Thống kê tổng tiền COD đã thu
        $sql = "SELECT COALESCE(SUM(so_tien), 0)
                    AS tong_tien_da_thu
                FROM thanh_toan
                WHERE loai_giao_dich = 'charge'
                AND phuong_thuc = 'cod'
                AND trang_thai = 'success'";

        $result = $this->truyVan($sql);

        $thanhToan = mysqli_fetch_assoc($result);

        $thongKe['tong_tien_da_thu'] =
            $thanhToan['tong_tien_da_thu'];

        return $thongKe;
    }

    public function thongKeDoanhThuTheoThang($nam)
    {
        $nam = (int)$nam;

        $sql = "SELECT
                    MONTH(ngay_hoan_thanh) AS thang,
                    COUNT(DISTINCT ma_don_hang) AS so_don_hang,
                    SUM(so_tien) AS doanh_thu
                FROM thanh_toan
                WHERE loai_giao_dich = 'charge'
                AND phuong_thuc = 'cod'
                AND trang_thai = 'success'
                AND YEAR(ngay_hoan_thanh) = $nam
                GROUP BY MONTH(ngay_hoan_thanh)
                ORDER BY thang ASC";

        $result = $this->truyVan($sql);

        $thongKe = [];

        // Khởi tạo dữ liệu cho 12 tháng
        for ($i = 1; $i <= 12; $i++) {
            $thongKe[$i] = [
                'thang' => $i,
                'so_don_hang' => 0,
                'doanh_thu' => 0
            ];
        }

        // Gán dữ liệu thực tế từ CSDL
        while ($row = mysqli_fetch_assoc($result)) {

            $thang = (int)$row['thang'];

            $thongKe[$thang] = $row;
        }

        return $thongKe;
    }

    public function thongKeSanPhamBanChay($nam)
    {
        $nam = (int)$nam;

        $sql = "SELECT sp.ma_san_pham,
                    sp.ten_san_pham,
                    SUM(ct.so_luong) AS so_luong_ban

                FROM chi_tiet_don_hang ct

                JOIN don_hang dh
                    ON ct.ma_don_hang = dh.ma_don_hang

                JOIN bien_the_san_pham bt
                    ON ct.ma_bien_the = bt.ma_bien_the

                JOIN san_pham sp
                    ON bt.ma_san_pham = sp.ma_san_pham

                WHERE dh.trang_thai_don_hang = 'delivered'

                AND dh.trang_thai_thanh_toan = 'paid'

                AND YEAR(dh.ngay_giao_thanh_cong) = $nam

                GROUP BY sp.ma_san_pham,
                        sp.ten_san_pham

                ORDER BY so_luong_ban DESC,
                        sp.ma_san_pham ASC

                LIMIT 5";

        return $this->layDanhSach($sql);
    }

    public function thongKeLoiNhuan($nam)
    {
        $nam = (int)$nam;

        // Tính doanh thu tiền hàng sau giảm giá
        $sql = "SELECT COALESCE(
                    SUM(tien_hang - tien_giam_gia), 0
                ) AS doanh_thu

                FROM don_hang

                WHERE trang_thai_don_hang = 'delivered'

                AND trang_thai_thanh_toan = 'paid'

                AND YEAR(ngay_giao_thanh_cong) = $nam";

        $result = $this->truyVan($sql);

        $doanhThu = mysqli_fetch_assoc($result);

        // Tính tổng giá vốn
        $sql = "SELECT COALESCE(
                    SUM(ct.so_luong * ct.gia_von_don_vi), 0
                ) AS tong_gia_von,

                COUNT(
                    CASE
                        WHEN ct.gia_von_don_vi IS NULL
                        OR ct.gia_von_don_vi <= 0
                        THEN 1
                    END
                ) AS thieu_gia_von

                FROM chi_tiet_don_hang ct

                JOIN don_hang dh
                    ON ct.ma_don_hang = dh.ma_don_hang

                WHERE dh.trang_thai_don_hang = 'delivered'

                AND dh.trang_thai_thanh_toan = 'paid'

                AND YEAR(dh.ngay_giao_thanh_cong) = $nam";

        $result = $this->truyVan($sql);

        $giaVon = mysqli_fetch_assoc($result);

        $loiNhuan = null;

        // Chỉ tính lợi nhuận khi có đầy đủ giá vốn
        if ($giaVon['thieu_gia_von'] == 0) {

            $loiNhuan = $doanhThu['doanh_thu']
                        - $giaVon['tong_gia_von'];
        }

        return [
            'doanh_thu' => $doanhThu['doanh_thu'],
            'tong_gia_von' => $giaVon['tong_gia_von'],
            'loi_nhuan' => $loiNhuan,
            'thieu_gia_von' => $giaVon['thieu_gia_von']
        ];
    }
}