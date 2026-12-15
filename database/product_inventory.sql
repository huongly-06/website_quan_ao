CREATE DATABASE IF NOT EXISTS website_quan_ao
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE website_quan_ao;

CREATE TABLE categories (
    category_id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(150) NOT NULL,
    slug          VARCHAR(200) NOT NULL,
    parent_id     INT UNSIGNED DEFAULT NULL,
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
    brand_id    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    brand_name  VARCHAR(150) NOT NULL,
    slug        VARCHAR(200) NOT NULL,
    logo_url    VARCHAR(500) DEFAULT NULL,
    description VARCHAR(500) DEFAULT NULL,
    is_active   TINYINT(1) NOT NULL DEFAULT 1,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    UNIQUE INDEX uq_brands_slug (slug)
) ENGINE=InnoDB;

CREATE TABLE products (
    product_id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id  INT UNSIGNED DEFAULT NULL,
    brand_id     INT UNSIGNED DEFAULT NULL,
    product_name VARCHAR(255) NOT NULL,
    slug         VARCHAR(255) NOT NULL,
    description  TEXT DEFAULT NULL,
    material     VARCHAR(150) DEFAULT NULL,
    size_guide   TEXT DEFAULT NULL,
    base_price   DECIMAL(12, 0) NOT NULL DEFAULT 0,
    thumbnail    VARCHAR(500) DEFAULT NULL,
    total_sold   INT UNSIGNED NOT NULL DEFAULT 0,
    avg_rating   DECIMAL(2, 1) NOT NULL DEFAULT 0.0,
    is_active    TINYINT(1) NOT NULL DEFAULT 1,
    created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE INDEX uq_products_slug (slug),
    INDEX idx_products_category (category_id),
    INDEX idx_products_brand (brand_id),
    CONSTRAINT fk_products_category FOREIGN KEY (category_id)
        REFERENCES categories(category_id) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_products_brand FOREIGN KEY (brand_id)
        REFERENCES brands(brand_id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE product_images (
    image_id    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id  INT UNSIGNED NOT NULL,
    image_url   VARCHAR(500) NOT NULL,
    is_primary  TINYINT(1) NOT NULL DEFAULT 0,
    sort_order  INT NOT NULL DEFAULT 0,

    INDEX idx_product_images_product (product_id),
    CONSTRAINT fk_product_images_product FOREIGN KEY (product_id)
        REFERENCES products(product_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE product_variants (
    variant_id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id          INT UNSIGNED NOT NULL,
    sku                 VARCHAR(100) NOT NULL,
    size                VARCHAR(20) NOT NULL,
    color               VARCHAR(50) NOT NULL,
    color_code          VARCHAR(20) DEFAULT NULL,
    price               DECIMAL(12, 0) NOT NULL,
    stock_quantity      INT NOT NULL DEFAULT 0,
    reserved_qty        INT NOT NULL DEFAULT 0,
    low_stock_threshold INT NOT NULL DEFAULT 5,
    is_active           TINYINT(1) NOT NULL DEFAULT 1,
    created_at          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE INDEX uq_variants_sku (sku),
    UNIQUE INDEX uq_product_size_color (product_id, size, color),
    INDEX idx_variants_product (product_id),
    CONSTRAINT fk_variants_product FOREIGN KEY (product_id)
        REFERENCES products(product_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE suppliers (
    supplier_id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    supplier_name VARCHAR(200) NOT NULL,
    phone         VARCHAR(20) DEFAULT NULL,
    email         VARCHAR(150) DEFAULT NULL,
    address       VARCHAR(255) DEFAULT NULL,
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE stock_receipts (
    receipt_id    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    receipt_code  VARCHAR(50) NOT NULL,
    supplier_id   INT UNSIGNED DEFAULT NULL,
    created_by    INT UNSIGNED DEFAULT NULL,
    total_amount  DECIMAL(14, 0) NOT NULL DEFAULT 0,
    note          VARCHAR(500) DEFAULT NULL,
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    UNIQUE INDEX uq_receipt_code (receipt_code),
    CONSTRAINT fk_receipt_supplier FOREIGN KEY (supplier_id)
        REFERENCES suppliers(supplier_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE stock_receipt_items (
    item_id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    receipt_id    INT UNSIGNED NOT NULL,
    variant_id    INT UNSIGNED NOT NULL,
    quantity      INT UNSIGNED NOT NULL,
    import_price  DECIMAL(12, 0) NOT NULL,

    CONSTRAINT fk_receipt_items_receipt FOREIGN KEY (receipt_id)
        REFERENCES stock_receipts(receipt_id) ON DELETE CASCADE,
    CONSTRAINT fk_receipt_items_variant FOREIGN KEY (variant_id)
        REFERENCES product_variants(variant_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE inventory_transactions (
    transaction_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    variant_id     INT UNSIGNED NOT NULL,
    type           ENUM('import', 'reserve', 'release', 'export', 'return', 'adjust') NOT NULL,
    quantity       INT NOT NULL,
    stock_after    INT NOT NULL,
    reference_type VARCHAR(50) DEFAULT NULL,
    reference_id   INT UNSIGNED DEFAULT NULL,
    note           VARCHAR(255) DEFAULT NULL,
    created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_inv_trans_variant (variant_id),
    CONSTRAINT fk_inv_trans_variant FOREIGN KEY (variant_id)
        REFERENCES product_variants(variant_id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO categories (category_id, category_name, slug, parent_id) VALUES
(1, 'Áo Nam', 'ao-nam', NULL),
(2, 'Quần Nam', 'quan-nam', NULL),
(3, 'Áo Thun', 'ao-thun', 1),
(4, 'Áo Sơ Mi', 'ao-so-mi', 1),
(5, 'Quần Jeans', 'quan-jeans', 2);

INSERT INTO brands (brand_id, brand_name, slug) VALUES
(1, 'Coolmate', 'coolmate'),
(2, 'Routine', 'routine'),
(3, 'Yody', 'yody');

INSERT INTO products (product_id, category_id, brand_id, product_name, slug, description, material, size_guide, base_price, thumbnail) VALUES
(1, 3, 1, 'Áo Thun Cotton Compact Cổ Tròn', 'ao-thun-cotton-compact', 'Áo thun nam form Regular Fit thoáng mát, chống nhăn.', '100% Cotton Compact', 'Size M: 55-65kg | Size L: 66-75kg | Size XL: 76-85kg', 249000, 'ao-thun-trang.jpg'),
(2, 4, 2, 'Áo Sơ Mi Oxford Dài Tay', 'ao-so-mi-oxford-dai-tay', 'Áo sơ mi công sở trẻ trung, dễ phối đồ.', 'Vải Oxford cao cấp', 'Size M: 55-64kg | Size L: 65-74kg', 420000, 'so-mi-xanh.jpg'),
(3, 5, 3, 'Quần Jeans Slimfit Co Giãn', 'quan-jeans-slimfit', 'Quần bò nam co giãn nhẹ, giữ form tốt.', '98% Cotton, 2% Spandex', 'Size 30: 60-65kg | Size 31: 66-72kg | Size 32: 73-78kg', 499000, 'quan-jean-den.jpg');

INSERT INTO product_images (product_id, image_url, is_primary, sort_order) VALUES
(1, 'ao-thun-trang.jpg', 1, 1),
(1, 'ao-thun-den.jpg', 0, 2),
(2, 'so-mi-xanh.jpg', 1, 1),
(3, 'quan-jean-den.jpg', 1, 1);

INSERT INTO product_variants (variant_id, product_id, sku, size, color, color_code, price, stock_quantity, reserved_qty, low_stock_threshold) VALUES
(1, 1, 'AT-CM-TRANG-M', 'M', 'Trắng', '#FFFFFF', 249000, 50, 0, 5),
(2, 1, 'AT-CM-TRANG-L', 'L', 'Trắng', '#FFFFFF', 249000, 35, 0, 5),
(3, 1, 'AT-CM-DEN-L',   'L', 'Đen',   '#000000', 249000, 40, 0, 5),
(4, 2, 'SM-RT-XANH-M',  'M', 'Xanh Nhạt', '#ADD8E6', 420000, 20, 0, 5),
(5, 2, 'SM-RT-XANH-L',  'L', 'Xanh Nhạt', '#ADD8E6', 420000, 4,  0, 5),
(6, 3, 'QJ-YD-DEN-31',  '31', 'Đen',  '#1C1C1C', 499000, 25, 0, 5);

INSERT INTO suppliers (supplier_id, supplier_name, phone, email, address) VALUES
(1, 'Xưởng May Gia Công Hà Nội', '0987654321', 'xuongmayhn@gmail.com', 'Thanh Trì, Hà Nội');

INSERT INTO stock_receipts (receipt_id, receipt_code, supplier_id, created_by, total_amount, note) VALUES
(1, 'PN-202612-001', 1, 1, 12000000, 'Nhập lô hàng đầu vụ');

INSERT INTO stock_receipt_items (receipt_id, variant_id, quantity, import_price) VALUES
(1, 1, 50, 120000),
(1, 2, 35, 120000),
(1, 4, 20, 220000);

INSERT INTO inventory_transactions (variant_id, type, quantity, stock_after, reference_type, reference_id, note) VALUES
(1, 'import', 50, 50, 'stock_receipt', 1, 'Nhập kho theo phiếu PN-202612-001'),
(2, 'import', 35, 35, 'stock_receipt', 1, 'Nhập kho theo phiếu PN-202612-001'),
(4, 'import', 20, 20, 'stock_receipt', 1, 'Nhập kho theo phiếu PN-202612-001');
