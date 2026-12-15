-- FASHION STORE | CSDL dùng chung cho nhóm
-- Hương Ly: bán hàng | Minh Hồng: khách hàng | Phương Ngân: sản phẩm và kho
-- Dùng cho MySQL 8.0.16+ / MariaDB 10.4+ (InnoDB).
-- Khởi tạo trên database mới. Không DROP hay sửa database bookstore.
-- Chạy một lần trên database fashion_store chưa có bảng.
CREATE DATABASE IF NOT EXISTS fashion_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fashion_store;


-- MINH HỒNG: tài khoản và địa chỉ

CREATE TABLE users (
    user_id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email         VARCHAR(255) NOT NULL,
    password_hash VARCHAR(255) NOT NULL COMMENT 'Mật khẩu đã được hash (bcrypt/argon2)',
    full_name     VARCHAR(150) NOT NULL,
    phone         VARCHAR(20) DEFAULT NULL,
    avatar_url    VARCHAR(500) DEFAULT NULL,
    role          ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
    is_active     TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1 = hoạt động, 0 = bị khóa',
    reset_token         VARCHAR(64) DEFAULT NULL COMMENT 'Token dùng để đặt lại mật khẩu',
    reset_expires_at    DATETIME DEFAULT NULL COMMENT 'Thời hạn hiệu lực của token',
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE INDEX uq_users_email (email),
    INDEX idx_users_role (role)
) ENGINE=InnoDB;

CREATE TABLE addresses (
    address_id    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id       INT UNSIGNED NOT NULL,
    receiver_name VARCHAR(150) NOT NULL,
    phone         VARCHAR(20) NOT NULL,
    province      VARCHAR(100) NOT NULL,
    district      VARCHAR(100) DEFAULT NULL,
    ward          VARCHAR(100) NOT NULL,
    street_detail VARCHAR(255) NOT NULL,
    is_default    TINYINT(1) NOT NULL DEFAULT 0,
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_addresses_user (user_id),
    CONSTRAINT fk_addresses_user FOREIGN KEY (user_id)
        REFERENCES users(user_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- PHƯƠNG NGÂN: danh mục và sản phẩm

CREATE TABLE categories (
    category_id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(150) NOT NULL,
    slug          VARCHAR(200) NOT NULL,
    parent_id     INT UNSIGNED DEFAULT NULL COMMENT 'NULL = danh mục gốc',
    description   VARCHAR(500) DEFAULT NULL,
    is_active     TINYINT(1) NOT NULL DEFAULT 1,
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE INDEX uq_categories_slug (slug),
    INDEX idx_categories_parent (parent_id),
    CONSTRAINT fk_categories_parent FOREIGN KEY (parent_id)
        REFERENCES categories(category_id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE brands (
    brand_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    brand_name VARCHAR(150) NOT NULL UNIQUE,
    description TEXT,
    logo_url VARCHAR(500),
    is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE sizes (
    size_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    size_name VARCHAR(50) NOT NULL UNIQUE,
    sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE colors (
    color_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    color_name VARCHAR(50) NOT NULL UNIQUE,
    hex_code CHAR(7)
) ENGINE=InnoDB;

CREATE TABLE products (
    product_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    brand_id INT UNSIGNED DEFAULT NULL,
    product_name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    description TEXT,
    material VARCHAR(255),
    gender ENUM('male','female','unisex') NOT NULL DEFAULT 'unisex',
    origin VARCHAR(100),
    thumbnail VARCHAR(500),
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(category_id),
    FOREIGN KEY (brand_id) REFERENCES brands(brand_id) ON DELETE SET NULL,
    INDEX idx_products_active_category (is_active,category_id)
) ENGINE=InnoDB;

CREATE TABLE product_variants (
    variant_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id INT UNSIGNED NOT NULL,
    size_id INT UNSIGNED NOT NULL,
    color_id INT UNSIGNED NOT NULL,
    sku VARCHAR(100) NOT NULL UNIQUE,
    price DECIMAL(12,2) NOT NULL,
    sale_price DECIMAL(12,2) DEFAULT NULL,
    stock_quantity INT UNSIGNED NOT NULL DEFAULT 0,
    reserved_quantity INT UNSIGNED NOT NULL DEFAULT 0,
    average_cost DECIMAL(12,2) NOT NULL DEFAULT 0 COMMENT 'Giá vốn bình quân, cập nhật lúc nhập kho',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_variant (product_id,size_id,color_id),
    FOREIGN KEY (product_id) REFERENCES products(product_id),
    FOREIGN KEY (size_id) REFERENCES sizes(size_id),
    FOREIGN KEY (color_id) REFERENCES colors(color_id),
    CHECK (price >= 0),
    CHECK (sale_price IS NULL OR (sale_price >= 0 AND sale_price <= price)),
    CHECK (reserved_quantity <= stock_quantity),
    CHECK (average_cost >= 0)
) ENGINE=InnoDB;

CREATE TABLE product_images (
    image_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id INT UNSIGNED NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE suppliers (
    supplier_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    supplier_name VARCHAR(200) NOT NULL,
    phone VARCHAR(20), email VARCHAR(255), address VARCHAR(500),
    is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE import_receipts (
    import_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    import_code VARCHAR(50) NOT NULL UNIQUE,
    supplier_id INT UNSIGNED NOT NULL,
    created_by INT UNSIGNED NOT NULL,
    status ENUM('draft','posted','cancelled') NOT NULL DEFAULT 'draft',
    note VARCHAR(500),
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    posted_at DATETIME DEFAULT NULL,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(supplier_id),
    FOREIGN KEY (created_by) REFERENCES users(user_id)
) ENGINE=InnoDB;

CREATE TABLE import_receipt_items (
    import_item_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    import_id INT UNSIGNED NOT NULL,
    variant_id INT UNSIGNED NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    unit_cost DECIMAL(12,2) NOT NULL,
    UNIQUE KEY uq_import_variant (import_id,variant_id),
    FOREIGN KEY (import_id) REFERENCES import_receipts(import_id),
    FOREIGN KEY (variant_id) REFERENCES product_variants(variant_id),
    CHECK (quantity > 0), CHECK (unit_cost >= 0)
) ENGINE=InnoDB;

CREATE TABLE inventory_transactions (
    transaction_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    variant_id INT UNSIGNED NOT NULL,
    transaction_type ENUM('import','sale','return','adjustment') NOT NULL,
    quantity_change INT NOT NULL COMMENT 'Số có dấu: nhập dương, xuất âm',
    stock_before INT UNSIGNED NOT NULL,
    stock_after INT UNSIGNED NOT NULL,
    reference_type ENUM('import_receipt','order','return_request','manual') NOT NULL,
    reference_id INT UNSIGNED DEFAULT NULL COMMENT 'Tham chiếu theo reference_type; PHP kiểm tra',
    created_by INT UNSIGNED DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    note VARCHAR(500),
    FOREIGN KEY (variant_id) REFERENCES product_variants(variant_id),
    FOREIGN KEY (created_by) REFERENCES users(user_id) ON DELETE SET NULL,
    UNIQUE KEY uq_inventory_reference (reference_type,reference_id,variant_id,transaction_type),
    CHECK (quantity_change <> 0),
    CHECK (CAST(stock_after AS SIGNED) = CAST(stock_before AS SIGNED) + quantity_change)
) ENGINE=InnoDB;


-- HƯƠNG LY: giỏ hàng, khuyến mãi, đơn hàng, đổi trả, thanh toán

CREATE TABLE cart_items (
    cart_item_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    variant_id INT UNSIGNED NOT NULL,
    quantity SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    added_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_cart_user_variant (user_id,variant_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (variant_id) REFERENCES product_variants(variant_id) ON DELETE CASCADE,
    CHECK (quantity >= 1)
) ENGINE=InnoDB;

CREATE TABLE coupons (
    coupon_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    discount_type ENUM('percent','fixed') NOT NULL,
    discount_value DECIMAL(12,2) NOT NULL,
    min_order_amount DECIMAL(14,2) NOT NULL DEFAULT 0,
    max_discount DECIMAL(12,2) DEFAULT NULL,
    usage_limit INT UNSIGNED DEFAULT NULL,
    per_user_limit INT UNSIGNED NOT NULL DEFAULT 1,
    starts_at DATETIME NOT NULL,
    ends_at DATETIME NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    CHECK (discount_value > 0),
    CHECK (discount_type <> 'percent' OR discount_value <= 100),
    CHECK (min_order_amount >= 0),
    CHECK (max_discount IS NULL OR max_discount >= 0),
    CHECK (per_user_limit > 0), CHECK (ends_at > starts_at)
) ENGINE=InnoDB;

CREATE TABLE orders (
    order_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_code VARCHAR(50) NOT NULL UNIQUE,
    user_id INT UNSIGNED NOT NULL,
    receiver_name VARCHAR(150) NOT NULL,
    receiver_phone VARCHAR(20) NOT NULL,
    shipping_address VARCHAR(500) NOT NULL,
    subtotal DECIMAL(14,2) NOT NULL,
    shipping_fee DECIMAL(12,2) NOT NULL DEFAULT 0,
    discount_amount DECIMAL(14,2) NOT NULL DEFAULT 0,
    total_amount DECIMAL(14,2) NOT NULL,
    payment_method ENUM('cod','bank_transfer') NOT NULL DEFAULT 'cod',
    payment_status ENUM('unpaid','paid','partially_refunded','refunded') NOT NULL DEFAULT 'unpaid',
    order_status ENUM('pending','confirmed','packing','shipping','delivered','cancelled','returned') NOT NULL DEFAULT 'pending',
    note VARCHAR(500),
    ordered_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    confirmed_at DATETIME DEFAULT NULL,
    shipped_at DATETIME DEFAULT NULL,
    delivered_at DATETIME DEFAULT NULL,
    cancelled_at DATETIME DEFAULT NULL,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    INDEX idx_orders_status_date (order_status,ordered_at),
    INDEX idx_orders_delivered (delivered_at),
    CHECK (subtotal >= 0 AND shipping_fee >= 0 AND discount_amount >= 0 AND discount_amount <= subtotal),
    CHECK (total_amount = subtotal + shipping_fee - discount_amount)
) ENGINE=InnoDB;

CREATE TABLE order_items (
    order_item_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    variant_id INT UNSIGNED NOT NULL,
    product_name VARCHAR(255) NOT NULL COMMENT 'Snapshot tên lúc đặt',
    sku VARCHAR(100) NOT NULL,
    size_name VARCHAR(50) NOT NULL,
    color_name VARCHAR(50) NOT NULL,
    quantity SMALLINT UNSIGNED NOT NULL,
    unit_price DECIMAL(12,2) NOT NULL,
    unit_cost DECIMAL(12,2) DEFAULT NULL COMMENT 'Chốt giá vốn lúc xuất kho',
    total_price DECIMAL(14,2) NOT NULL,
    UNIQUE KEY uq_order_variant (order_id,variant_id),
    FOREIGN KEY (order_id) REFERENCES orders(order_id),
    FOREIGN KEY (variant_id) REFERENCES product_variants(variant_id),
    CHECK (quantity >= 1 AND unit_price >= 0),
    CHECK (unit_cost IS NULL OR unit_cost >= 0),
    CHECK (total_price = quantity * unit_price)
) ENGINE=InnoDB;

CREATE TABLE order_status_history (
    history_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    old_status ENUM('pending','confirmed','packing','shipping','delivered','cancelled','returned') DEFAULT NULL,
    new_status ENUM('pending','confirmed','packing','shipping','delivered','cancelled','returned') NOT NULL,
    changed_by INT UNSIGNED DEFAULT NULL,
    note VARCHAR(300),
    changed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(order_id),
    FOREIGN KEY (changed_by) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE coupon_usages (
    usage_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    coupon_id INT UNSIGNED NOT NULL,
    order_id INT UNSIGNED NOT NULL UNIQUE,
    coupon_code VARCHAR(50) NOT NULL COMMENT 'Snapshot mã lúc áp dụng',
    status ENUM('reserved','used','released') NOT NULL DEFAULT 'reserved',
    used_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (coupon_id) REFERENCES coupons(coupon_id),
    FOREIGN KEY (order_id) REFERENCES orders(order_id),
    INDEX idx_coupon_usage (coupon_id,status)
) ENGINE=InnoDB;

CREATE TABLE return_requests (
    return_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    request_type ENUM('return','exchange') NOT NULL DEFAULT 'return',
    reason TEXT NOT NULL,
    status ENUM('pending','approved','rejected','received','completed','cancelled') NOT NULL DEFAULT 'pending',
    processed_by INT UNSIGNED DEFAULT NULL,
    admin_note TEXT,
    requested_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    completed_at DATETIME DEFAULT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id),
    FOREIGN KEY (processed_by) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE return_items (
    return_item_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    return_id INT UNSIGNED NOT NULL,
    order_item_id INT UNSIGNED NOT NULL,
    quantity SMALLINT UNSIGNED NOT NULL,
    replacement_variant_id INT UNSIGNED DEFAULT NULL COMMENT 'Chỉ dùng khi đổi hàng',
    restock_quantity SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    UNIQUE KEY uq_return_order_item (return_id,order_item_id),
    FOREIGN KEY (return_id) REFERENCES return_requests(return_id),
    FOREIGN KEY (order_item_id) REFERENCES order_items(order_item_id),
    FOREIGN KEY (replacement_variant_id) REFERENCES product_variants(variant_id),
    CHECK (quantity >= 1 AND restock_quantity <= quantity)
) ENGINE=InnoDB;

CREATE TABLE payments (
    payment_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    return_id INT UNSIGNED DEFAULT NULL,
    transaction_code VARCHAR(100) NOT NULL UNIQUE,
    transaction_type ENUM('charge','refund') NOT NULL DEFAULT 'charge',
    method ENUM('cod','bank_transfer') NOT NULL,
    amount DECIMAL(14,2) NOT NULL,
    status ENUM('pending','success','failed','cancelled') NOT NULL DEFAULT 'pending',
    external_reference VARCHAR(150) DEFAULT NULL UNIQUE,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    completed_at DATETIME DEFAULT NULL,
    note VARCHAR(500),
    FOREIGN KEY (order_id) REFERENCES orders(order_id),
    FOREIGN KEY (return_id) REFERENCES return_requests(return_id),
    INDEX idx_payments_completed (status,completed_at),
    CHECK (amount >= 0),
    CHECK (transaction_type = 'refund' OR return_id IS NULL)
) ENGINE=InnoDB;


-- MINH HỒNG: tương tác khách hàng

CREATE TABLE reviews (
    review_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    rating TINYINT UNSIGNED NOT NULL,
    comment TEXT,
    is_visible TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_reviews_user_product (user_id,product_id),
    FOREIGN KEY (product_id) REFERENCES products(product_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    CHECK (rating BETWEEN 1 AND 5)
) ENGINE=InnoDB;

CREATE TABLE review_images (
    image_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    review_id INT UNSIGNED NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    FOREIGN KEY (review_id) REFERENCES reviews(review_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE wishlists (
    wishlist_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    added_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_wishlist_user_product (user_id,product_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Views: giá và tồn khả dụng, đánh giá, doanh số giao thành công, dòng tiền.
CREATE VIEW vw_variant_availability AS
SELECT variant_id,product_id,size_id,color_id,sku,
       COALESCE(sale_price,price) AS effective_price,
       stock_quantity,reserved_quantity,stock_quantity-reserved_quantity AS available_quantity,is_active
FROM product_variants;

CREATE VIEW vw_product_ratings AS
SELECT p.product_id, COALESCE(ROUND(AVG(r.rating),1),0) AS avg_rating, COUNT(r.review_id) AS review_count
FROM products p LEFT JOIN reviews r ON r.product_id=p.product_id AND r.is_visible=1
GROUP BY p.product_id;

-- Doanh số giao thành công trước hoàn trả, đã trừ voucher và gồm phí vận chuyển.
-- Không phải lợi nhuận hoặc doanh thu thuần sau hoàn tiền.
CREATE VIEW vw_monthly_revenue AS
SELECT YEAR(delivered_at) AS order_year, MONTH(delivered_at) AS order_month,
       COUNT(*) AS delivered_orders, SUM(total_amount) AS gross_delivered_sales
FROM orders WHERE delivered_at IS NOT NULL AND order_status IN ('delivered','returned')
GROUP BY YEAR(delivered_at), MONTH(delivered_at);

CREATE VIEW vw_monthly_cashflow AS
SELECT YEAR(completed_at) AS payment_year, MONTH(completed_at) AS payment_month,
       SUM(CASE WHEN transaction_type='charge' THEN amount ELSE 0 END) AS receipts,
       SUM(CASE WHEN transaction_type='refund' THEN amount ELSE 0 END) AS refunds,
       SUM(CASE WHEN transaction_type='charge' THEN amount ELSE -amount END) AS net_cashflow
FROM payments WHERE status='success' AND completed_at IS NOT NULL
GROUP BY YEAR(completed_at),MONTH(completed_at);

-- QUY TẮC PHP (không có trigger trừ kho):
-- Đặt hàng: transaction, khóa biến thể/coupon, kiểm tra giá và tồn khả dụng, tăng reserved,
-- tạo orders + order_items + lịch sử + coupon usage, xóa dòng giỏ đã đặt, commit.
-- Hủy trước xuất kho: giảm reserved, giải phóng coupon; hoàn tiền nếu đã thu.
-- Chuyển shipping: xuất kho một lần, giảm stock và reserved, chốt unit_cost, ghi inventory.
-- Giao thành công: ghi delivered_at; cập nhật payment chỉ khi đã xác nhận thực thu.
-- Đổi trả: kiểm tra đúng order_item thuộc đơn và tổng lượng trả không vượt lượng mua;
-- chỉ nhập lại hàng đạt điều kiện; đổi hàng tạo đơn thay thế theo chính sách đã thống nhất.
-- Mỗi thay đổi trạng thái phải ghi lịch sử trong cùng transaction.
-- Không xóa cứng dữ liệu có đơn hàng/phiếu kho; dùng is_active.

