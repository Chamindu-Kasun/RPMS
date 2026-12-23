<?php

namespace App\Models;

use PDO;
use App\Core\Database;

class Submission
{
    private PDO $db;

    public function __construct()
    {
        $config = require __DIR__ . '/../../config/config.php';
        $this->db = Database::connection($config['db']);
    }

    /**
     * Get submission data for any configured submission.
     *
     * $deadlineTitle must match the title of a period-specific record in the milestones table.
     */
    public function getSubmissionData(
        int $projectId,
        int $studentId,
        int $periodId,
        string $deadlineTitle,
        string $type = 'DOCUMENT'
    ): array {

        // Get deadline and student extension.
        $stmt = $this->db->prepare("
            SELECT
                m.milestone_id AS deadline_id,
                m.title,
                m.description,
                m.due_date AS due_at,
                m.deadline_type,
                m.status,
                COALESCE(e.extended_due_at, m.due_date) AS effective_due_at
            FROM milestones m
            LEFT JOIN extensions e
                ON e.deadline_id = m.milestone_id
                AND e.student_id = :student_id
            WHERE m.period_id = :period_id
              AND m.title = :deadline_title
            LIMIT 1
        ");

        $stmt->execute([
            'student_id' => $studentId,
            'period_id' => $periodId,
            'deadline_title' => $deadlineTitle
        ]);

        $deadline = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;

        if (!$deadline) {
            return [
                'deadline' => null,
                'submission' => null,
                'draftVersion' => null,
                'latestVersion' => null,
                'latestSubmittedVersion' => null,
                'versions' => [],
                'feedback' => [],
                'academicYear' => $this->getAcademicYear($periodId)
            ];
        }

        // Get the student's submission.
        $stmt = $this->db->prepare("
            SELECT *
            FROM submissions
            WHERE project_id = :project_id
              AND deadline_id = :deadline_id
              AND type = :type
            ORDER BY submission_id DESC
            LIMIT 1
        ");

        $stmt->execute([
            'project_id' => $projectId,
            'deadline_id' => $deadline['deadline_id'],
            'type' => $type
        ]);

        $submission = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;

        $draftVersion = null;
        $latestVersion = null;
        $latestSubmittedVersion = null;
        $versions = [];
        $feedback = [];

        if ($submission) {

            // Get all versions.
            $stmt = $this->db->prepare("
                SELECT *
                FROM submission_versions
                WHERE submission_id = ?
                ORDER BY version_no DESC
            ");

            $stmt->execute([$submission['submission_id']]);
            $versions = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $latestVersion = $versions[0] ?? null;

            // Get latest unsubmitted draft.
            $stmt = $this->db->prepare("
                SELECT *
                FROM submission_versions
                WHERE submission_id = ?
                  AND submitted_at IS NULL
                ORDER BY version_no DESC
                LIMIT 1
            ");

            $stmt->execute([$submission['submission_id']]);
            $draftVersion = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;

            // Get latest submitted version.
            $stmt = $this->db->prepare("
                SELECT *
                FROM submission_versions
                WHERE submission_id = ?
                  AND submitted_at IS NOT NULL
                ORDER BY version_no DESC
                LIMIT 1
            ");

            $stmt->execute([$submission['submission_id']]);
            $latestSubmittedVersion = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;

            // Get supervisor feedback.
            $stmt = $this->db->prepare("
                SELECT
                    f.feedback_id,
                    f.version_id,
                    f.comment,
                    f.decision,
                    f.created_at,
                    u.full_name AS reviewer_name,
                    sv.version_no
                FROM feedback f
                INNER JOIN submission_versions sv
                    ON sv.version_id = f.version_id
                INNER JOIN users u
                    ON u.user_id = f.reviewer_id
                WHERE sv.submission_id = ?
                ORDER BY f.created_at DESC
            ");

            $stmt->execute([$submission['submission_id']]);
            $feedback = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        return [
            'deadline' => $deadline,
            'submission' => $submission,
            'draftVersion' => $draftVersion,
            'latestVersion' => $latestVersion,
            'latestSubmittedVersion' => $latestSubmittedVersion,
            'versions' => $versions,
            'feedback' => $feedback,
            'academicYear' => $this->getAcademicYear($periodId)
        ];
    }

    /**
     * Get academic year.
     */
    private function getAcademicYear(int $periodId): ?string
    {
        $stmt = $this->db->prepare("
            SELECT name
            FROM research_periods
            WHERE period_id = ?
            LIMIT 1
        ");

        $stmt->execute([$periodId]);

        return $stmt->fetchColumn() ?: null;
    }

    /**
     * Create a submission record if one does not exist.
     *
     * Must be called inside a transaction.
     */
    private function getOrCreateSubmission(
        int $projectId,
        int $deadlineId,
        string $title,
        string $type = 'DOCUMENT'
    ): int {

        $stmt = $this->db->prepare("
            SELECT submission_id
            FROM submissions
            WHERE project_id = ?
              AND deadline_id = ?
              AND type = ?
            ORDER BY submission_id DESC
            LIMIT 1
            FOR UPDATE
        ");

        $stmt->execute([
            $projectId,
            $deadlineId,
            $type
        ]);

        $submissionId = $stmt->fetchColumn();

        if ($submissionId) {

            $stmt = $this->db->prepare("
                UPDATE submissions
                SET title = ?
                WHERE submission_id = ?
            ");

            $stmt->execute([
                $title,
                $submissionId
            ]);

            return (int) $submissionId;
        }

        $stmt = $this->db->prepare("
            INSERT INTO submissions (
                project_id,
                type,
                deadline_id,
                title,
                status,
                current_version
            )
            VALUES (?, ?, ?, ?, 'DRAFT', 0)
        ");

        $stmt->execute([
            $projectId,
            $type,
            $deadlineId,
            $title
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Check whether a submission can be edited.
     */
    private function canEditSubmission(string $status): bool
    {
        return in_array(
            $status,
            ['DRAFT', 'REVISION_REQUESTED'],
            true
        );
    }

    /**
     * Save or update a submission draft.
     */
    public function saveDraft(
        int $projectId,
        int $deadlineId,
        string $title,
        string $summary,
        ?string $changeNotes,
        ?array $file = null,
        string $type = 'DOCUMENT'
    ): bool {

        try {

            $this->db->beginTransaction();

            $submissionId = $this->getOrCreateSubmission(
                $projectId,
                $deadlineId,
                $title,
                $type
            );

            // Check current submission status.
            $stmt = $this->db->prepare("
                SELECT status
                FROM submissions
                WHERE submission_id = ?
                FOR UPDATE
            ");

            $stmt->execute([$submissionId]);
            $status = $stmt->fetchColumn();

            if (!$status || !$this->canEditSubmission($status)) {
                $this->db->rollBack();
                return false;
            }

            // Find existing unsubmitted draft.
            $stmt = $this->db->prepare("
                SELECT *
                FROM submission_versions
                WHERE submission_id = ?
                  AND submitted_at IS NULL
                ORDER BY version_no DESC
                LIMIT 1
                FOR UPDATE
            ");

            $stmt->execute([$submissionId]);
            $draft = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($draft) {

                // Retain existing file if no replacement is uploaded.
                $filePath = $file['file_path'] ?? $draft['file_path'];

                $originalFilename = $file['original_filename']
                    ?? $draft['original_filename'];

                $fileSize = $file['file_size']
                    ?? $draft['file_size'];

                $stmt = $this->db->prepare("
                    UPDATE submission_versions
                    SET
                        summary = ?,
                        change_notes = ?,
                        file_path = ?,
                        original_filename = ?,
                        file_size = ?
                    WHERE version_id = ?
                ");

                $stmt->execute([
                    $summary,
                    $changeNotes,
                    $filePath,
                    $originalFilename,
                    $fileSize,
                    $draft['version_id']
                ]);

            } else {

                // Create a new version.
                $versionNo = $this->getNextVersionNumber($submissionId);

                $stmt = $this->db->prepare("
                    INSERT INTO submission_versions (
                        submission_id,
                        version_no,
                        summary,
                        change_notes,
                        file_path,
                        original_filename,
                        file_size,
                        is_late,
                        submitted_at
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?, 0, NULL)
                ");

                $stmt->execute([
                    $submissionId,
                    $versionNo,
                    $summary,
                    $changeNotes,
                    $file['file_path'] ?? null,
                    $file['original_filename'] ?? null,
                    $file['file_size'] ?? null
                ]);
            }

            // Update submission title.
            $stmt = $this->db->prepare("
                UPDATE submissions
                SET title = ?
                WHERE submission_id = ?
            ");

            $stmt->execute([
                $title,
                $submissionId
            ]);

            $this->db->commit();

            return true;

        } catch (\Throwable $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            error_log(
                'Submission draft error: ' . $e->getMessage()
            );

            return false;
        }
    }

    /**
     * Submit a draft for review.
     */
    public function submitDocument(
        int $projectId,
        int $deadlineId,
        string $title,
        string $summary,
        ?string $changeNotes,
        ?array $file,
        string $effectiveDueAt,
        string $type = 'DOCUMENT'
    ): bool {

        try {

            $this->db->beginTransaction();

            $submissionId = $this->getOrCreateSubmission(
                $projectId,
                $deadlineId,
                $title,
                $type
            );

            // Validate current submission status.
            $stmt = $this->db->prepare("
                SELECT status
                FROM submissions
                WHERE submission_id = ?
                FOR UPDATE
            ");

            $stmt->execute([$submissionId]);
            $status = $stmt->fetchColumn();

            if (!$status || !$this->canEditSubmission($status)) {
                $this->db->rollBack();
                return false;
            }

            // Get the latest unsubmitted draft.
            $stmt = $this->db->prepare("
                SELECT *
                FROM submission_versions
                WHERE submission_id = ?
                  AND submitted_at IS NULL
                ORDER BY version_no DESC
                LIMIT 1
                FOR UPDATE
            ");

            $stmt->execute([$submissionId]);
            $draft = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($draft) {

                // Use the existing file if no new file is uploaded.
                $filePath = $file['file_path'] ?? $draft['file_path'];

                $originalFilename = $file['original_filename']
                    ?? $draft['original_filename'];

                $fileSize = $file['file_size']
                    ?? $draft['file_size'];

                $stmt = $this->db->prepare("
                    UPDATE submission_versions
                    SET
                        summary = ?,
                        change_notes = ?,
                        file_path = ?,
                        original_filename = ?,
                        file_size = ?
                    WHERE version_id = ?
                ");

                $stmt->execute([
                    $summary,
                    $changeNotes,
                    $filePath,
                    $originalFilename,
                    $fileSize,
                    $draft['version_id']
                ]);

                $versionId = (int) $draft['version_id'];
                $versionNo = (int) $draft['version_no'];

            } else {

                // Create a new version.
                $versionNo = $this->getNextVersionNumber($submissionId);

                $stmt = $this->db->prepare("
                    INSERT INTO submission_versions (
                        submission_id,
                        version_no,
                        summary,
                        change_notes,
                        file_path,
                        original_filename,
                        file_size,
                        is_late,
                        submitted_at
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?, 0, NULL)
                ");

                $stmt->execute([
                    $submissionId,
                    $versionNo,
                    $summary,
                    $changeNotes,
                    $file['file_path'] ?? null,
                    $file['original_filename'] ?? null,
                    $file['file_size'] ?? null
                ]);

                $versionId = (int) $this->db->lastInsertId();
            }

            // A document is mandatory for official submission.
            $stmt = $this->db->prepare("
                SELECT file_path
                FROM submission_versions
                WHERE version_id = ?
            ");

            $stmt->execute([$versionId]);
            $savedFilePath = $stmt->fetchColumn();

            if (empty($savedFilePath)) {
                $this->db->rollBack();
                return false;
            }

            // Calculate late submission status.
            $now = new \DateTimeImmutable();
            $dueAt = new \DateTimeImmutable($effectiveDueAt);

            $isLate = $now > $dueAt;

            // Mark version as officially submitted.
            $stmt = $this->db->prepare("
                UPDATE submission_versions
                SET
                    is_late = ?,
                    submitted_at = NOW()
                WHERE version_id = ?
            ");

            $stmt->execute([
                $isLate ? 1 : 0,
                $versionId
            ]);

            // Update main submission.
            $stmt = $this->db->prepare("
                UPDATE submissions
                SET
                    title = ?,
                    status = 'SUBMITTED',
                    current_version = ?
                WHERE submission_id = ?
            ");

            $stmt->execute([
                $title,
                $versionNo,
                $submissionId
            ]);

            $this->db->commit();

            return true;

        } catch (\Throwable $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            error_log(
                'Document submission error: ' . $e->getMessage()
            );

            return false;
        }
    }

    /**
     * Get the next version number.
     */
    private function getNextVersionNumber(int $submissionId): int
    {
        $stmt = $this->db->prepare("
            SELECT COALESCE(MAX(version_no), 0) + 1
            FROM submission_versions
            WHERE submission_id = ?
        ");

        $stmt->execute([$submissionId]);

        return (int) $stmt->fetchColumn();
    }
}
