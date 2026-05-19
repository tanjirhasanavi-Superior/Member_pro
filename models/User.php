<?php
class User {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function findByEmail($email) {
        $sql = 'SELECT * FROM users WHERE email = ? LIMIT 1';
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function getById($id) {
        $sql = 'SELECT id, name, email, phone, profile_pic, created_at FROM users WHERE id = ? LIMIT 1';
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function create($name, $email, $phone, $password) {
        if ($this->findByEmail($email)) {
            return false;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = 'INSERT INTO users (name, email, phone, password_hash) VALUES (?, ?, ?, ?)';
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('ssss', $name, $email, $phone, $hash);
        return $stmt->execute();
    }

    public function updateProfile($id, $name, $phone, $profilePic) {
        $sql = 'UPDATE users SET name = ?, phone = ?, profile_pic = ? WHERE id = ?';
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('sssi', $name, $phone, $profilePic, $id);
        return $stmt->execute();
    }

    public function changePassword($id, $newPassword) {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $sql = 'UPDATE users SET password_hash = ? WHERE id = ?';
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('si', $hash, $id);
        return $stmt->execute();
    }

    public function getAllExcept($id) {
        $sql = 'SELECT id, name, email FROM users WHERE id <> ? ORDER BY name ASC';
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
?>
