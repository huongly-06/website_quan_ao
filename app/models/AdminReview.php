<?php

class AdminReview
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Lay danh sach danh gia
    public function getReviews($status = -1)
    {
        $sql = "SELECT dg.ma_danh_gia,
                       dg.ma_san_pham,
                       dg.ma_nguoi_dung,
                       dg.so_sao,
                       dg.noi_dung,
                       dg.hien_thi,
                       dg.ngay_tao,
                       nd.ho_ten,
                       sp.ten_san_pham
                FROM danh_gia dg
                JOIN nguoi_dung nd
                    ON dg.ma_nguoi_dung = nd.ma_nguoi_dung
                JOIN san_pham sp
                    ON dg.ma_san_pham = sp.ma_san_pham
                WHERE (? = -1 OR dg.hien_thi = ?)
                ORDER BY dg.ngay_tao DESC";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("ii", $status, $status);

        $stmt->execute();

        return $stmt->get_result()
                    ->fetch_all(MYSQLI_ASSOC);
    }

    // Duyet hoac an danh gia
    public function updateVisibility($id, $status)
    {
        if (!in_array($status, [0, 1], true)) {
            return false;
        }

        $sql = "UPDATE danh_gia
                SET hien_thi = ?,
                    ngay_cap_nhat = NOW()
                WHERE ma_danh_gia = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("ii", $status, $id);

        $stmt->execute();

        return $stmt->affected_rows === 1;
    }
}