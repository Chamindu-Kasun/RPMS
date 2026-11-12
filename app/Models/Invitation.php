<?php
namespace App\Models;

use PDO;
use App\Core\Database;

class Invitation
{
    private PDO $db;

    public function __construct()
    {
        $config = require __DIR__ . '/../../config/config.php';
        $this->db = Database::connection($config['db']);
    }

    /**
     * Check if a project already has a PENDING invitation.
     */
    public function hasPendingInvitation(int $projectId): bool
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) FROM supervisor_invitations 
            WHERE project_id = ? AND status = 'PENDING'
        ");
        $stmt->execute([$projectId]);
        return $stmt->fetchColumn() > 0;
    }

    /**
     * Create a new invitation.
     */
    public function create(int $projectId, int $supervisorId): bool
    {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO supervisor_invitations (project_id, supervisor_id, status) 
                VALUES (?, ?, 'PENDING')
            ");
            return $stmt->execute([$projectId, $supervisorId]);
        } catch (\PDOException $e) {
            // This catches the database-level rule violation 
            // (uq_one_pending_invitation) if someone tries to bypass the app logic.
            return false;
        }
    }
}