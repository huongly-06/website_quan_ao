<?php
class Product
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Lay danh sach va tim kiem san pham
    public function searchProducts($filters = [])
    {
        $price = "CASE
            WHEN bt.gia_khuyen_mai IS NOT NULL
                AND bt.gia_khuyen_mai >= 0
                AND bt.gia_khuyen_mai < bt.gia_ban
            THEN bt.gia_khuyen_mai
            ELSE bt.gia_ban
        END";

        $sql = "SELECT
                    sp.ma_san_pham,
                    sp.ten_san_pham,
                    sp.anh_dai_dien,
                    dm.ten_danh_muc,
                    MIN($price) AS gia_thap_nhat
                FROM san_pham sp
                INNER JOIN danh_muc dm
                    ON sp.ma_danh_muc = dm.ma_danh_muc
                INNER JOIN bien_the_san_pham bt
                    ON sp.ma_san_pham = bt.ma_san_pham
                WHERE sp.trang_thai = 1
                    AND dm.trang_thai = 1
                    AND bt.trang_thai = 1";

        // Bo loc rong thi khong gioi han ket qua
        $keyword = '%' . ($filters['keyword'] ?? '') . '%';
        $category = (int) ($filters['category'] ?? 0);
        $brand = (int) ($filters['brand'] ?? 0);
        $size = (int) ($filters['size'] ?? 0);
        $color = (int) ($filters['color'] ?? 0);

        // NULL: khong loc theo muc gia nay
        $minPrice = $filters['min_price'] ?? null;
        $maxPrice = $filters['max_price'] ?? null;

        if ($minPrice === '') {
            $minPrice = null;
        }
        if ($maxPrice === '') {
            $maxPrice = null;
        }

        $sql .= " AND sp.ten_san_pham LIKE ?
                  AND (? = 0 OR sp.ma_danh_muc = ?)
                  AND (? = 0 OR sp.ma_thuong_hieu = ?)
                  AND (? = 0 OR bt.ma_kich_thuoc = ?)
                  AND (? = 0 OR bt.ma_mau_sac = ?)
                  AND (? IS NULL OR ($price) >= ?)
                  AND (? IS NULL OR ($price) <= ?)
                  GROUP BY sp.ma_san_pham,
                           sp.ten_san_pham,
                           sp.anh_dai_dien,
                           dm.ten_danh_muc
                  ORDER BY sp.ma_san_pham DESC";

        $stmt = $this->conn->prepare($sql);

        // s: chuoi, i: so nguyen, d: so thuc
        // Moi dau ? trong SQL can mot tham so theo dung thu tu
        $stmt->bind_param(
            "siiiiiiiidddd",
            $keyword,
            $category, $category,
            $brand, $brand,
            $size, $size,
            $color, $color,
            $minPrice, $minPrice,
            $maxPrice, $maxPrice
        );

        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Lay danh muc dang hoat dong
    public function getCategories()
    {
        $sql = "SELECT ma_danh_muc, ten_danh_muc
                FROM danh_muc
                WHERE trang_thai = 1
                ORDER BY ten_danh_muc";

        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }
    // Lay danh sach thuong hieu
    public function getBrands()
    {
        $sql = "SELECT ma_thuong_hieu, ten_thuong_hieu
                FROM thuong_hieu
                WHERE trang_thai = 1
                ORDER BY ten_thuong_hieu";

        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    // Lay danh sach kich thuoc
    public function getSizes()
    {
        $sql = "SELECT ma_kich_thuoc, ten_kich_thuoc
                FROM kich_thuoc
                ORDER BY thu_tu, ma_kich_thuoc";

        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }
    // Lay chi tiet san pham theo ID
    public function getProductById($id)
    {
        $sql = "SELECT sp.*,
                       dm.ten_danh_muc,
                       th.ten_thuong_hieu
                FROM san_pham sp
                INNER JOIN danh_muc dm
                    ON sp.ma_danh_muc = dm.ma_danh_muc
                LEFT JOIN thuong_hieu th
                    ON sp.ma_thuong_hieu = th.ma_thuong_hieu
                    AND th.trang_thai = 1
                WHERE sp.ma_san_pham = ?
                    AND sp.trang_thai = 1
                    AND dm.trang_thai = 1
                    AND EXISTS (
                        SELECT 1
                        FROM bien_the_san_pham bt
                        WHERE bt.ma_san_pham = sp.ma_san_pham
                        AND bt.trang_thai = 1
                    )";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // Lay cac bien the cua san pham
    public function getProductVariants($id)
    {
        $sql = "SELECT
                    bt.ma_bien_the,
                    bt.ma_san_pham,
                    bt.ma_sku,
                    bt.ma_kich_thuoc,
                    bt.ma_mau_sac,
                    kt.ten_kich_thuoc,
                    ms.ten_mau_sac,
                    ms.ma_mau_hex,
                    bt.gia_ban,
                    bt.gia_khuyen_mai,
                    bt.so_luong_ton,
                    bt.so_luong_giu,

                    GREATEST(
                        CAST(bt.so_luong_ton AS SIGNED)
                        - CAST(bt.so_luong_giu AS SIGNED),
                        0
                    ) AS ton_kha_dung,

                    CASE
                        WHEN bt.gia_khuyen_mai IS NOT NULL
                            AND bt.gia_khuyen_mai >= 0
                            AND bt.gia_khuyen_mai < bt.gia_ban
                        THEN bt.gia_khuyen_mai
                        ELSE bt.gia_ban
                    END AS gia_hien_tai

                FROM bien_the_san_pham bt
                INNER JOIN kich_thuoc kt
                    ON bt.ma_kich_thuoc = kt.ma_kich_thuoc
                INNER JOIN mau_sac ms
                    ON bt.ma_mau_sac = ms.ma_mau_sac
                WHERE bt.ma_san_pham = ?
                    AND bt.trang_thai = 1
                ORDER BY kt.thu_tu, ms.ten_mau_sac";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Lay danh sach hinh anh san pham
    public function getProductImages($id)
    {
        $sql = "SELECT ma_hinh_anh, duong_dan_anh
                FROM hinh_anh_san_pham
                WHERE ma_san_pham = ?
                ORDER BY thu_tu, ma_hinh_anh";
    
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    // Lay danh sach mau sac
    public function getColors()
    {
        $sql = "SELECT ma_mau_sac, ten_mau_sac, ma_mau_hex
                FROM mau_sac
                ORDER BY ten_mau_sac";

        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }
}
