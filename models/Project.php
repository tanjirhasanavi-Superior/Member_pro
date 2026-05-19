<?php
class Project {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getProjectsByMember($userId) {
        $sql = "SELECT p.*,
                       pm.role,
                       (SELECT COUNT(*) FROM tasks t WHERE t.project_id = p.id AND t.assigned_to = pm.user_id) AS total_tasks,
                       (SELECT COUNT(*) FROM tasks t WHERE t.project_id = p.id AND t.assigned_to = pm.user_id AND t.status = 'done') AS done_tasks
                FROM projects p
                INNER JOIN project_members pm ON pm.project_id = p.id
                WHERE pm.user_id = ?
                ORDER BY p.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getProjectByIdForMember($projectId, $userId) {
        $sql = "SELECT p.*, pm.role
                FROM projects p
                INNER JOIN project_members pm ON pm.project_id = p.id
                WHERE p.id = ? AND pm.user_id = ?
                LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('ii', $projectId, $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function countByMember($userId) {
        $sql = 'SELECT COUNT(*) AS total FROM project_members WHERE user_id = ?';
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return (int)($row['total'] ?? 0);
    }
}
?>
