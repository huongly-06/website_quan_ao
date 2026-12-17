<?php

class Model
{
    protected $conn;

    // Nhận kết nối cơ sở dữ liệu
    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Lấy danh sách dữ liệu từ CSDL
    public function layDanhSach($sql)
    {
        $result = mysqli_query($this->conn, $sql);
        $danhSach = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $danhSach[] = $row;
        }

        return $danhSach;
    }
}