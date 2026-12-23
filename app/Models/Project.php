<?php

namespace App\Models;

use PDO;
use Throwable;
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
            SELECT p.*, u.full_name AS supervisor_name
            FROM projects p
            LEFT JOIN users u ON p.supervisor_id = u.user_id
            WHERE p.student_id = ?
              AND p.is_deleted = 0
            LIMIT 1
        ");

        $stmt->execute([$studentId]);
        $result = $stmt->fetch();

        return $result ?: null;
    }

    /**
     * Update the status of a project and record it in the history.
     */
    public function updateStatus(
        int $projectId,
        string $status,
        int $updatedBy
    ): bool {
        $stmt = $this->db->prepare("
            UPDATE projects
            SET status = ?
            WHERE project_id = ?
        ");

        $result = $stmt->execute([$status, $projectId]);

        $stmt = $this->db->prepare("
            INSERT INTO project_status_history
                (project_id, to_status, changed_by)
            VALUES (?, ?, ?)
        ");

        $stmt->execute([
            $projectId,
            $status,
            $updatedBy
        ]);

        return $result;
    }

    /**
     * Update the core details of a project.
     */
    public function update(
        int $projectId,
        string $title,
        string $researchArea,
        string $description
    ): bool {
        $stmt = $this->db->prepare("
            UPDATE projects
            SET
                title = ?,
                research_area = ?,
                description = ?
            WHERE project_id = ?
              AND is_deleted = 0
        ");

        return $stmt->execute([
            $title,
            $researchArea,
            $description,
            $projectId
        ]);
    }

    /**
     * Create a new project and assign all PUBLISHED milestones
     */
    public function create(int $studentId, int $periodId): int
    {
        try {
            // Start transaction.
            $this->db->beginTransaction();

            // 1. Create the project.
            $stmt = $this->db->prepare("
                INSERT INTO projects (
                    period_id,
                    student_id,
                    title,
                    research_area,
                    description,
                    status
                )
                VALUES (
                    ?,
                    ?,
                    'Untitled Project',
                    'Not specified',
                    'Please add a brief description.',
                    'DRAFT'
                )
            ");

            $stmt->execute([
                $periodId,
                $studentId
            ]);

            // Get the newly created project ID.
            $projectId = (int) $this->db->lastInsertId();

            if ($projectId <= 0) {
                throw new \RuntimeException(
                    'Project creation failed.'
                );
            }

            // 2. Assign PUBLISHED milestones to the new project.
            $stmt = $this->db->prepare("
                INSERT INTO project_milestones (
                    project_id,
                    milestone_id,
                    status
                )
                SELECT
                    ?,
                    m.milestone_id,
                    'PENDING'
                FROM milestones m
                WHERE m.period_id = ?
                  AND m.status = 'PUBLISHED'
            ");

            $stmt->execute([
                $projectId,
                $periodId
            ]);

            // 3. Commit project creation and milestone assignments.
            $this->db->commit();

            return $projectId;

        } catch (Throwable $e) {

            // Roll back both operations if either one fails.
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }
}
