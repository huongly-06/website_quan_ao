-- Fashion Store - Du lieu MAU dung chung, chi dung cho moi truong dev.
-- Import sau fashion_store.sql, chay MOT LAN tren CSDL moi/chua co du lieu.
-- Khong xoa hay thay doi cau truc bang. Khong dung tai khoan mau khi deploy.
USE fashion_store;
SET NAMES utf8mb4;
START TRANSACTION;

SET @demo_hash = '$2y$12$7vFBKFw6VPa6B2a4uBS8SeHy6bXvc54KN6hXOe5aNUwPiuHufRmDu';
INSERT INTO users (email,password_hash,full_name,role) VALUES
('admin@fashion.test',@demo_hash,'Quản trị viên mẫu','admin'),
('customer@fashion.test',@demo_hash,'Khách hàng mẫu','customer'),
('customer2@fashion.test',@demo_hash,'Khách hàng thử nghiệm 2','customer');
SET @admin = (SELECT user_id FROM users WHERE email='admin@fashion.test');
SET @customer = (SELECT user_id FROM users WHERE email='customer@fashion.test');
INSERT INTO addresses (user_id,receiver_name,phone,province,ward,street_detail,is_default)
VALUES (@customer,'Khách hàng mẫu','0900000000','Hà Nội','Phường mẫu','Địa chỉ giả lập 01',1);

INSERT INTO categories (category_name,slug) VALUES ('Áo','demo-ao'),('Quần','demo-quan');
SET @ao = (SELECT category_id FROM categories WHERE slug='demo-ao');
SET @quan = (SELECT category_id FROM categories WHERE slug='demo-quan');
INSERT INTO brands (brand_name,description) VALUES ('Fashion Demo','Thương hiệu giả lập để kiểm thử');
SET @brand = LAST_INSERT_ID();
INSERT INTO sizes (size_name,sort_order) VALUES ('S',1),('M',2),('L',3);
SET @s = (SELECT size_id FROM sizes WHERE size_name='S');
SET @m = (SELECT size_id FROM sizes WHERE size_name='M');
SET @l = (SELECT size_id FROM sizes WHERE size_name='L');
INSERT INTO colors (color_name,hex_code) VALUES ('Đen','#171717'),('Trắng','#FFFFFF'),('Xanh','#315A87');
SET @black = (SELECT color_id FROM colors WHERE color_name='Đen');
SET @white = (SELECT color_id FROM colors WHERE color_name='Trắng');
SET @blue = (SELECT color_id FROM colors WHERE color_name='Xanh');
INSERT INTO products (category_id,brand_id,product_name,slug,description,material,gender,origin) VALUES
(@ao,@brand,'Áo thun Basic Cotton','demo-ao-thun-basic','Áo thun trơn nhiều màu, dùng để kiểm thử biến thể.','Cotton','unisex','Việt Nam'),
(@ao,@brand,'Áo sơ mi Oxford','demo-ao-so-mi','Áo sơ mi kiểu cơ bản.','Cotton pha','unisex','Việt Nam'),
(@quan,@brand,'Quần jeans Straight','demo-quan-jeans','Quần jeans dáng suông.','Denim','unisex','Việt Nam');
SET @p1 = (SELECT product_id FROM products WHERE slug='demo-ao-thun-basic');
SET @p2 = (SELECT product_id FROM products WHERE slug='demo-ao-so-mi');
SET @p3 = (SELECT product_id FROM products WHERE slug='demo-quan-jeans');

-- Kho ban dau = 0; nhap kho theo phieu ben duoi.
INSERT INTO product_variants (product_id,size_id,color_id,sku,price,sale_price) VALUES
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

INSERT INTO suppliers (supplier_name) VALUES ('Nhà cung cấp giả lập');
SET @supplier = LAST_INSERT_ID();
INSERT INTO import_receipts (import_code,supplier_id,created_by,status,note,posted_at)
VALUES ('DEMO-PN001',@supplier,@admin,'posted','Nhập kho dữ liệu mẫu',NOW());
SET @receipt = LAST_INSERT_ID();
INSERT INTO import_receipt_items (import_id,variant_id,quantity,unit_cost)
SELECT @receipt,variant_id,
CASE sku WHEN 'DEMO-AT-D-S' THEN 10 WHEN 'DEMO-AT-D-M' THEN 15
WHEN 'DEMO-AT-T-S' THEN 12 WHEN 'DEMO-AT-T-M' THEN 20 WHEN 'DEMO-AT-T-L' THEN 8
WHEN 'DEMO-SM-T-S' THEN 5 WHEN 'DEMO-SM-T-M' THEN 8 WHEN 'DEMO-SM-T-L' THEN 2
WHEN 'DEMO-QJ-X-S' THEN 6 WHEN 'DEMO-QJ-X-M' THEN 9 WHEN 'DEMO-QJ-X-L' THEN 3 END,
CASE product_id WHEN @p1 THEN 85000 WHEN @p2 THEN 145000 ELSE 190000 END
FROM product_variants WHERE product_id IN (@p1,@p2,@p3) AND sku <> 'DEMO-AT-D-L';
UPDATE product_variants v JOIN import_receipt_items i ON i.variant_id=v.variant_id
SET v.stock_quantity=i.quantity,v.average_cost=i.unit_cost
WHERE i.import_id=@receipt;
INSERT INTO inventory_transactions (variant_id,transaction_type,quantity_change,stock_before,stock_after,reference_type,reference_id,created_by,note)
SELECT variant_id,'import',quantity,0,quantity,'import_receipt',@receipt,@admin,'Nhập tồn đầu kỳ mẫu'
FROM import_receipt_items WHERE import_id=@receipt;

INSERT INTO coupons (code,discount_type,discount_value,min_order_amount,max_discount,usage_limit,per_user_limit,starts_at,ends_at) VALUES
('DEMO10','percent',10,300000,50000,100,1,DATE_SUB(NOW(),INTERVAL 1 DAY),DATE_ADD(NOW(),INTERVAL 365 DAY)),
('DEMO30K','fixed',30000,400000,NULL,100,1,DATE_SUB(NOW(),INTERVAL 1 DAY),DATE_ADD(NOW(),INTERVAL 365 DAY)),
('DEMOEXPIRED','fixed',20000,100000,NULL,100,1,DATE_SUB(NOW(),INTERVAL 10 DAY),DATE_SUB(NOW(),INTERVAL 1 DAY));
-- Gio co san 2 dong de kiem tra: 2 ao den M + 1 ao trang M = 537000.
INSERT INTO cart_items (user_id,variant_id,quantity)
SELECT @customer,variant_id,CASE sku WHEN 'DEMO-AT-D-M' THEN 2 ELSE 1 END
FROM product_variants WHERE sku IN ('DEMO-AT-D-M','DEMO-AT-T-M');
COMMIT;
-- Don hang, thanh toan, doi tra va anh de trong de nhom tu kiem thu/chon anh.
SELECT sku,effective_price,available_quantity FROM vw_variant_availability ORDER BY sku;
