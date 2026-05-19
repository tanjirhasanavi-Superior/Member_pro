<?php
class Task {
    private $conn;
    private $allowedStatus = ['todo', 'in_progress', 'review', 'done', 'blocked'];

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getTasksByMember($userId) {
        $sql = "SELECT t.*, p.name AS project_name
                FROM tasks t
                INNER JOIN projects p ON p.id = t.project_id
                WHERE t.assigned_to = ?
                ORDER BY FIELD(t.status, 'todo','in_progress','review','blocked','done'), t.due_date ASC, t.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getTasksByProject($projectId, $userId) {
        $sql = "SELECT t.*, u.name AS assigned_name
                FROM tasks t
                INNER JOIN project_members pm ON pm.project_id = t.project_id AND pm.user_id = ?
                LEFT JOIN users u ON u.id = t.assigned_to
                WHERE t.project_id = ?
                ORDER BY FIELD(t.status, 'todo','in_progress','review','blocked','done'), t.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('ii', $userId, $projectId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function updateStatus($taskId, $status, $userId) {
        if (!in_array($status, $this->allowedStatus, true)) {
            return false;
        }

        $sql = 'UPDATE tasks SET status = ?, updated_at = NOW() WHERE id = ? AND assigned_to = ?';
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('sii', $status, $taskId, $userId);
        return $stmt->execute() && $stmt->affected_rows >= 0;
    }

    public function countStatsByMember($userId) {
        $stats = [
            'total' => 0,
            'todo' => 0,
            'in_progress' => 0,
            'review' => 0,
            'done' => 0,
            'blocked' => 0
        ];

        $sql = 'SELECT status, COUNT(*) AS total FROM tasks WHERE assigned_to = ? GROUP BY status';
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $status = $row['status'];
            if (isset($stats[$status])) {
                $stats[$status] = (int)$row['total'];
                $stats['total'] += (int)$row['total'];
            }
        }

        return $stats;
    }

    public function allowedStatuses() {
        return $this->allowedStatus;
    }
}
?>
