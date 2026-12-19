<?php
// Model xu ly tai khoan nguoi dung
class User
{
    private $conn;

    // Nhan ket noi database
    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Tim nguoi dung theo email
    public function findByEmail($email)
    {
        $sql = "SELECT * FROM nguoi_dung
                WHERE email = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // Tim nguoi dung theo ID
    public function findById($id)
    {
        $sql = "SELECT * FROM nguoi_dung
                WHERE ma_nguoi_dung = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // Kiem tra mat khau truoc khi ma hoa
    public function isValidPassword($password)
    {
        return is_string($password)
            && strlen($password) >= 8
            && strlen($password) <= 72
            && strpos($password, "\0") === false;
    }

    // Dang ky tai khoan
    public function register($email, $password, $name, $phone)
    {
        $email = trim($email);
        $name = trim($name);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)
            || $name == "" || !$this->isValidPassword($password)) {
            return false;
        }

        // Kiem tra email da ton tai
        if ($this->findByEmail($email)) {
            return false;
        }

        // Ma hoa mat khau
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO nguoi_dung
                (email, mat_khau_hash, ho_ten, so_dien_thoai)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "ssss",
            $email,
            $hash,
            $name,
            $phone
        );

        return $stmt->execute();
    }

    // Kiem tra dang nhap
    public function login($email, $password)
    {
        if (!is_string($password)) {
            return false;
        }

        $user = $this->findByEmail($email);

        if (!$user) {
            return false;
        }

        // Kiem tra tai khoan bi khoa
        if ($user['trang_thai'] != 1) {
            return false;
        }

        // Kiem tra mat khau
        if (password_verify(
            $password,
            $user['mat_khau_hash']
        )) {
            unset($user['mat_khau_hash']);
            unset($user['token_dat_lai_mat_khau']);
            return $user;
        }

        return false;
    }

    // Cap nhat thong tin ca nhan
    public function updateProfile($id, $name, $phone)
    {
        $name = trim($name);

        if ($name == "") {
            return false;
        }

        $sql = "UPDATE nguoi_dung
                SET ho_ten = ?, so_dien_thoai = ?
                WHERE ma_nguoi_dung = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssi", $name, $phone, $id);

        return $stmt->execute();
    }

    // Doi mat khau
    public function changePassword($id, $oldPass, $newPass)
    {
        if (!is_string($oldPass) || !$this->isValidPassword($newPass)) {
            return false;
        }

        $user = $this->findById($id);

        if (!$user) {
            return false;
        }

        // Kiem tra mat khau cu
        if (!password_verify(
            $oldPass,
            $user['mat_khau_hash']
        )) {
            return false;
        }

        // Ma hoa mat khau moi
        $hash = password_hash($newPass, PASSWORD_DEFAULT);

        $sql = "UPDATE nguoi_dung
                SET mat_khau_hash = ?
                WHERE ma_nguoi_dung = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $hash, $id);

        return $stmt->execute();
    }

    // Tao token dat lai mat khau
    public function createPasswordResetToken($email)
    {
        $token = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $token);

        $sql = "UPDATE nguoi_dung
                SET token_dat_lai_mat_khau = ?,
                    han_token_dat_lai = DATE_ADD(NOW(), INTERVAL 15 MINUTE)
                WHERE email = ?
                AND trang_thai = 1
                AND vai_tro = 'customer'";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $tokenHash, $email);
        $stmt->execute();

        return $stmt->affected_rows === 1 ? $token : null;
    }

    // Kiem tra token dat lai mat khau
    public function isPasswordResetTokenValid($token)
    {
        if (!preg_match('/\A[0-9a-f]{64}\z/', $token)) {
            return false;
        }

        $tokenHash = hash('sha256', $token);

        $sql = "SELECT ma_nguoi_dung
                FROM nguoi_dung
                WHERE token_dat_lai_mat_khau = ?
                AND han_token_dat_lai > NOW()
                AND trang_thai = 1
                AND vai_tro = 'customer'";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $tokenHash);
        $stmt->execute();

        return $stmt->get_result()->num_rows === 1;
    }

    // Dat lai mat khau moi
    public function resetPasswordByToken($token, $newPassword)
    {
        if (!preg_match('/\A[0-9a-f]{64}\z/', $token)) {
            return false;
        }

        if (!$this->isValidPassword($newPassword)) {
            return false;
        }

        $tokenHash = hash('sha256', $token);
        $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);

        $sql = "UPDATE nguoi_dung
                SET mat_khau_hash = ?,
                    token_dat_lai_mat_khau = NULL,
                    han_token_dat_lai = NULL
                WHERE token_dat_lai_mat_khau = ?
                AND han_token_dat_lai > NOW()
                AND trang_thai = 1
                AND vai_tro = 'customer'";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $passwordHash, $tokenHash);
        $stmt->execute();

        return $stmt->affected_rows === 1;
    }
}
?>
