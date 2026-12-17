<?php

class Favorite
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Kiem tra san pham da duoc yeu thich chua
    public function isFavorite($userId, $productId)
    {
        $sql = "SELECT ma_yeu_thich
                FROM san_pham_yeu_thich
                WHERE ma_nguoi_dung = ?
                AND ma_san_pham = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $userId, $productId);
        $stmt->execute();

        return $stmt->get_result()->num_rows > 0;
    }

    // Them san pham vao danh sach yeu thich
    public function add($userId, $productId)
    {
        $sql = "INSERT INTO san_pham_yeu_thich
                    (ma_nguoi_dung, ma_san_pham, ngay_them)
                SELECT ?, sp.ma_san_pham, NOW()
                FROM san_pham sp
                WHERE sp.ma_san_pham = ?
                AND sp.trang_thai = 1
                AND NOT EXISTS (
                    SELECT 1
                    FROM san_pham_yeu_thich yt
                    WHERE yt.ma_nguoi_dung = ?
                    AND yt.ma_san_pham = sp.ma_san_pham
                )
                ON DUPLICATE KEY UPDATE
                    ngay_them = san_pham_yeu_thich.ngay_them";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "iii",
            $userId,
            $productId,
            $userId
        );

        $stmt->execute();

        return $this->isFavorite($userId, $productId);
    }

    // Xoa san pham khoi danh sach yeu thich
    public function remove($userId, $productId)
    {
        $sql = "DELETE FROM san_pham_yeu_thich
                WHERE ma_nguoi_dung = ?
                AND ma_san_pham = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $userId, $productId);

        return $stmt->execute();
    }

    // Lay danh sach san pham yeu thich
    public function getByUser($userId)
    {
        $sql = "SELECT
                    sp.ma_san_pham,
                    sp.ten_san_pham,
                    sp.anh_dai_dien,
                    yt.ngay_them,

                    MIN(
                        CASE
                            WHEN bt.gia_khuyen_mai IS NOT NULL
                                AND bt.gia_khuyen_mai >= 0
                                AND bt.gia_khuyen_mai < bt.gia_ban
                            THEN bt.gia_khuyen_mai
                            ELSE bt.gia_ban
                        END
                    ) AS gia_thap_nhat

                FROM san_pham_yeu_thich yt
                INNER JOIN san_pham sp
                    ON yt.ma_san_pham = sp.ma_san_pham
                LEFT JOIN bien_the_san_pham bt
                    ON sp.ma_san_pham = bt.ma_san_pham
                    AND bt.trang_thai = 1

                WHERE yt.ma_nguoi_dung = ?
                    AND sp.trang_thai = 1

                GROUP BY
                    sp.ma_san_pham,
                    sp.ten_san_pham,
                    sp.anh_dai_dien,
                    yt.ngay_them

                ORDER BY yt.ngay_them DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}