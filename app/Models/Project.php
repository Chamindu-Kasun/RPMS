<?php
namespace App\Models;

use PDO;
use App\Core\Database;

class Project 
{
    private PDO $db;

    public function __construct() 
    {
        $config = require __DIR__ . '/../../config/config.php';
        $this->db = Database::connection($config['db']);
    }

    /**
     * Get the active project for a specific student.
     */
    public function getActiveByStudent(int $studentId): ?array
    {
        $stmt = $this->db->prepare("
            SELECT p.*, u.full_name as supervisor_name 
            FROM projects p
            LEFT JOIN users u ON p.supervisor_id = u.user_id
            WHERE p.student_id = ? AND p.is_deleted = 0
            LIMIT 1
        ");
        $stmt->execute([$studentId]);
        $result = $stmt->fetch();
        
        return $result ?: null;
    }

    /**
     * Update the status of a project and record it in the history.
     */
    public function updateStatus(int $projectId, string $status, int $updatedBy): bool
    {
        // 1. Update the project status
        $stmt = $this->db->prepare("
            UPDATE projects 
            SET status = ? 
            WHERE project_id = ?
        ");
        $result = $stmt->execute([$status, $projectId]);

        // 2. Record the change in the audit history table
        $stmt = $this->db->prepare("
            INSERT INTO project_status_history (project_id, to_status, changed_by) 
            VALUES (?, ?, ?)
        ");
        $stmt->execute([$projectId, $status, $updatedBy]);

        return $result;
    }
}