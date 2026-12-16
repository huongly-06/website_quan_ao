-- FASHION STORE | CSDL dùng chung cho nhóm
-- Hương Ly: bán hàng | Minh Hồng: khách hàng | Phương Ngân: sản phẩm và kho
-- Dùng cho MySQL 8.0.16+ / MariaDB 10.4+ (InnoDB).
-- Khởi tạo trên database mới. Không DROP database hoặc bảng đang có.
-- Chạy một lần trên database fashion_store chưa có bảng.
CREATE DATABASE IF NOT EXISTS fashion_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fashion_store;


-- MINH HỒNG: tài khoản và địa chỉ

CREATE TABLE nguoi_dung (
    ma_nguoi_dung       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email         VARCHAR(255) NOT NULL,
    mat_khau_hash VARCHAR(255) NOT NULL COMMENT 'Mật khẩu đã được hash (bcrypt/argon2)',
    ho_ten     VARCHAR(150) NOT NULL,
    so_dien_thoai         VARCHAR(20) DEFAULT NULL,
    anh_dai_dien    VARCHAR(500) DEFAULT NULL,
    vai_tro          ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
    trang_thai     TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1 = hoạt động, 0 = bị khóa',
    token_dat_lai_mat_khau         VARCHAR(64) DEFAULT NULL COMMENT 'Token dùng để đặt lại mật khẩu',
    han_token_dat_lai    DATETIME DEFAULT NULL COMMENT 'Thời hạn hiệu lực của token',
    ngay_tao    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ngay_cap_nhat    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE INDEX uq_users_email (email),
    INDEX idx_users_role (vai_tro)
) ENGINE=InnoDB;

CREATE TABLE dia_chi (
    ma_dia_chi    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ma_nguoi_dung       INT UNSIGNED NOT NULL,
    ten_nguoi_nhan VARCHAR(150) NOT NULL,
    so_dien_thoai         VARCHAR(20) NOT NULL,
    tinh_thanh      VARCHAR(100) NOT NULL,
    quan_huyen      VARCHAR(100) DEFAULT NULL,
    phuong_xa          VARCHAR(100) NOT NULL,
    dia_chi_cu_the VARCHAR(255) NOT NULL,
    mac_dinh    TINYINT(1) NOT NULL DEFAULT 0,
    ngay_tao    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ngay_cap_nhat    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_addresses_user (ma_nguoi_dung),
    CONSTRAINT fk_addresses_user FOREIGN KEY (ma_nguoi_dung)
        REFERENCES nguoi_dung(ma_nguoi_dung) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- PHƯƠNG NGÂN: danh mục và sản phẩm

CREATE TABLE danh_muc (
    ma_danh_muc   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ten_danh_muc VARCHAR(150) NOT NULL,
    duong_dan          VARCHAR(200) NOT NULL,
    ma_danh_muc_cha     INT UNSIGNED DEFAULT NULL COMMENT 'NULL = danh mục gốc',
    mo_ta   VARCHAR(500) DEFAULT NULL,
    trang_thai     TINYINT(1) NOT NULL DEFAULT 1,
    ngay_tao    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ngay_cap_nhat    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE INDEX uq_categories_slug (duong_dan),
    INDEX idx_categories_parent (ma_danh_muc_cha),
    CONSTRAINT fk_categories_parent FOREIGN KEY (ma_danh_muc_cha)
        REFERENCES danh_muc(ma_danh_muc) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE thuong_hieu (
    ma_thuong_hieu INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ten_thuong_hieu VARCHAR(150) NOT NULL UNIQUE,
    mo_ta TEXT,
    duong_dan_logo VARCHAR(500),
    trang_thai TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE kich_thuoc (
    ma_kich_thuoc INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ten_kich_thuoc VARCHAR(50) NOT NULL UNIQUE,
    thu_tu SMALLINT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE mau_sac (
    ma_mau_sac INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ten_mau_sac VARCHAR(50) NOT NULL UNIQUE,
    ma_mau_hex CHAR(7)
) ENGINE=InnoDB;

CREATE TABLE san_pham (
    ma_san_pham INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ma_danh_muc INT UNSIGNED NOT NULL,
    ma_thuong_hieu INT UNSIGNED DEFAULT NULL,
    ten_san_pham VARCHAR(255) NOT NULL,
    duong_dan VARCHAR(255) NOT NULL UNIQUE,
    mo_ta TEXT,
    chat_lieu VARCHAR(255),
    gioi_tinh ENUM('male','female','unisex') NOT NULL DEFAULT 'unisex',
    xuat_xu VARCHAR(100),
    anh_dai_dien VARCHAR(500),
    trang_thai TINYINT(1) NOT NULL DEFAULT 1,
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ngay_cap_nhat DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (ma_danh_muc) REFERENCES danh_muc(ma_danh_muc),
    FOREIGN KEY (ma_thuong_hieu) REFERENCES thuong_hieu(ma_thuong_hieu) ON DELETE SET NULL,
    INDEX idx_products_active_category (trang_thai,ma_danh_muc)
) ENGINE=InnoDB;

CREATE TABLE bien_the_san_pham (
    ma_bien_the INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ma_san_pham INT UNSIGNED NOT NULL,
    ma_kich_thuoc INT UNSIGNED NOT NULL,
    ma_mau_sac INT UNSIGNED NOT NULL,
    ma_sku VARCHAR(100) NOT NULL UNIQUE,
    gia_ban DECIMAL(12,2) NOT NULL,
    gia_khuyen_mai DECIMAL(12,2) DEFAULT NULL,
    so_luong_ton INT UNSIGNED NOT NULL DEFAULT 0,
    so_luong_giu INT UNSIGNED NOT NULL DEFAULT 0,
    gia_von_binh_quan DECIMAL(12,2) NOT NULL DEFAULT 0 COMMENT 'Giá vốn bình quân, cập nhật lúc nhập kho',
    trang_thai TINYINT(1) NOT NULL DEFAULT 1,
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ngay_cap_nhat DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_variant (ma_san_pham,ma_kich_thuoc,ma_mau_sac),
    FOREIGN KEY (ma_san_pham) REFERENCES san_pham(ma_san_pham),
    FOREIGN KEY (ma_kich_thuoc) REFERENCES kich_thuoc(ma_kich_thuoc),
    FOREIGN KEY (ma_mau_sac) REFERENCES mau_sac(ma_mau_sac),
    CHECK (gia_ban >= 0),
    CHECK (gia_khuyen_mai IS NULL OR (gia_khuyen_mai >= 0 AND gia_khuyen_mai <= gia_ban)),
    CHECK (so_luong_giu <= so_luong_ton),
    CHECK (gia_von_binh_quan >= 0)
) ENGINE=InnoDB;

CREATE TABLE hinh_anh_san_pham (
    ma_hinh_anh INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ma_san_pham INT UNSIGNED NOT NULL,
    duong_dan_anh VARCHAR(500) NOT NULL,
    thu_tu SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ma_san_pham) REFERENCES san_pham(ma_san_pham) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE nha_cung_cap (
    ma_nha_cung_cap INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ten_nha_cung_cap VARCHAR(200) NOT NULL,
    so_dien_thoai VARCHAR(20), email VARCHAR(255), dia_chi VARCHAR(500),
    trang_thai TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE phieu_nhap (
    ma_phieu_nhap INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ma_tra_cuu_phieu_nhap VARCHAR(50) NOT NULL UNIQUE,
    ma_nha_cung_cap INT UNSIGNED NOT NULL,
    nguoi_tao INT UNSIGNED NOT NULL,
    trang_thai ENUM('draft','posted','cancelled') NOT NULL DEFAULT 'draft',
    ghi_chu VARCHAR(500),
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ngay_ghi_so DATETIME DEFAULT NULL,
    FOREIGN KEY (ma_nha_cung_cap) REFERENCES nha_cung_cap(ma_nha_cung_cap),
    FOREIGN KEY (nguoi_tao) REFERENCES nguoi_dung(ma_nguoi_dung)
) ENGINE=InnoDB;

CREATE TABLE chi_tiet_phieu_nhap (
    ma_chi_tiet_phieu_nhap INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ma_phieu_nhap INT UNSIGNED NOT NULL,
    ma_bien_the INT UNSIGNED NOT NULL,
    so_luong INT UNSIGNED NOT NULL,
    gia_von_don_vi DECIMAL(12,2) NOT NULL,
    UNIQUE KEY uq_import_variant (ma_phieu_nhap,ma_bien_the),
    FOREIGN KEY (ma_phieu_nhap) REFERENCES phieu_nhap(ma_phieu_nhap),
    FOREIGN KEY (ma_bien_the) REFERENCES bien_the_san_pham(ma_bien_the),
    CHECK (so_luong > 0), CHECK (gia_von_don_vi >= 0)
) ENGINE=InnoDB;

CREATE TABLE lich_su_ton_kho (
    ma_bien_dong_kho INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ma_bien_the INT UNSIGNED NOT NULL,
    loai_giao_dich ENUM('import','sale','return','adjustment') NOT NULL,
    so_luong_thay_doi INT NOT NULL COMMENT 'Số có dấu: nhập dương, xuất âm',
    ton_truoc INT UNSIGNED NOT NULL,
    ton_sau INT UNSIGNED NOT NULL,
    loai_tham_chieu ENUM('import_receipt','order','return_request','manual') NOT NULL,
    ma_tham_chieu INT UNSIGNED DEFAULT NULL COMMENT 'Tham chiếu theo reference_type; PHP kiểm tra',
    nguoi_tao INT UNSIGNED DEFAULT NULL,
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ghi_chu VARCHAR(500),
    FOREIGN KEY (ma_bien_the) REFERENCES bien_the_san_pham(ma_bien_the),
    FOREIGN KEY (nguoi_tao) REFERENCES nguoi_dung(ma_nguoi_dung) ON DELETE SET NULL,
    UNIQUE KEY uq_inventory_reference (loai_tham_chieu,ma_tham_chieu,ma_bien_the,loai_giao_dich),
    CHECK (so_luong_thay_doi <> 0),
    CHECK (CAST(ton_sau AS SIGNED) = CAST(ton_truoc AS SIGNED) + so_luong_thay_doi)
) ENGINE=InnoDB;


-- HƯƠNG LY: giỏ hàng, khuyến mãi, đơn hàng, đổi trả, thanh toán

CREATE TABLE gio_hang (
    ma_gio_hang INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ma_nguoi_dung INT UNSIGNED NOT NULL,
    ma_bien_the INT UNSIGNED NOT NULL,
    so_luong SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    ngay_them DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_cart_user_variant (ma_nguoi_dung,ma_bien_the),
    FOREIGN KEY (ma_nguoi_dung) REFERENCES nguoi_dung(ma_nguoi_dung) ON DELETE CASCADE,
    FOREIGN KEY (ma_bien_the) REFERENCES bien_the_san_pham(ma_bien_the) ON DELETE CASCADE,
    CHECK (so_luong >= 1)
) ENGINE=InnoDB;

CREATE TABLE ma_giam_gia (
    ma_khuyen_mai INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ma_ap_dung VARCHAR(50) NOT NULL UNIQUE,
    loai_giam_gia ENUM('percent','fixed') NOT NULL,
    gia_tri_giam DECIMAL(12,2) NOT NULL,
    gia_tri_don_toi_thieu DECIMAL(14,2) NOT NULL DEFAULT 0,
    giam_toi_da DECIMAL(12,2) DEFAULT NULL,
    gioi_han_su_dung INT UNSIGNED DEFAULT NULL,
    gioi_han_moi_nguoi INT UNSIGNED NOT NULL DEFAULT 1,
    ngay_bat_dau DATETIME NOT NULL,
    ngay_ket_thuc DATETIME NOT NULL,
    trang_thai TINYINT(1) NOT NULL DEFAULT 1,
    CHECK (gia_tri_giam > 0),
    CHECK (loai_giam_gia <> 'percent' OR gia_tri_giam <= 100),
    CHECK (gia_tri_don_toi_thieu >= 0),
    CHECK (giam_toi_da IS NULL OR giam_toi_da >= 0),
    CHECK (gioi_han_moi_nguoi > 0), CHECK (ngay_ket_thuc > ngay_bat_dau)
) ENGINE=InnoDB;

CREATE TABLE don_hang (
    ma_don_hang INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ma_tra_cuu VARCHAR(50) NOT NULL UNIQUE,
    ma_nguoi_dung INT UNSIGNED NOT NULL,
    ten_nguoi_nhan VARCHAR(150) NOT NULL,
    sdt_nguoi_nhan VARCHAR(20) NOT NULL,
    dia_chi_giao_hang VARCHAR(500) NOT NULL,
    tien_hang DECIMAL(14,2) NOT NULL,
    phi_van_chuyen DECIMAL(12,2) NOT NULL DEFAULT 0,
    tien_giam_gia DECIMAL(14,2) NOT NULL DEFAULT 0,
    tong_thanh_toan DECIMAL(14,2) NOT NULL,
    phuong_thuc_thanh_toan ENUM('cod','bank_transfer') NOT NULL DEFAULT 'cod',
    trang_thai_thanh_toan ENUM('unpaid','paid','partially_refunded','refunded') NOT NULL DEFAULT 'unpaid',
    trang_thai_don_hang ENUM('pending','confirmed','packing','shipping','delivered','cancelled','returned') NOT NULL DEFAULT 'pending',
    ghi_chu VARCHAR(500),
    ngay_dat_hang DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ngay_xac_nhan DATETIME DEFAULT NULL,
    ngay_xuat_kho DATETIME DEFAULT NULL,
    ngay_giao_thanh_cong DATETIME DEFAULT NULL,
    ngay_huy DATETIME DEFAULT NULL,
    ngay_cap_nhat DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (ma_nguoi_dung) REFERENCES nguoi_dung(ma_nguoi_dung),
    INDEX idx_orders_status_date (trang_thai_don_hang,ngay_dat_hang),
    INDEX idx_orders_delivered (ngay_giao_thanh_cong),
    CHECK (tien_hang >= 0 AND phi_van_chuyen >= 0 AND tien_giam_gia >= 0 AND tien_giam_gia <= tien_hang),
    CHECK (tong_thanh_toan = tien_hang + phi_van_chuyen - tien_giam_gia)
) ENGINE=InnoDB;

CREATE TABLE chi_tiet_don_hang (
    ma_chi_tiet_don_hang INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ma_don_hang INT UNSIGNED NOT NULL,
    ma_bien_the INT UNSIGNED NOT NULL,
    ten_san_pham VARCHAR(255) NOT NULL COMMENT 'Snapshot tên lúc đặt',
    ma_sku VARCHAR(100) NOT NULL,
    ten_kich_thuoc VARCHAR(50) NOT NULL,
    ten_mau_sac VARCHAR(50) NOT NULL,
    so_luong SMALLINT UNSIGNED NOT NULL,
    don_gia DECIMAL(12,2) NOT NULL,
    gia_von_don_vi DECIMAL(12,2) DEFAULT NULL COMMENT 'Chốt giá vốn lúc xuất kho',
    thanh_tien DECIMAL(14,2) NOT NULL,
    UNIQUE KEY uq_order_variant (ma_don_hang,ma_bien_the),
    FOREIGN KEY (ma_don_hang) REFERENCES don_hang(ma_don_hang),
    FOREIGN KEY (ma_bien_the) REFERENCES bien_the_san_pham(ma_bien_the),
    CHECK (so_luong >= 1 AND don_gia >= 0),
    CHECK (gia_von_don_vi IS NULL OR gia_von_don_vi >= 0),
    CHECK (thanh_tien = so_luong * don_gia)
) ENGINE=InnoDB;

CREATE TABLE lich_su_trang_thai_don_hang (
    ma_lich_su INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ma_don_hang INT UNSIGNED NOT NULL,
    trang_thai_cu ENUM('pending','confirmed','packing','shipping','delivered','cancelled','returned') DEFAULT NULL,
    trang_thai_moi ENUM('pending','confirmed','packing','shipping','delivered','cancelled','returned') NOT NULL,
    nguoi_thay_doi INT UNSIGNED DEFAULT NULL,
    ghi_chu VARCHAR(300),
    ngay_thay_doi DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ma_don_hang) REFERENCES don_hang(ma_don_hang),
    FOREIGN KEY (nguoi_thay_doi) REFERENCES nguoi_dung(ma_nguoi_dung) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE lich_su_su_dung_ma (
    ma_luot_su_dung INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ma_khuyen_mai INT UNSIGNED NOT NULL,
    ma_don_hang INT UNSIGNED NOT NULL UNIQUE,
    ma_giam_gia_da_dung VARCHAR(50) NOT NULL COMMENT 'Snapshot mã lúc áp dụng',
    trang_thai ENUM('reserved','used','released') NOT NULL DEFAULT 'reserved',
    ngay_su_dung DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ma_khuyen_mai) REFERENCES ma_giam_gia(ma_khuyen_mai),
    FOREIGN KEY (ma_don_hang) REFERENCES don_hang(ma_don_hang),
    INDEX idx_coupon_usage (ma_khuyen_mai,trang_thai)
) ENGINE=InnoDB;

CREATE TABLE yeu_cau_doi_tra (
    ma_yeu_cau_doi_tra INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ma_don_hang INT UNSIGNED NOT NULL,
    loai_yeu_cau ENUM('return','exchange') NOT NULL DEFAULT 'return',
    ly_do TEXT NOT NULL,
    trang_thai ENUM('pending','approved','rejected','received','completed','cancelled') NOT NULL DEFAULT 'pending',
    nguoi_xu_ly INT UNSIGNED DEFAULT NULL,
    ghi_chu_quan_tri TEXT,
    ngay_yeu_cau DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ngay_hoan_thanh DATETIME DEFAULT NULL,
    FOREIGN KEY (ma_don_hang) REFERENCES don_hang(ma_don_hang),
    FOREIGN KEY (nguoi_xu_ly) REFERENCES nguoi_dung(ma_nguoi_dung) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE chi_tiet_doi_tra (
    ma_chi_tiet_doi_tra INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ma_yeu_cau_doi_tra INT UNSIGNED NOT NULL,
    ma_chi_tiet_don_hang INT UNSIGNED NOT NULL,
    so_luong SMALLINT UNSIGNED NOT NULL,
    ma_bien_the_thay_the INT UNSIGNED DEFAULT NULL COMMENT 'Chỉ dùng khi đổi hàng',
    so_luong_nhap_lai SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    UNIQUE KEY uq_return_order_item (ma_yeu_cau_doi_tra,ma_chi_tiet_don_hang),
    FOREIGN KEY (ma_yeu_cau_doi_tra) REFERENCES yeu_cau_doi_tra(ma_yeu_cau_doi_tra),
    FOREIGN KEY (ma_chi_tiet_don_hang) REFERENCES chi_tiet_don_hang(ma_chi_tiet_don_hang),
    FOREIGN KEY (ma_bien_the_thay_the) REFERENCES bien_the_san_pham(ma_bien_the),
    CHECK (so_luong >= 1 AND so_luong_nhap_lai <= so_luong)
) ENGINE=InnoDB;

CREATE TABLE thanh_toan (
    ma_thanh_toan INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ma_don_hang INT UNSIGNED NOT NULL,
    ma_yeu_cau_doi_tra INT UNSIGNED DEFAULT NULL,
    ma_giao_dich VARCHAR(100) NOT NULL UNIQUE,
    loai_giao_dich ENUM('charge','refund') NOT NULL DEFAULT 'charge',
    phuong_thuc ENUM('cod','bank_transfer') NOT NULL,
    so_tien DECIMAL(14,2) NOT NULL,
    trang_thai ENUM('pending','success','failed','cancelled') NOT NULL DEFAULT 'pending',
    ma_tham_chieu_ngoai VARCHAR(150) DEFAULT NULL UNIQUE,
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ngay_hoan_thanh DATETIME DEFAULT NULL,
    ghi_chu VARCHAR(500),
    FOREIGN KEY (ma_don_hang) REFERENCES don_hang(ma_don_hang),
    FOREIGN KEY (ma_yeu_cau_doi_tra) REFERENCES yeu_cau_doi_tra(ma_yeu_cau_doi_tra),
    INDEX idx_payments_completed (trang_thai,ngay_hoan_thanh),
    CHECK (so_tien >= 0),
    CHECK (loai_giao_dich = 'refund' OR ma_yeu_cau_doi_tra IS NULL)
) ENGINE=InnoDB;


-- MINH HỒNG: tương tác khách hàng

CREATE TABLE danh_gia (
    ma_danh_gia INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ma_san_pham INT UNSIGNED NOT NULL,
    ma_nguoi_dung INT UNSIGNED NOT NULL,
    so_sao TINYINT UNSIGNED NOT NULL,
    noi_dung TEXT,
    hien_thi TINYINT(1) NOT NULL DEFAULT 1,
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ngay_cap_nhat DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_reviews_user_product (ma_nguoi_dung,ma_san_pham),
    FOREIGN KEY (ma_san_pham) REFERENCES san_pham(ma_san_pham),
    FOREIGN KEY (ma_nguoi_dung) REFERENCES nguoi_dung(ma_nguoi_dung),
    CHECK (so_sao BETWEEN 1 AND 5)
) ENGINE=InnoDB;

CREATE TABLE hinh_anh_danh_gia (
    ma_hinh_anh INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ma_danh_gia INT UNSIGNED NOT NULL,
    duong_dan_anh VARCHAR(500) NOT NULL,
    FOREIGN KEY (ma_danh_gia) REFERENCES danh_gia(ma_danh_gia) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE san_pham_yeu_thich (
    ma_yeu_thich INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ma_nguoi_dung INT UNSIGNED NOT NULL,
    ma_san_pham INT UNSIGNED NOT NULL,
    ngay_them DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_wishlist_user_product (ma_nguoi_dung,ma_san_pham),
    FOREIGN KEY (ma_nguoi_dung) REFERENCES nguoi_dung(ma_nguoi_dung) ON DELETE CASCADE,
    FOREIGN KEY (ma_san_pham) REFERENCES san_pham(ma_san_pham) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Views: giá và tồn khả dụng, đánh giá, doanh số giao thành công, dòng tiền.
CREATE VIEW vw_ton_kha_dung_bien_the AS
SELECT ma_bien_the,ma_san_pham,ma_kich_thuoc,ma_mau_sac,ma_sku,
       COALESCE(gia_khuyen_mai,gia_ban) AS gia_ban_thuc_te,
       so_luong_ton,so_luong_giu,so_luong_ton-so_luong_giu AS so_luong_kha_dung,trang_thai
FROM bien_the_san_pham;

CREATE VIEW vw_danh_gia_san_pham AS
SELECT p.ma_san_pham, COALESCE(ROUND(AVG(r.so_sao),1),0) AS diem_trung_binh, COUNT(r.ma_danh_gia) AS so_luot_danh_gia
FROM san_pham p LEFT JOIN danh_gia r ON r.ma_san_pham=p.ma_san_pham AND r.hien_thi=1
GROUP BY p.ma_san_pham;

-- Doanh số giao thành công trước hoàn trả, đã trừ voucher và gồm phí vận chuyển.
-- Không phải lợi nhuận hoặc doanh thu thuần sau hoàn tiền.
CREATE VIEW vw_doanh_so_theo_thang AS
SELECT YEAR(ngay_giao_thanh_cong) AS nam_don_hang, MONTH(ngay_giao_thanh_cong) AS thang_don_hang,
       COUNT(*) AS so_don_giao_thanh_cong, SUM(tong_thanh_toan) AS doanh_so_giao_thanh_cong
FROM don_hang WHERE ngay_giao_thanh_cong IS NOT NULL AND trang_thai_don_hang IN ('delivered','returned')
GROUP BY YEAR(ngay_giao_thanh_cong), MONTH(ngay_giao_thanh_cong);

CREATE VIEW vw_dong_tien_theo_thang AS
SELECT YEAR(ngay_hoan_thanh) AS nam_thanh_toan, MONTH(ngay_hoan_thanh) AS thang_thanh_toan,
       SUM(CASE WHEN loai_giao_dich='charge' THEN so_tien ELSE 0 END) AS tien_thu,
       SUM(CASE WHEN loai_giao_dich='refund' THEN so_tien ELSE 0 END) AS tien_hoan,
       SUM(CASE WHEN loai_giao_dich='charge' THEN so_tien ELSE -so_tien END) AS dong_tien_thuan
FROM thanh_toan WHERE trang_thai='success' AND ngay_hoan_thanh IS NOT NULL
GROUP BY YEAR(ngay_hoan_thanh),MONTH(ngay_hoan_thanh);

-- QUY TẮC PHP (không có trigger trừ kho):
-- Đặt hàng: transaction, khóa biến thể/mã giảm giá, kiểm tra giá và tồn khả dụng,
-- tăng so_luong_giu, tạo don_hang + chi_tiet_don_hang + lịch sử + lượt sử dụng mã,
-- xóa dòng giỏ đã đặt, commit.
-- Hủy trước xuất kho: giảm so_luong_giu, giải phóng mã; hoàn tiền nếu đã thu.
-- Chuyển shipping: xuất kho một lần, giảm so_luong_ton và so_luong_giu,
-- chốt gia_von_don_vi, ghi lich_su_ton_kho.
-- Giao thành công: ghi ngay_giao_thanh_cong; cập nhật thanh toán chỉ khi đã xác nhận thực thu.
-- Đổi trả: kiểm tra đúng chi tiết đơn thuộc đơn và tổng lượng trả không vượt lượng mua;
-- chỉ nhập lại hàng đạt điều kiện; đổi hàng tạo đơn thay thế theo chính sách đã thống nhất.
-- Mỗi thay đổi trạng thái phải ghi lịch sử trong cùng transaction.
-- Không xóa cứng dữ liệu có đơn hàng/phiếu kho; dùng trang_thai (cột cờ hoạt động).
