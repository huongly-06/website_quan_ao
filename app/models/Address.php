<?php
class Address
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Lay danh sach dia chi cua nguoi dung
    public function getByUserId($userId)
    {
        $sql = "SELECT * FROM dia_chi
                WHERE ma_nguoi_dung = ?
                ORDER BY mac_dinh DESC, ma_dia_chi DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Them dia chi moi
    public function create(
        $userId, $name, $phone, $province,
        $district, $ward, $detail
    ) {
        $sql = "INSERT INTO dia_chi
                (ma_nguoi_dung, ten_nguoi_nhan,
                so_dien_thoai, tinh_thanh,
                quan_huyen, phuong_xa, dia_chi_cu_the)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "issssss",
            $userId,
            $name,
            $phone,
            $province,
            $district,
            $ward,
            $detail
        );

        return $stmt->execute();
    }

// Sua dia chi
public function update(
    $id, $userId, $name, $phone,
    $province, $district, $ward, $detail
) {
    $sql = "UPDATE dia_chi
            SET ten_nguoi_nhan = ?,
                so_dien_thoai = ?,
                tinh_thanh = ?,
                quan_huyen = ?,
                phuong_xa = ?,
                dia_chi_cu_the = ?
            WHERE ma_dia_chi = ?
            AND ma_nguoi_dung = ?";

    $stmt = $this->conn->prepare($sql);

    $stmt->bind_param(
        "ssssssii",
        $name,
        $phone,
        $province,
        $district,
        $ward,
        $detail,
        $id,
        $userId
    );

    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        return true;
    }

    // Kiem tra truong hop du lieu khong thay doi
    $stmt = $this->conn->prepare(
        "SELECT ma_dia_chi FROM dia_chi
         WHERE ma_dia_chi = ?
         AND ma_nguoi_dung = ?"
    );

    $stmt->bind_param("ii", $id, $userId);
    $stmt->execute();

    return $stmt->get_result()->num_rows > 0;
}

// Xoa dia chi
public function delete($id, $userId)
{
    $sql = "DELETE FROM dia_chi
            WHERE ma_dia_chi = ?
            AND ma_nguoi_dung = ?";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("ii", $id, $userId);
    $stmt->execute();

    return $stmt->affected_rows > 0;
}

// Dat dia chi mac dinh
public function setDefault($id, $userId)
{
    $this->conn->begin_transaction();

    try {
        // Khoa nguoi dung de tranh cap nhat dong thoi
        $stmt = $this->conn->prepare(
            "SELECT ma_nguoi_dung FROM nguoi_dung
             WHERE ma_nguoi_dung = ? FOR UPDATE"
        );

        $stmt->bind_param("i", $userId);
        $stmt->execute();

        // Kiem tra dia chi thuoc nguoi dung
        $stmt = $this->conn->prepare(
            "SELECT ma_dia_chi FROM dia_chi
             WHERE ma_dia_chi = ?
             AND ma_nguoi_dung = ? FOR UPDATE"
        );

        $stmt->bind_param("ii", $id, $userId);
        $stmt->execute();

        if ($stmt->get_result()->num_rows == 0) {
            $this->conn->rollback();
            return false;
        }

        // Bo dia chi mac dinh cu
        $stmt = $this->conn->prepare(
            "UPDATE dia_chi SET mac_dinh = 0
             WHERE ma_nguoi_dung = ?"
        );

        $stmt->bind_param("i", $userId);

        if (!$stmt->execute()) {
            throw new Exception("Update failed");
        }

        // Dat dia chi mac dinh moi
        $stmt = $this->conn->prepare(
            "UPDATE dia_chi SET mac_dinh = 1
             WHERE ma_dia_chi = ?
             AND ma_nguoi_dung = ?"
        );

        $stmt->bind_param("ii", $id, $userId);

        if (!$stmt->execute()) {
            throw new Exception("Update failed");
        }

        $this->conn->commit();
        return true;

    } catch (Throwable $e) {

        $this->conn->rollback();
        return false;
    }
}
}