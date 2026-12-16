<?php
class Home
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Lay danh sach danh muc
    public function getCategories()
    {
        $sql = "SELECT ma_danh_muc, ten_danh_muc
                FROM danh_muc
                WHERE trang_thai = 1
                ORDER BY ma_danh_muc ASC";

        return $this->conn->query($sql)
                    ->fetch_all(MYSQLI_ASSOC);
    }

    // Lay danh sach san pham
    public function getProducts($categoryId = 0)
    {
        $sql = "SELECT
                    sp.ma_san_pham,
                    sp.ten_san_pham,
                    sp.anh_dai_dien,
                    sp.ngay_tao,

                    MIN(
                        CASE
                            WHEN bt.gia_khuyen_mai IS NOT NULL
                            AND bt.gia_khuyen_mai >= 0
                            AND bt.gia_khuyen_mai < bt.gia_ban
                            THEN bt.gia_khuyen_mai

                            ELSE bt.gia_ban
                        END
                    ) AS gia_hien_thi

                FROM san_pham sp

                INNER JOIN danh_muc dm
                    ON sp.ma_danh_muc = dm.ma_danh_muc

                LEFT JOIN bien_the_san_pham bt
                    ON sp.ma_san_pham = bt.ma_san_pham
                    AND bt.trang_thai = 1

                WHERE sp.trang_thai = 1
                    AND dm.trang_thai = 1
                    AND (? = 0 OR sp.ma_danh_muc = ?)

                GROUP BY sp.ma_san_pham,
                         sp.ten_san_pham,
                         sp.anh_dai_dien,
                         sp.ngay_tao

                ORDER BY sp.ngay_tao DESC,
                         sp.ma_san_pham DESC
                LIMIT 12";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "ii", $categoryId, $categoryId
        );

        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}