<?php
class Notification {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function listForUser($userId, $limit = 10) {
        $sql = 'SELECT * FROM notifications WHERE user_id = ? ORDER BY id DESC LIMIT ?';
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('ii', $userId, $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function countUnread($userId) {
        $sql = 'SELECT COUNT(*) AS total FROM notifications WHERE user_id = ? AND is_read = 0';
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return (int)($row['total'] ?? 0);
    }

    public function markRead($id, $userId) {
        $sql = 'UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?';
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('ii', $id, $userId);
        return $stmt->execute();
    }
}
?>
