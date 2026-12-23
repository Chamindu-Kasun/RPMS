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
    public function create(
        int $projectId,
        int $supervisorId,
        ?string $message = null
    ): bool {
        try {
            $stmt = $this->db->prepare("
            INSERT INTO supervisor_invitations
                (project_id, supervisor_id, message, status)
            VALUES
                (?, ?, ?, 'PENDING')
        ");

            return $stmt->execute([
                $projectId,
                $supervisorId,
                $message
            ]);

        } catch (\PDOException $e) {

            // Handles database-level duplicate pending invitation violations.
            error_log('Invitation creation failed: ' . $e->getMessage());

            return false;
        }
    }

}