<?php
class Message {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function send($senderId, $receiverId, $message) {
        $sql = 'INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)';
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('iis', $senderId, $receiverId, $message);
        return $stmt->execute();
    }

    public function inbox($userId) {
        $sql = "SELECT m.*, u.name AS sender_name
                FROM messages m
                INNER JOIN users u ON u.id = m.sender_id
                WHERE m.receiver_id = ?
                ORDER BY m.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function sent($userId) {
        $sql = "SELECT m.*, u.name AS receiver_name
                FROM messages m
                INNER JOIN users u ON u.id = m.receiver_id
                WHERE m.sender_id = ?
                ORDER BY m.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
?>
