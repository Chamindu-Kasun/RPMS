<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Session;
use App\Core\Csrf;

class SupervisorController
{
    public $pendingInvitationsCount = 0;

    public function __construct()
    {
        if (!Auth::check() || $_SESSION['role'] !== 'SUPERVISOR') {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        // Automatically calculate pending invitations for the navbar on every page
        $userId = $_SESSION['user_id'];
        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);

        $stmt = $db->prepare("SELECT COUNT(*) FROM supervisor_invitations WHERE supervisor_id = ? AND status = 'PENDING'");
        $stmt->execute([$userId]);
        $this->pendingInvitationsCount = (int)$stmt->fetchColumn();
    }

    public function dashboard()
    {
        $supervisorId = (int) $_SESSION['user_id'];

        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);

        // 1. Pending invitations
        $pendingInvitations = $this->pendingInvitationsCount;

        // 2. Items waiting for review
        // Includes submitted research documents and unreviewed progress reports.
        $stmt = $db->prepare("
        SELECT
            (
                SELECT COUNT(*)
                FROM submissions s
                INNER JOIN projects p
                    ON p.project_id = s.project_id
                WHERE p.supervisor_id = ?
                  AND p.is_deleted = 0
                  AND s.status = 'SUBMITTED'
            )
            +
            (
                SELECT COUNT(*)
                FROM progress_reports pr
                INNER JOIN projects p
                    ON p.project_id = pr.project_id
                WHERE p.supervisor_id = ?
                  AND p.is_deleted = 0
                  AND pr.reviewed_at IS NULL
            ) AS total
    ");

        $stmt->execute([$supervisorId, $supervisorId]);
        $itemsToReview = (int) $stmt->fetchColumn();

        // 3. Overdue supervisor milestones
        $stmt = $db->prepare("
        SELECT COUNT(*)
        FROM project_milestones pm
        INNER JOIN projects p
            ON p.project_id = pm.project_id
        INNER JOIN milestones m
            ON m.milestone_id = pm.milestone_id
        INNER JOIN research_periods rp
            ON rp.period_id = p.period_id
        WHERE p.supervisor_id = ?
          AND p.is_deleted = 0
          AND rp.is_active = 1
          AND m.evaluator = 'SUPERVISOR'
          AND pm.status IN ('PENDING', 'IN_PROGRESS')
          AND m.due_date < CURDATE()
    ");

        $stmt->execute([$supervisorId]);
        $overdueWork = (int) $stmt->fetchColumn();

        // 4. Students currently supervised
        $stmt = $db->prepare("
        SELECT COUNT(*)
        FROM projects p
        INNER JOIN research_periods rp
            ON rp.period_id = p.period_id
        WHERE p.supervisor_id = ?
          AND p.is_deleted = 0
          AND rp.is_active = 1
    ");

        $stmt->execute([$supervisorId]);
        $studentsSupervised = (int) $stmt->fetchColumn();

        // 5. Retrieve supervised students
        $stmt = $db->prepare("
        SELECT
            p.project_id,
            p.title,
            p.status,
            u.user_id AS student_id,
            u.full_name AS student_name,
            u.registration_no
        FROM projects p
        INNER JOIN users u
            ON u.user_id = p.student_id
        INNER JOIN research_periods rp
            ON rp.period_id = p.period_id
        WHERE p.supervisor_id = ?
          AND p.is_deleted = 0
          AND rp.is_active = 1
        ORDER BY u.full_name ASC
    ");

        $stmt->execute([$supervisorId]);
        $myStudents = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        require_once __DIR__ . '/../Views/supervisor/dashboard.php';
    }

    public function index()
    {
        $userId = $_SESSION['user_id'];
        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);

        // Fetch pending and past invitations
        $stmt = $db->prepare("
            SELECT i.*, p.title, p.research_area, u.full_name as student_name 
            FROM supervisor_invitations i
            JOIN projects p ON i.project_id = p.project_id
            JOIN users u ON p.student_id = u.user_id
            WHERE i.supervisor_id = ?
            ORDER BY i.sent_at DESC
        ");
        $stmt->execute([$userId]);
        $invitations = $stmt->fetchAll();

        require_once __DIR__ . '/../Views/supervisor/invitations.php';
    }


    public function handleInvitation()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/supervisor/invitations');
            exit;
        }

        if (!Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
            Session::setFlash('error', 'Invalid session.');
            header('Location: ' . BASE_URL . '/supervisor/invitations');
            exit;
        }

        $invitationId = (int)($_POST['invitation_id'] ?? 0);
        $action = $_POST['action'] ?? '';
        $supervisorId = (int)$_SESSION['user_id'];

        if (!in_array($action, ['accept', 'reject'], true)) {
            Session::setFlash('error', 'Invalid invitation action.');
            header('Location: ' . BASE_URL . '/supervisor/invitations');
            exit;
        }

        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);

        $stmt = $db->prepare("
        SELECT *
        FROM supervisor_invitations
        WHERE invitation_id = ?
          AND supervisor_id = ?
          AND status = 'PENDING'
    ");
        $stmt->execute([$invitationId, $supervisorId]);
        $invite = $stmt->fetch();

        if (!$invite) {
            Session::setFlash('error', 'Invitation not found or already processed.');
            header('Location: ' . BASE_URL . '/supervisor/invitations');
            exit;
        }

        if ($action === 'accept') {
            try {
                $db->beginTransaction();

                $stmt = $db->prepare("
                UPDATE supervisor_invitations
                SET status = 'ACCEPTED', responded_at = NOW()
                WHERE invitation_id = ?
            ");
                $stmt->execute([$invitationId]);

                $stmt = $db->prepare("
                UPDATE projects
                SET supervisor_id = ?, status = 'SUPERVISOR_ASSIGNED'
                WHERE project_id = ?
            ");
                $stmt->execute([$supervisorId, $invite['project_id']]);

                $db->commit();

                Session::setFlash(
                    'success',
                    'Invitation accepted successfully! The student has been assigned to you.'
                );
            } catch (\Throwable $e) {
                if ($db->inTransaction()) {
                    $db->rollBack();
                }

                Session::setFlash('error', 'Failed to accept invitation.');
            }
        } elseif ($action === 'reject') {

            try {
                $db->beginTransaction();

                $stmt = $db->prepare("
                UPDATE supervisor_invitations
                SET status = 'REJECTED', responded_at = NOW()
                WHERE invitation_id = ?
            ");
                $stmt->execute([$invitationId]);

                $stmt = $db->prepare("
                UPDATE projects
                SET status = 'DRAFT'
                WHERE project_id = ?
            ");
                $stmt->execute([$invite['project_id']]);

                $db->commit();

                Session::setFlash('success', 'Invitation rejected successfully.');
            } catch (\Throwable $e) {
                if ($db->inTransaction()) {
                    $db->rollBack();
                }

                Session::setFlash('error', 'Failed to reject invitation.');
            }
        }

        header('Location: ' . BASE_URL . '/supervisor/invitations');
        exit;
    }


    public function profile()
    {
        $userId = $_SESSION['user_id'];
        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);


        // Handle Form Submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!\App\Core\Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
                \App\Core\Session::setFlash('error', 'Invalid session.');
                header('Location: ' . BASE_URL . '/supervisor/profile');
                exit;
            }

            $education = trim($_POST['education'] ?? '');
            $interests = trim($_POST['research_interests'] ?? '');
            $conditions = trim($_POST['supervision_conditions'] ?? '');
            $scholar = trim($_POST['google_scholar'] ?? '');
            $gate = trim($_POST['research_gate'] ?? '');
            $orcid = trim($_POST['orcid'] ?? '');
            $linkedin = trim($_POST['linkedin'] ?? '');
            $maxSlots = (int)($_POST['max_slots'] ?? 5);
            if ($maxSlots < 1) $maxSlots = 1;

            // Check if profile exists
            $stmt = $db->prepare("SELECT COUNT(*) FROM supervisor_profiles WHERE user_id = ?");
            $stmt->execute([$userId]);
            $exists = $stmt->fetchColumn() > 0;

            if ($exists) {
                $stmt = $db->prepare("
    UPDATE supervisor_profiles 
    SET education = ?, research_interests = ?, supervision_conditions = ?, 
        google_scholar = ?, research_gate = ?, orcid = ?, linkedin = ?, max_slots = ?
    WHERE user_id = ?
");
                $stmt->execute([$education, $interests, $conditions, $scholar, $gate, $orcid, $linkedin, $maxSlots, $userId]);
            } else {
                $stmt = $db->prepare("
    INSERT INTO supervisor_profiles 
    (user_id, education, research_interests, supervision_conditions, google_scholar, research_gate, orcid, linkedin, max_slots) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
");
                $stmt->execute([$userId, $education, $interests, $conditions, $scholar, $gate, $orcid, $linkedin, $maxSlots]);
            }

            \App\Core\Session::setFlash('success', 'Profile updated successfully!');
            header('Location: ' . BASE_URL . '/supervisor/profile');
            exit;
        }

        // Fetch existing profile data (if any)
        $stmt = $db->prepare("SELECT * FROM supervisor_profiles WHERE user_id = ?");
        $stmt->execute([$userId]);
        $profile = $stmt->fetch() ?: [];

        require_once __DIR__ . '/../Views/supervisor/profile.php';
    }



    /**
     * Review queue
     */
    public function reviews()
    {
        $supervisorId = (int) $_SESSION['user_id'];

        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);

        $typeFilter = $_GET['type'] ?? '';
        $studentFilter = (int) ($_GET['student'] ?? 0);
        $timingFilter = $_GET['timing'] ?? '';

        $allowedTypes = ['PROPOSAL', 'DOCUMENT', 'FINAL_REPORT', 'PROGRESS_REPORT'];

        if (!in_array($typeFilter, $allowedTypes, true)) {
            $typeFilter = '';
        }

        // Students supervised by this supervisor
        $stmt = $db->prepare("
        SELECT DISTINCT u.user_id, u.full_name, u.registration_no
        FROM projects p
        INNER JOIN users u ON u.user_id = p.student_id
        WHERE p.supervisor_id = ?
          AND p.is_deleted = 0
        ORDER BY u.full_name
    ");
        $stmt->execute([$supervisorId]);
        $students = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $queue = [];

        // Submitted research documents
        if ($typeFilter === '' || $typeFilter !== 'PROGRESS_REPORT') {
            $sql = "
            SELECT
                'SUBMISSION' AS item_kind,
                s.submission_id AS item_id,
                sv.version_id,
                s.type AS item_type,
                s.title AS item_title,
                p.project_id,
                p.title AS project_title,
                u.user_id AS student_id,
                u.full_name AS student_name,
                u.registration_no,
                sv.version_no,
                sv.original_filename,
                sv.submitted_at AS item_date,
                sv.is_late,
                d.due_at
            FROM submissions s
            INNER JOIN projects p ON p.project_id = s.project_id
            INNER JOIN users u ON u.user_id = p.student_id
            INNER JOIN submission_versions sv
                ON sv.submission_id = s.submission_id
               AND sv.version_no = s.current_version
            LEFT JOIN deadlines d ON d.deadline_id = s.deadline_id
            WHERE p.supervisor_id = ?
              AND p.is_deleted = 0
              AND s.status = 'SUBMITTED'
              AND sv.submitted_at IS NOT NULL
        ";

            $params = [$supervisorId];

            if ($studentFilter > 0) {
                $sql .= " AND u.user_id = ?";
                $params[] = $studentFilter;
            }

            if ($typeFilter !== '' && $typeFilter !== 'PROGRESS_REPORT') {
                $sql .= " AND s.type = ?";
                $params[] = $typeFilter;
            }

            $stmt = $db->prepare($sql);
            $stmt->execute($params);

            foreach ($stmt->fetchAll(\PDO::FETCH_ASSOC) as $row) {
                $row['sort_date'] = $row['item_date'];
                $row['review_url'] = BASE_URL . '/supervisor/review-submission?id=' . $row['item_id'];
                $queue[] = $row;
            }
        }

        // Progress reports waiting for review
        if ($typeFilter === '' || $typeFilter === 'PROGRESS_REPORT') {
            $sql = "
            SELECT
                'PROGRESS_REPORT' AS item_kind,
                pr.report_id AS item_id,
                NULL AS version_id,
                'PROGRESS_REPORT' AS item_type,
                CONCAT('Progress Report #', pr.report_id) AS item_title,
                p.project_id,
                p.title AS project_title,
                u.user_id AS student_id,
                u.full_name AS student_name,
                u.registration_no,
                NULL AS version_no,
                NULL AS original_filename,
                pr.submitted_at AS item_date,
                pr.is_late,
                d.due_at
            FROM progress_reports pr
            INNER JOIN projects p ON p.project_id = pr.project_id
            INNER JOIN users u ON u.user_id = p.student_id
            LEFT JOIN deadlines d ON d.deadline_id = pr.deadline_id
            WHERE p.supervisor_id = ?
              AND p.is_deleted = 0
              AND pr.reviewed_at IS NULL
        ";

            $params = [$supervisorId];

            if ($studentFilter > 0) {
                $sql .= " AND u.user_id = ?";
                $params[] = $studentFilter;
            }

            $stmt = $db->prepare($sql);
            $stmt->execute($params);

            foreach ($stmt->fetchAll(\PDO::FETCH_ASSOC) as $row) {
                $row['sort_date'] = $row['item_date'];
                $row['review_url'] = BASE_URL . '/supervisor/review-progress?id=' . $row['item_id'];
                $queue[] = $row;
            }
        }

        // Oldest items first
        usort($queue, function ($a, $b) {
            return strtotime($a['sort_date']) <=> strtotime($b['sort_date']);
        });

        // Optional overdue filter
        if ($timingFilter === 'overdue') {
            $queue = array_values(array_filter($queue, function ($item) {
                return (int) $item['is_late'] === 1;
            }));
        }

        require_once __DIR__ . '/../Views/supervisor/reviews.php';
    }


    /**
     * View and process a research submission review
     */
    public function reviewSubmission()
    {
        $supervisorId = (int) $_SESSION['user_id'];

        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);

        $submissionId = (int) ($_GET['id'] ?? $_POST['submission_id'] ?? 0);

        if ($submissionId <= 0) {
            \App\Core\Session::setFlash('error', 'Invalid submission.');
            header('Location: ' . BASE_URL . '/supervisor/reviews');
            exit;
        }

        // Handle supervisor decision
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!\App\Core\Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
                \App\Core\Session::setFlash('error', 'Invalid session.');
                header('Location: ' . BASE_URL . '/supervisor/review-submission?id=' . $submissionId);
                exit;
            }

            $comment = trim($_POST['comment'] ?? '');
            $decision = $_POST['decision'] ?? '';

            if ($comment === '') {
                \App\Core\Session::setFlash('error', 'Please enter your feedback.');
                header('Location: ' . BASE_URL . '/supervisor/review-submission?id=' . $submissionId);
                exit;
            }

            $decisionMap = [
                'COMMENT' => 'COMMENT',
                'REVISION_REQUESTED' => 'REVISION_REQUESTED',
                'APPROVED' => 'APPROVED'
            ];

            if (!isset($decisionMap[$decision])) {
                \App\Core\Session::setFlash('error', 'Invalid review decision.');
                header('Location: ' . BASE_URL . '/supervisor/review-submission?id=' . $submissionId);
                exit;
            }

            // Verify that this submission belongs to a project supervised by this user
            $stmt = $db->prepare("
            SELECT s.submission_id, s.project_id, s.type, s.status,
                   s.current_version, sv.version_id
            FROM submissions s
            INNER JOIN projects p ON p.project_id = s.project_id
            INNER JOIN submission_versions sv
                ON sv.submission_id = s.submission_id
               AND sv.version_no = s.current_version
            WHERE s.submission_id = ?
              AND p.supervisor_id = ?
              AND p.is_deleted = 0
              AND s.status = 'SUBMITTED'
              AND sv.submitted_at IS NOT NULL
            LIMIT 1
        ");
            $stmt->execute([$submissionId, $supervisorId]);
            $submission = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$submission) {
                \App\Core\Session::setFlash('error', 'Submission not found or already processed.');
                header('Location: ' . BASE_URL . '/supervisor/reviews');
                exit;
            }

            try {
                $db->beginTransaction();

                // Store feedback against the exact version being reviewed
                $stmt = $db->prepare("
                INSERT INTO feedback
                    (reviewer_id, version_id, comment, decision)
                VALUES (?, ?, ?, ?)
            ");
                $stmt->execute([
                    $supervisorId,
                    $submission['version_id'],
                    $comment,
                    $decision
                ]);

                if ($decision === 'REVISION_REQUESTED') {
                    $stmt = $db->prepare("
                    UPDATE submissions
                    SET status = 'REVISION_REQUESTED'
                    WHERE submission_id = ?
                ");
                    $stmt->execute([$submissionId]);
                } elseif ($decision === 'APPROVED') {
                    $stmt = $db->prepare("
                    UPDATE submissions
                    SET status = 'APPROVED'
                    WHERE submission_id = ?
                ");
                    $stmt->execute([$submissionId]);

                    // An approved proposal moves the project into IN_PROGRESS
                    if ($submission['type'] === 'PROPOSAL') {
                        $stmt = $db->prepare("
                        UPDATE projects
                        SET status = 'IN_PROGRESS'
                        WHERE project_id = ?
                          AND supervisor_id = ?
                    ");
                        $stmt->execute([
                            $submission['project_id'],
                            $supervisorId
                        ]);
                    }
                }

                // COMMENT leaves the submission as SUBMITTED
                $db->commit();

                \App\Core\Session::setFlash('success', 'Feedback saved successfully.');

                header('Location: ' . BASE_URL . '/supervisor/reviews');
                exit;
            } catch (\Throwable $e) {
                if ($db->inTransaction()) {
                    $db->rollBack();
                }

                \App\Core\Session::setFlash('error', 'Unable to save the review.');
                header('Location: ' . BASE_URL . '/supervisor/review-submission?id=' . $submissionId);
                exit;
            }
        }

        // Load submission details
        $stmt = $db->prepare("
        SELECT
            s.*,
            p.title AS project_title,
            p.project_id,
            u.full_name AS student_name,
            u.registration_no,
            sv.version_id,
            sv.version_no,
            sv.summary,
            sv.change_notes,
            sv.file_path,
            sv.original_filename,
            sv.file_size,
            sv.is_late,
            sv.created_at AS version_created_at,
            sv.submitted_at,
            d.title AS deadline_title,
            d.due_at
        FROM submissions s
        INNER JOIN projects p ON p.project_id = s.project_id
        INNER JOIN users u ON u.user_id = p.student_id
        INNER JOIN submission_versions sv
            ON sv.submission_id = s.submission_id
           AND sv.version_no = s.current_version
        LEFT JOIN deadlines d ON d.deadline_id = s.deadline_id
        WHERE s.submission_id = ?
          AND p.supervisor_id = ?
          AND p.is_deleted = 0
        LIMIT 1
    ");
        $stmt->execute([$submissionId, $supervisorId]);
        $submission = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$submission) {
            \App\Core\Session::setFlash('error', 'Submission not found.');
            header('Location: ' . BASE_URL . '/supervisor/reviews');
            exit;
        }

        // Version history
        $stmt = $db->prepare("
        SELECT *
        FROM submission_versions
        WHERE submission_id = ?
        ORDER BY version_no DESC
    ");
        $stmt->execute([$submissionId]);
        $versions = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // Feedback history for every version of this submission
        $stmt = $db->prepare("
        SELECT f.*, u.full_name AS reviewer_name, sv.version_no
        FROM feedback f
        INNER JOIN submission_versions sv ON sv.version_id = f.version_id
        INNER JOIN users u ON u.user_id = f.reviewer_id
        WHERE sv.submission_id = ?
        ORDER BY f.created_at DESC
    ");
        $stmt->execute([$submissionId]);
        $feedback = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $csrfToken = \App\Core\Csrf::generateToken();

        require_once __DIR__ . '/../Views/supervisor/review-submission.php';
    }


    /**
     * Secure document download
     */
    public function downloadSubmission()
    {
        $supervisorId = (int) $_SESSION['user_id'];
        $versionId = (int) ($_GET['version_id'] ?? 0);

        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);

        $stmt = $db->prepare("
        SELECT sv.file_path, sv.original_filename
        FROM submission_versions sv
        INNER JOIN submissions s ON s.submission_id = sv.submission_id
        INNER JOIN projects p ON p.project_id = s.project_id
        WHERE sv.version_id = ?
          AND p.supervisor_id = ?
          AND p.is_deleted = 0
        LIMIT 1
    ");
        $stmt->execute([$versionId, $supervisorId]);
        $file = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$file || empty($file['file_path'])) {
            http_response_code(404);
            exit('File not found.');
        }

        $projectRoot = dirname(__DIR__, 2);
        $storageRoot = realpath($projectRoot . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'submissions');
        $filePath = realpath($projectRoot . DIRECTORY_SEPARATOR . $file['file_path']);

        if (
            !$storageRoot ||
            !$filePath ||
            strpos($filePath, $storageRoot . DIRECTORY_SEPARATOR) !== 0 ||
            !is_file($filePath)
        ) {
            http_response_code(404);
            exit('File not found.');
        }

        $downloadName = basename($file['original_filename'] ?: 'submission');

        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . str_replace('"', '', $downloadName) . '"');
        header('Content-Length: ' . filesize($filePath));
        header('X-Content-Type-Options: nosniff');

        readfile($filePath);
        exit;
    }


    /**
     * View and process a progress report review
     */
    public function reviewProgress()
    {
        $supervisorId = (int) $_SESSION['user_id'];

        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);

        $reportId = (int) ($_GET['id'] ?? $_POST['report_id'] ?? 0);

        if ($reportId <= 0) {
            \App\Core\Session::setFlash('error', 'Invalid progress report.');
            header('Location: ' . BASE_URL . '/supervisor/reviews');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!\App\Core\Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
                \App\Core\Session::setFlash('error', 'Invalid session.');
                header('Location: ' . BASE_URL . '/supervisor/review-progress?id=' . $reportId);
                exit;
            }

            // Verify report ownership before processing any action
            $stmt = $db->prepare("
            SELECT pr.report_id, pr.project_id
            FROM progress_reports pr
            INNER JOIN projects p ON p.project_id = pr.project_id
            WHERE pr.report_id = ?
              AND p.supervisor_id = ?
              AND p.is_deleted = 0
            LIMIT 1
        ");
            $stmt->execute([$reportId, $supervisorId]);
            $reportAccess = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$reportAccess) {
                \App\Core\Session::setFlash('error', 'Progress report not found.');
                header('Location: ' . BASE_URL . '/supervisor/reviews');
                exit;
            }

            $action = $_POST['action'] ?? '';

            try {
                if ($action === 'save_feedback' || $action === 'mark_reviewed') {

                    $comment = trim($_POST['comment'] ?? '');

                    if ($action === 'save_feedback' && $comment === '') {
                        \App\Core\Session::setFlash('error', 'Please enter your feedback.');
                        header('Location: ' . BASE_URL . '/supervisor/review-progress?id=' . $reportId);
                        exit;
                    }

                    $db->beginTransaction();

                    if ($comment !== '') {
                        $stmt = $db->prepare("
                        INSERT INTO feedback
                            (reviewer_id, report_id, comment, decision)
                        VALUES (?, ?, ?, 'COMMENT')
                    ");
                        $stmt->execute([
                            $supervisorId,
                            $reportId,
                            $comment
                        ]);
                    }

                    if ($action === 'mark_reviewed') {
                        $stmt = $db->prepare("
                        UPDATE progress_reports
                        SET reviewed_at = NOW()
                        WHERE report_id = ?
                    ");
                        $stmt->execute([$reportId]);
                    }

                    $db->commit();

                    \App\Core\Session::setFlash(
                        'success',
                        $action === 'mark_reviewed'
                            ? 'Progress report marked as reviewed.'
                            : 'Feedback saved successfully.'
                    );
                } elseif ($action === 'update_milestone') {

                    $milestoneId = (int) ($_POST['milestone_id'] ?? 0);
                    $milestoneStatus = $_POST['milestone_status'] ?? '';

                    if (!in_array($milestoneStatus, ['PENDING', 'IN_PROGRESS', 'COMPLETED'], true)) {
                        throw new \RuntimeException('Invalid milestone status.');
                    }

                    // Ensure the milestone is linked to this student's project
                    $stmt = $db->prepare("
                    SELECT pm.project_id
                    FROM project_milestones pm
                    INNER JOIN projects p ON p.project_id = pm.project_id
                    WHERE pm.project_id = ?
                      AND pm.milestone_id = ?
                      AND p.supervisor_id = ?
                      AND p.is_deleted = 0
                    LIMIT 1
                ");
                    $stmt->execute([
                        $reportAccess['project_id'],
                        $milestoneId,
                        $supervisorId
                    ]);

                    if (!$stmt->fetch()) {
                        throw new \RuntimeException('Milestone not found for this project.');
                    }

                    $completedAt = $milestoneStatus === 'COMPLETED' ? date('Y-m-d H:i:s') : null;

                    $stmt = $db->prepare("
                    UPDATE project_milestones
                    SET status = ?,
                        completed_at = ?,
                        updated_by = ?
                    WHERE project_id = ?
                      AND milestone_id = ?
                ");
                    $stmt->execute([
                        $milestoneStatus,
                        $completedAt,
                        $supervisorId,
                        $reportAccess['project_id'],
                        $milestoneId
                    ]);

                    \App\Core\Session::setFlash('success', 'Milestone status updated.');
                } else {
                    throw new \RuntimeException('Invalid action.');
                }
            } catch (\Throwable $e) {
                if ($db->inTransaction()) {
                    $db->rollBack();
                }

                \App\Core\Session::setFlash('error', $e instanceof \RuntimeException
                    ? $e->getMessage()
                    : 'Unable to process the progress report.');
            }

            header('Location: ' . BASE_URL . '/supervisor/review-progress?id=' . $reportId);
            exit;
        }

        // Progress report details
        $stmt = $db->prepare("
        SELECT
            pr.*,
            p.title AS project_title,
            p.project_id,
            u.full_name AS student_name,
            u.registration_no,
            m.title AS milestone_title,
            m.due_date AS milestone_due_date,
            d.title AS deadline_title,
            d.due_at
        FROM progress_reports pr
        INNER JOIN projects p ON p.project_id = pr.project_id
        INNER JOIN users u ON u.user_id = p.student_id
        LEFT JOIN milestones m ON m.milestone_id = pr.milestone_id
        LEFT JOIN deadlines d ON d.deadline_id = pr.deadline_id
        WHERE pr.report_id = ?
          AND p.supervisor_id = ?
          AND p.is_deleted = 0
        LIMIT 1
    ");
        $stmt->execute([$reportId, $supervisorId]);
        $report = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$report) {
            \App\Core\Session::setFlash('error', 'Progress report not found.');
            header('Location: ' . BASE_URL . '/supervisor/reviews');
            exit;
        }

        // Feedback history for this report
        $stmt = $db->prepare("
        SELECT f.*, u.full_name AS reviewer_name
        FROM feedback f
        INNER JOIN users u ON u.user_id = f.reviewer_id
        WHERE f.report_id = ?
        ORDER BY f.created_at DESC
    ");
        $stmt->execute([$reportId]);
        $feedback = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // Previous reports by the same student/project
        $stmt = $db->prepare("
    SELECT report_id, submitted_at, reviewed_at, is_late
    FROM progress_reports
    WHERE project_id = ?
      AND report_id <> ?
    ORDER BY submitted_at DESC
");

        $stmt->execute([
            $report['project_id'],
            $reportId
        ]);

        $stmt->execute([$report['project_id']]);
        $previousReports = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // All milestones assigned to this project
        $stmt = $db->prepare("
    SELECT
        pm.milestone_id,
        pm.status,
        pm.completed_at,
        m.title,
        m.description,
        m.due_date,
        m.evaluator
    FROM project_milestones pm
    INNER JOIN milestones m
        ON m.milestone_id = pm.milestone_id
    WHERE pm.project_id = ?
    ORDER BY m.due_date ASC
");

        $stmt->execute([$report['project_id']]);
        $milestones = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        $stmt->execute([$report['project_id']]);
        $milestones = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $csrfToken = \App\Core\Csrf::generateToken();

        require_once __DIR__ . '/../Views/supervisor/review-progress.php';
    }
}
