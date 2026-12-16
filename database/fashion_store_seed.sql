-- Fashion Store - Du lieu MAU dung chung, chi dung cho moi truong dev.
-- Import sau fashion_store_viet_hoa.sql, chay MOT LAN tren CSDL moi/chua co du lieu.
-- Khong xoa hay thay doi cau truc bang. Khong dung tai khoan mau khi deploy.
USE fashion_store;
SET NAMES utf8mb4;
START TRANSACTION;

SET @demo_hash = '$2y$12$7vFBKFw6VPa6B2a4uBS8SeHy6bXvc54KN6hXOe5aNUwPiuHufRmDu';
INSERT INTO nguoi_dung (email,mat_khau_hash,ho_ten,vai_tro) VALUES
('admin@fashion.test',@demo_hash,'Quản trị viên mẫu','admin'),
('customer@fashion.test',@demo_hash,'Khách hàng mẫu','customer'),
('customer2@fashion.test',@demo_hash,'Khách hàng thử nghiệm 2','customer');
SET @admin = (SELECT ma_nguoi_dung FROM nguoi_dung WHERE email='admin@fashion.test');
SET @customer = (SELECT ma_nguoi_dung FROM nguoi_dung WHERE email='customer@fashion.test');
INSERT INTO dia_chi (ma_nguoi_dung,ten_nguoi_nhan,so_dien_thoai,tinh_thanh,phuong_xa,dia_chi_cu_the,mac_dinh)
VALUES (@customer,'Khách hàng mẫu','0900000000','Hà Nội','Phường mẫu','Địa chỉ giả lập 01',1);

INSERT INTO danh_muc (ten_danh_muc,duong_dan) VALUES ('Áo','demo-ao'),('Quần','demo-quan');
SET @ao = (SELECT ma_danh_muc FROM danh_muc WHERE duong_dan='demo-ao');
SET @quan = (SELECT ma_danh_muc FROM danh_muc WHERE duong_dan='demo-quan');
INSERT INTO thuong_hieu (ten_thuong_hieu,mo_ta) VALUES ('Fashion Demo','Thương hiệu giả lập để kiểm thử');
SET @brand = LAST_INSERT_ID();
INSERT INTO kich_thuoc (ten_kich_thuoc,thu_tu) VALUES ('S',1),('M',2),('L',3);
SET @s = (SELECT ma_kich_thuoc FROM kich_thuoc WHERE ten_kich_thuoc='S');
SET @m = (SELECT ma_kich_thuoc FROM kich_thuoc WHERE ten_kich_thuoc='M');
SET @l = (SELECT ma_kich_thuoc FROM kich_thuoc WHERE ten_kich_thuoc='L');
INSERT INTO mau_sac (ten_mau_sac,ma_mau_hex) VALUES ('Đen','#171717'),('Trắng','#FFFFFF'),('Xanh','#315A87');
SET @black = (SELECT ma_mau_sac FROM mau_sac WHERE ten_mau_sac='Đen');
SET @white = (SELECT ma_mau_sac FROM mau_sac WHERE ten_mau_sac='Trắng');
SET @blue = (SELECT ma_mau_sac FROM mau_sac WHERE ten_mau_sac='Xanh');
INSERT INTO san_pham (ma_danh_muc,ma_thuong_hieu,ten_san_pham,duong_dan,mo_ta,chat_lieu,gioi_tinh,xuat_xu) VALUES
(@ao,@brand,'Áo thun Basic Cotton','demo-ao-thun-basic','Áo thun trơn nhiều màu, dùng để kiểm thử biến thể.','Cotton','unisex','Việt Nam'),
(@ao,@brand,'Áo sơ mi Oxford','demo-ao-so-mi','Áo sơ mi kiểu cơ bản.','Cotton pha','unisex','Việt Nam'),
(@quan,@brand,'Quần jeans Straight','demo-quan-jeans','Quần jeans dáng suông.','Denim','unisex','Việt Nam');
SET @p1 = (SELECT ma_san_pham FROM san_pham WHERE duong_dan='demo-ao-thun-basic');
SET @p2 = (SELECT ma_san_pham FROM san_pham WHERE duong_dan='demo-ao-so-mi');
SET @p3 = (SELECT ma_san_pham FROM san_pham WHERE duong_dan='demo-quan-jeans');

-- Kho ban dau = 0; nhap kho theo phieu ben duoi.
INSERT INTO bien_the_san_pham (ma_san_pham,ma_kich_thuoc,ma_mau_sac,ma_sku,gia_ban,gia_khuyen_mai) VALUES
(@p1,@s,@black,'DEMO-AT-D-S',199000,NULL),
(@p1,@m,@black,'DEMO-AT-D-M',199000,169000),
(@p1,@l,@black,'DEMO-AT-D-L',199000,NULL),
(@p1,@s,@white,'DEMO-AT-T-S',199000,NULL),
(@p1,@m,@white,'DEMO-AT-T-M',199000,NULL),
(@p1,@l,@white,'DEMO-AT-T-L',199000,NULL),
(@p2,@s,@white,'DEMO-SM-T-S',329000,NULL),
(@p2,@m,@white,'DEMO-SM-T-M',329000,NULL),
(@p2,@l,@white,'DEMO-SM-T-L',329000,NULL),
(@p3,@s,@blue,'DEMO-QJ-X-S',399000,NULL),
(@p3,@m,@blue,'DEMO-QJ-X-M',399000,359000),
(@p3,@l,@blue,'DEMO-QJ-X-L',399000,NULL);

INSERT INTO nha_cung_cap (ten_nha_cung_cap) VALUES ('Nhà cung cấp giả lập');
SET @supplier = LAST_INSERT_ID();
INSERT INTO phieu_nhap (ma_tra_cuu_phieu_nhap,ma_nha_cung_cap,nguoi_tao,trang_thai,ghi_chu,ngay_ghi_so)
VALUES ('DEMO-PN001',@supplier,@admin,'posted','Nhập kho dữ liệu mẫu',NOW());
SET @receipt = LAST_INSERT_ID();
INSERT INTO chi_tiet_phieu_nhap (ma_phieu_nhap,ma_bien_the,so_luong,gia_von_don_vi)
SELECT @receipt,ma_bien_the,
CASE ma_sku WHEN 'DEMO-AT-D-S' THEN 10 WHEN 'DEMO-AT-D-M' THEN 15
WHEN 'DEMO-AT-T-S' THEN 12 WHEN 'DEMO-AT-T-M' THEN 20 WHEN 'DEMO-AT-T-L' THEN 8
WHEN 'DEMO-SM-T-S' THEN 5 WHEN 'DEMO-SM-T-M' THEN 8 WHEN 'DEMO-SM-T-L' THEN 2
WHEN 'DEMO-QJ-X-S' THEN 6 WHEN 'DEMO-QJ-X-M' THEN 9 WHEN 'DEMO-QJ-X-L' THEN 3 END,
CASE ma_san_pham WHEN @p1 THEN 85000 WHEN @p2 THEN 145000 ELSE 190000 END
FROM bien_the_san_pham WHERE ma_san_pham IN (@p1,@p2,@p3) AND ma_sku <> 'DEMO-AT-D-L';
UPDATE bien_the_san_pham v JOIN chi_tiet_phieu_nhap i ON i.ma_bien_the=v.ma_bien_the
SET v.so_luong_ton=i.so_luong,v.gia_von_binh_quan=i.gia_von_don_vi
WHERE i.ma_phieu_nhap=@receipt;
INSERT INTO lich_su_ton_kho (ma_bien_the,loai_giao_dich,so_luong_thay_doi,ton_truoc,ton_sau,loai_tham_chieu,ma_tham_chieu,nguoi_tao,ghi_chu)
SELECT ma_bien_the,'import',so_luong,0,so_luong,'import_receipt',@receipt,@admin,'Nhập tồn đầu kỳ mẫu'
FROM chi_tiet_phieu_nhap WHERE ma_phieu_nhap=@receipt;

INSERT INTO ma_giam_gia (ma_ap_dung,loai_giam_gia,gia_tri_giam,gia_tri_don_toi_thieu,giam_toi_da,gioi_han_su_dung,gioi_han_moi_nguoi,ngay_bat_dau,ngay_ket_thuc) VALUES
('DEMO10','percent',10,300000,50000,100,1,DATE_SUB(NOW(),INTERVAL 1 DAY),DATE_ADD(NOW(),INTERVAL 365 DAY)),
('DEMO30K','fixed',30000,400000,NULL,100,1,DATE_SUB(NOW(),INTERVAL 1 DAY),DATE_ADD(NOW(),INTERVAL 365 DAY)),
('DEMOEXPIRED','fixed',20000,100000,NULL,100,1,DATE_SUB(NOW(),INTERVAL 10 DAY),DATE_SUB(NOW(),INTERVAL 1 DAY));
-- Gio co san 2 dong de kiem tra: 2 ao den M + 1 ao trang M = 537000.
INSERT INTO gio_hang (ma_nguoi_dung,ma_bien_the,so_luong)
SELECT @customer,ma_bien_the,CASE ma_sku WHEN 'DEMO-AT-D-M' THEN 2 ELSE 1 END
FROM bien_the_san_pham WHERE ma_sku IN ('DEMO-AT-D-M','DEMO-AT-T-M');
COMMIT;
-- Don hang, thanh toan, doi tra va anh de trong de nhom tu kiem thu/chon anh.
SELECT ma_sku,gia_ban_thuc_te,so_luong_kha_dung FROM vw_ton_kha_dung_bien_the ORDER BY ma_sku;
