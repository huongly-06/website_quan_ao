<?php

class Review
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Lay danh sach danh gia da duyet
    public function getVisibleReviews($productId)
    {
        $sql = "SELECT
                    dg.ma_danh_gia,
                    dg.so_sao,
                    dg.noi_dung,
                    dg.ngay_tao,
                    nd.ho_ten
                FROM danh_gia dg
                INNER JOIN nguoi_dung nd
                    ON dg.ma_nguoi_dung = nd.ma_nguoi_dung
                WHERE dg.ma_san_pham = ?
                AND dg.hien_thi = 1
                ORDER BY dg.ngay_tao DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $productId);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Kiem tra khach hang da mua san pham chua
    public function canReview($userId, $productId)
    {
        $sql = "SELECT dh.ma_don_hang
                FROM don_hang dh
                INNER JOIN chi_tiet_don_hang ct
                    ON dh.ma_don_hang = ct.ma_don_hang
                INNER JOIN bien_the_san_pham bt
                    ON ct.ma_bien_the = bt.ma_bien_the
                WHERE dh.ma_nguoi_dung = ?
                AND bt.ma_san_pham = ?
                AND dh.trang_thai_don_hang = 'delivered'
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $userId, $productId);
        $stmt->execute();

        return $stmt->get_result()->num_rows > 0;
    }

    // Kiem tra da danh gia san pham chua
    public function hasReviewed($userId, $productId)
    {
        $sql = "SELECT ma_danh_gia
                FROM danh_gia
                WHERE ma_nguoi_dung = ?
                AND ma_san_pham = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $userId, $productId);
        $stmt->execute();

        return $stmt->get_result()->num_rows > 0;
    }

    // Them danh gia moi
    public function addReview(
        $userId,
        $productId,
        $stars,
        $content
    )
    {
        if ($stars < 1 || $stars > 5
            || trim($content) === '') {
            return false;
        }

        $sql = "INSERT INTO danh_gia
                    (
                        ma_nguoi_dung,
                        ma_san_pham,
                        so_sao,
                        noi_dung,
                        hien_thi,
                        ngay_tao,
                        ngay_cap_nhat
                    )
                SELECT ?, ?, ?, ?, 0, NOW(), NOW()
                FROM DUAL
                WHERE EXISTS (
                    SELECT 1
                    FROM don_hang dh
                    INNER JOIN chi_tiet_don_hang ct
                        ON dh.ma_don_hang = ct.ma_don_hang
                    INNER JOIN bien_the_san_pham bt
                        ON ct.ma_bien_the = bt.ma_bien_the
                    WHERE dh.ma_nguoi_dung = ?
                    AND bt.ma_san_pham = ?
                    AND dh.trang_thai_don_hang = 'delivered'
                )
                AND NOT EXISTS (
                    SELECT 1
                    FROM danh_gia
                    WHERE ma_nguoi_dung = ?
                    AND ma_san_pham = ?
                )";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "iiisiiii",
            $userId,
            $productId,
            $stars,
            $content,
            $userId,
            $productId,
            $userId,
            $productId
        );

        try {

            $stmt->execute();

            return $stmt->affected_rows === 1;

        } catch (mysqli_sql_exception $e) {

            if ((int) $e->getCode() === 1062) {
                return false;
            }

            throw $e;
        }
    }
}