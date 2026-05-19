<?php
class Comment {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function add($taskId, $userId, $commentText) {
        $sql = 'INSERT INTO comments (task_id, user_id, comment) VALUES (?, ?, ?)';
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('iis', $taskId, $userId, $commentText);
        return $stmt->execute();
    }

    public function getByTask($taskId) {
        $sql = "SELECT c.*, u.name AS user_name
                FROM comments c
                INNER JOIN users u ON u.id = c.user_id
                WHERE c.task_id = ?
                ORDER BY c.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $taskId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
?>
