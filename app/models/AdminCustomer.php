<?php
class AdminCustomer
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Lay danh sach va tim kiem khach hang
    public function getCustomers($keyword = '')
    {
        $sql = "SELECT ma_nguoi_dung,
                       ho_ten,
                       email,
                       so_dien_thoai,
                       trang_thai,
                       ngay_tao
                FROM nguoi_dung
                WHERE vai_tro = 'customer'
                AND (ho_ten LIKE ?
                     OR email LIKE ?
                     OR so_dien_thoai LIKE ?)
                ORDER BY ma_nguoi_dung DESC";

        $search = '%' . $keyword . '%';

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "sss",
            $search,
            $search,
            $search
        );

        $stmt->execute();

        return $stmt->get_result()
                    ->fetch_all(MYSQLI_ASSOC);
    }

    // Lay thong tin mot khach hang
    public function getCustomerById($id)
    {
        $sql = "SELECT ma_nguoi_dung,
                       ho_ten,
                       email,
                       so_dien_thoai,
                       trang_thai,
                       ngay_tao
                FROM nguoi_dung
                WHERE ma_nguoi_dung = ?
                AND vai_tro = 'customer'";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $id);

        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // Khoa hoac mo khoa tai khoan
    public function updateStatus($id, $status)
    {
        if (!in_array($status, [0, 1], true)) {
            return false;
        }

        $sql = "UPDATE nguoi_dung
                SET trang_thai = ?
                WHERE ma_nguoi_dung = ?
                AND vai_tro = 'customer'";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("ii", $status, $id);

        $stmt->execute();

        return $stmt->affected_rows === 1;
    }
}