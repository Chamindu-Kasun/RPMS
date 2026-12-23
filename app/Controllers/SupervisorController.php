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
        $this->pendingInvitationsCount = (int) $stmt->fetchColumn();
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


    /**
     * Display students currently assigned to this supervisor.
     */
    public function students(): void
    {
        $supervisorId = (int) $_SESSION['user_id'];

        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);

        // The page focuses on the currently active research period.
        $stmt = $db->query("
            SELECT period_id, name, start_date, end_date
            FROM research_periods
            WHERE is_active = 1
            ORDER BY start_date DESC
            LIMIT 1
        ");
        $activePeriod = $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;

        $students = [];
        $studentStats = [
            'total' => 0,
            'in_progress' => 0,
            'completed' => 0,
            'attention' => 0,
        ];

        if ($activePeriod) {
            $stmt = $db->prepare("
                SELECT
                    p.project_id,
                    p.title AS project_title,
                    p.research_area,
                    p.status AS project_status,
                    p.created_at AS project_created_at,
                    u.user_id AS student_id,
                    u.full_name AS student_name,
                    u.registration_no,
                    rp.name AS research_period,
                    (
                        SELECT COUNT(*)
                        FROM project_milestones pm
                        INNER JOIN milestones m
                            ON m.milestone_id = pm.milestone_id
                        WHERE pm.project_id = p.project_id
                          AND pm.status IN ('PENDING', 'IN_PROGRESS')
                          AND m.evaluator = 'SUPERVISOR'
                          AND m.due_date IS NOT NULL
                          AND m.due_date < NOW()
                    ) AS overdue_milestones
                FROM projects p
                INNER JOIN users u
                    ON u.user_id = p.student_id
                INNER JOIN research_periods rp
                    ON rp.period_id = p.period_id
                WHERE p.supervisor_id = :supervisor_id
                  AND p.period_id = :period_id
                  AND p.is_deleted = 0
                ORDER BY
                    CASE p.status
                        WHEN 'REVISION_REQUIRED' THEN 1
                        WHEN 'IN_PROGRESS' THEN 2
                        WHEN 'PROPOSAL_SUBMITTED' THEN 3
                        WHEN 'SUPERVISOR_ASSIGNED' THEN 4
                        WHEN 'AWAITING_SUPERVISOR' THEN 5
                        WHEN 'FINAL_SUBMITTED' THEN 6
                        WHEN 'COMPLETED' THEN 7
                        ELSE 8
                    END,
                    u.full_name ASC
            ");

            $stmt->execute([
                'supervisor_id' => $supervisorId,
                'period_id' => (int) $activePeriod['period_id'],
            ]);

            $students = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            // Load the milestone list for every assigned project.
            $milestonesByProject = [];
            if (!empty($students)) {
                $projectIds = array_map(
                    static fn(array $student): int => (int) $student['project_id'],
                    $students
                );

                $placeholders = implode(',', array_fill(0, count($projectIds), '?'));
                $milestoneStmt = $db->prepare("
                    SELECT
                        pm.project_id,
                        m.milestone_id,
                        m.title,
                        m.description,
                        m.start_date,
                        m.due_date,
                        m.deadline_type,
                        m.is_mandatory,
                        pm.status AS milestone_status,
                        pm.completed_at
                    FROM project_milestones pm
                    INNER JOIN milestones m
                        ON m.milestone_id = pm.milestone_id
                    WHERE pm.project_id IN ($placeholders)
                      AND m.status = 'PUBLISHED'
                    ORDER BY
                        pm.project_id ASC,
                        m.due_date IS NULL ASC,
                        m.due_date ASC,
                        m.milestone_id ASC
                ");
                $milestoneStmt->execute($projectIds);

                foreach ($milestoneStmt->fetchAll(\PDO::FETCH_ASSOC) as $milestone) {
                    $milestonesByProject[(int) $milestone['project_id']][] = $milestone;
                }
            }

            foreach ($students as $student) {
                $studentStats['total']++;

                if ($student['project_status'] === 'COMPLETED') {
                    $studentStats['completed']++;
                } elseif ($student['project_status'] === 'IN_PROGRESS') {
                    $studentStats['in_progress']++;
                }

                if (
                    (int) $student['overdue_milestones'] > 0 ||
                    $student['project_status'] === 'REVISION_REQUIRED'
                ) {
                    $studentStats['attention']++;
                }
            }
        }

        $title = 'My Students';
        $activePage = 'students';

        require_once __DIR__ . '/../Views/supervisor/students.php';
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




public function handleInvitation(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ' . BASE_URL . '/supervisor/invitations');
        exit;
    }

    // CSRF validation
    if (!Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
        Session::setFlash('error', 'Invalid session.');
        header('Location: ' . BASE_URL . '/supervisor/invitations');
        exit;
    }

    $invitationId = (int) ($_POST['invitation_id'] ?? 0);
    $action = $_POST['action'] ?? '';
    $supervisorId = (int) $_SESSION['user_id'];

    // Read rejection reason using the form field name.
    $responseComment = trim($_POST['response_comment'] ?? '');

    // Validate invitation ID and action.
    if (
        $invitationId <= 0 ||
        !in_array($action, ['accept', 'reject'], true)
    ) {
        Session::setFlash('error', 'Invalid invitation action.');
        header('Location: ' . BASE_URL . '/supervisor/invitations');
        exit;
    }

    // Rejection reason is mandatory.
    if ($action === 'reject') {

        if ($responseComment === '') {
            Session::setFlash(
                'error',
                'Please provide a reason before rejecting the invitation.'
            );

            header('Location: ' . BASE_URL . '/supervisor/invitations');
            exit;
        }

        if (mb_strlen($responseComment) > 1000) {
            Session::setFlash(
                'error',
                'The rejection reason cannot exceed 1000 characters.'
            );

            header('Location: ' . BASE_URL . '/supervisor/invitations');
            exit;
        }
    }

    $config = require __DIR__ . '/../../config/config.php';
    $db = \App\Core\Database::connection($config['db']);

    try {

        $db->beginTransaction();

        // Verify invitation ownership and lock the pending record.
        $stmt = $db->prepare("
            SELECT *
            FROM supervisor_invitations
            WHERE invitation_id = ?
              AND supervisor_id = ?
              AND status = 'PENDING'
            FOR UPDATE
        ");

        $stmt->execute([
            $invitationId,
            $supervisorId
        ]);

        $invite = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$invite) {
            $db->rollBack();

            Session::setFlash(
                'error',
                'Invitation not found or already processed.'
            );

            header('Location: ' . BASE_URL . '/supervisor/invitations');
            exit;
        }

        // ACCEPT INVITATION
        if ($action === 'accept') {

            $stmt = $db->prepare("
                UPDATE supervisor_invitations
                SET
                    status = 'ACCEPTED',
                    response_comment = NULL,
                    responded_at = NOW()
                WHERE invitation_id = ?
                  AND supervisor_id = ?
                  AND status = 'PENDING'
            ");

            $stmt->execute([
                $invitationId,
                $supervisorId
            ]);

            $stmt = $db->prepare("
                UPDATE projects
                SET
                    supervisor_id = ?,
                    status = 'SUPERVISOR_ASSIGNED'
                WHERE project_id = ?
            ");

            $stmt->execute([
                $supervisorId,
                $invite['project_id']
            ]);

            $db->commit();

            Session::setFlash(
                'success',
                'Invitation accepted successfully! The student has been assigned to you.'
            );
        }

        // REJECT INVITATION
        elseif ($action === 'reject') {

            $stmt = $db->prepare("
                UPDATE supervisor_invitations
                SET
                    status = 'REJECTED',
                    response_comment = ?,
                    responded_at = NOW()
                WHERE invitation_id = ?
                  AND supervisor_id = ?
                  AND status = 'PENDING'
            ");

            $stmt->execute([
                $responseComment,
                $invitationId,
                $supervisorId
            ]);

            // Return project to draft so the student can
            // invite another supervisor.
            $stmt = $db->prepare("
                UPDATE projects
                SET status = 'DRAFT'
                WHERE project_id = ?
            ");

            $stmt->execute([
                $invite['project_id']
            ]);

            $db->commit();

            Session::setFlash(
                'success',
                'Invitation rejected successfully. The rejection reason has been recorded.'
            );
        }

    } catch (\Throwable $e) {

        if ($db->inTransaction()) {
            $db->rollBack();
        }

        error_log('Supervisor invitation error: ' . $e->getMessage());

        Session::setFlash(
            'error',
            'Failed to process the invitation. Please try again.'
        );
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
            $maxSlots = (int) ($_POST['max_slots'] ?? 5);
            if ($maxSlots < 1)
                $maxSlots = 1;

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
                NULL AS due_at
            FROM submissions s
            INNER JOIN projects p ON p.project_id = s.project_id
            INNER JOIN users u ON u.user_id = p.student_id
            INNER JOIN submission_versions sv
                ON sv.submission_id = s.submission_id
               AND sv.version_no = s.current_version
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
                NULL AS due_at
            FROM progress_reports pr
            INNER JOIN projects p ON p.project_id = pr.project_id
            INNER JOIN users u ON u.user_id = p.student_id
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
            NULL AS deadline_title,
            NULL AS due_at
        FROM submissions s
        INNER JOIN projects p ON p.project_id = s.project_id
        INNER JOIN users u ON u.user_id = p.student_id
        INNER JOIN submission_versions sv
            ON sv.submission_id = s.submission_id
           AND sv.version_no = s.current_version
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
            NULL AS deadline_title,
            NULL AS due_at
        FROM progress_reports pr
        INNER JOIN projects p ON p.project_id = pr.project_id
        INNER JOIN users u ON u.user_id = p.student_id
        LEFT JOIN milestones m ON m.milestone_id = pr.milestone_id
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

        $csrfToken = \App\Core\Csrf::generateToken();

        require_once __DIR__ . '/../Views/supervisor/review-progress.php';
    }


    /**
     * List meetings created by the logged-in supervisor.
     */
    public function meetings(): void
    {
        $supervisorId = (int) $_SESSION['user_id'];

        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);

        $stmt = $db->prepare("
        SELECT
            sm.*,
            rp.name AS research_period,
            COUNT(mp.participant_id) AS participant_count,
            COUNT(DISTINCT CASE
                WHEN NOT EXISTS (
                    SELECT 1
                    FROM meeting_presentations mpr
                    WHERE mpr.participant_id = mp.participant_id
                ) THEN mp.participant_id
            END) AS pending_presentations
        FROM supervision_meetings sm
        INNER JOIN research_periods rp
            ON rp.period_id = sm.period_id
        LEFT JOIN meeting_participants mp
            ON mp.meeting_id = sm.meeting_id
        WHERE sm.supervisor_id = ?
        GROUP BY sm.meeting_id
        ORDER BY sm.scheduled_at DESC
    ");

        $stmt->execute([$supervisorId]);
        $meetings = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $title = 'Supervision Meetings';
        $activePage = 'meetings';
        $csrfToken = \App\Core\Csrf::generateToken();

        require_once __DIR__ . '/../Views/supervisor/meetings.php';
    }

    /**
     * Display and process the meeting scheduling form.
     * Research period is derived from the selected students' projects.
     */
    public function scheduleMeeting(): void
    {
        $supervisorId = (int) $_SESSION['user_id'];

        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);

        // Process meeting scheduling form
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
                Session::setFlash('error', 'Invalid session. Please try again.');
                header('Location: ' . BASE_URL . '/supervisor/meetings/create');
                exit;
            }

            $title = trim($_POST['title'] ?? '');
            $scheduledAtInput = trim($_POST['scheduled_at'] ?? '');
            $venue = trim($_POST['venue'] ?? '');
            $meetingLink = trim($_POST['meeting_link'] ?? '');
            $agenda = trim($_POST['agenda'] ?? '');

            $projectIds = $_POST['project_ids'] ?? [];

            if (!is_array($projectIds)) {
                $projectIds = [];
            }

            $projectIds = array_values(array_unique(array_filter(
                array_map('intval', $projectIds),
                static fn(int $id): bool => $id > 0
            )));

            $scheduledTimestamp = strtotime($scheduledAtInput);

            // Basic validation
            if (
                $title === '' ||
                strlen($title) > 200 ||
                !$scheduledTimestamp ||
                $scheduledTimestamp <= time() ||
                count($projectIds) === 0
            ) {
                Session::setFlash(
                    'error',
                    'Enter a meeting title, choose a future date and time, and select at least one student.'
                );

                header('Location: ' . BASE_URL . '/supervisor/meetings/create');
                exit;
            }

            if (strlen($venue) > 255 || strlen($meetingLink) > 500) {
                Session::setFlash('error', 'The venue or meeting link is too long.');
                header('Location: ' . BASE_URL . '/supervisor/meetings/create');
                exit;
            }

            try {

                $placeholders = implode(',', array_fill(0, count($projectIds), '?'));

                // Verify selected projects belong to this supervisor
                // and the active research period.
                $stmt = $db->prepare("
                SELECT
                    p.project_id,
                    p.period_id
                FROM projects p
                INNER JOIN research_periods rp
                    ON rp.period_id = p.period_id
                WHERE p.project_id IN ($placeholders)
                  AND p.supervisor_id = ?
                  AND p.is_deleted = 0
                  AND rp.is_active = 1
            ");

                $stmt->execute(array_merge($projectIds, [$supervisorId]));

                $validProjects = $stmt->fetchAll(\PDO::FETCH_ASSOC);

                if (count($validProjects) !== count($projectIds)) {
                    throw new \RuntimeException(
                        'One or more selected students are no longer assigned to you in the active research period.'
                    );
                }

                // Ensure all selected projects belong to one research period
                $periodIds = array_values(array_unique(array_map(
                    static fn(array $row): int => (int) $row['period_id'],
                    $validProjects
                )));

                if (count($periodIds) !== 1) {
                    throw new \RuntimeException(
                        'All selected students must belong to the same research period.'
                    );
                }

                $scheduledAt = date(
                    'Y-m-d H:i:s',
                    $scheduledTimestamp
                );

                // Presentation deadline: 24 hours before meeting
                $presentationDueAt = date(
                    'Y-m-d H:i:s',
                    $scheduledTimestamp - 86400
                );

                $db->beginTransaction();

                // Insert meeting
                $stmt = $db->prepare("
                INSERT INTO supervision_meetings
                (
                    period_id,
                    supervisor_id,
                    title,
                    scheduled_at,
                    presentation_due_at,
                    venue,
                    meeting_link,
                    agenda,
                    status
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'SCHEDULED')
            ");

                $stmt->execute([
                    $periodIds[0],
                    $supervisorId,
                    $title,
                    $scheduledAt,
                    $presentationDueAt,
                    $venue !== '' ? $venue : null,
                    $meetingLink !== '' ? $meetingLink : null,
                    $agenda !== '' ? $agenda : null
                ]);

                $meetingId = (int) $db->lastInsertId();

                // Insert selected students as meeting participants
                $participantStmt = $db->prepare("
                INSERT INTO meeting_participants
                    (meeting_id, project_id)
                VALUES (?, ?)
            ");

                foreach ($projectIds as $projectId) {
                    $participantStmt->execute([
                        $meetingId,
                        $projectId
                    ]);
                }

                $db->commit();

                Session::setFlash(
                    'success',
                    'Meeting scheduled successfully. Students can now upload their presentations.'
                );

                header('Location: ' . BASE_URL . '/supervisor/meetings');
                exit;
            } catch (\Throwable $e) {

                if ($db->inTransaction()) {
                    $db->rollBack();
                }

                Session::setFlash(
                    'error',
                    $e instanceof \RuntimeException
                    ? $e->getMessage()
                    : 'Unable to schedule the meeting. Please try again.'
                );

                header('Location: ' . BASE_URL . '/supervisor/meetings/create');
                exit;
            }
        }

        // Retrieve students assigned to this supervisor
        // in the active research period.
        $stmt = $db->prepare("
        SELECT
            p.project_id,
            p.period_id,
            p.title AS project_title,
            u.full_name AS student_name,
            u.registration_no,
            rp.name AS research_period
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

        $students = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $title = 'Schedule Meeting';
        $activePage = 'meetings';
        $csrfToken = \App\Core\Csrf::generateToken();

        require_once __DIR__ . '/../Views/supervisor/schedule-meeting.php';
    }



    /**
     * Display details of a supervision meeting.
     */
    public function viewMeeting(): void
    {
        $supervisorId = (int) $_SESSION['user_id'];
        $meetingId = (int) ($_GET['id'] ?? 0);

        if ($meetingId <= 0) {
            Session::setFlash('error', 'Invalid meeting.');
            header('Location: ' . BASE_URL . '/supervisor/meetings');
            exit;
        }

        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);

        // Retrieve meeting details and verify ownership.
        $stmt = $db->prepare("
        SELECT
            sm.*,
            rp.name AS research_period,
            u.full_name AS supervisor_name
        FROM supervision_meetings sm
        INNER JOIN research_periods rp
            ON rp.period_id = sm.period_id
        INNER JOIN users u
            ON u.user_id = sm.supervisor_id
        WHERE sm.meeting_id = ?
          AND sm.supervisor_id = ?
        LIMIT 1
    ");

        $stmt->execute([$meetingId, $supervisorId]);
        $meeting = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$meeting) {
            Session::setFlash('error', 'Meeting not found.');
            header('Location: ' . BASE_URL . '/supervisor/meetings');
            exit;
        }

        // Retrieve participants, participation responses,
        // latest presentations and individual feedback.
        $stmt = $db->prepare("
        SELECT
            mp.participant_id,
            mp.attendance_status,
            mp.participation_response,
            mp.participation_reason,

            p.project_id,
            p.title AS project_title,
            p.status AS project_status,

            u.user_id AS student_id,
            u.full_name AS student_name,
            u.registration_no,

            mpr.presentation_id,
            mpr.version_no,
            mpr.original_filename,
            mpr.file_size,
            mpr.is_late,
            mpr.submitted_at,

            mf.feedback_id,
            mf.strengths,
            mf.improvement_areas,
            mf.required_improvements,
            mf.general_comments,
            mf.feedback_date

        FROM meeting_participants mp

        INNER JOIN projects p
            ON p.project_id = mp.project_id

        INNER JOIN users u
            ON u.user_id = p.student_id

        LEFT JOIN (
            SELECT
                participant_id,
                MAX(version_no) AS latest_version
            FROM meeting_presentations
            GROUP BY participant_id
        ) latest
            ON latest.participant_id = mp.participant_id

        LEFT JOIN meeting_presentations mpr
            ON mpr.participant_id = latest.participant_id
           AND mpr.version_no = latest.latest_version

        LEFT JOIN meeting_feedback mf
            ON mf.participant_id = mp.participant_id

        WHERE mp.meeting_id = ?

        ORDER BY u.full_name ASC
    ");

        $stmt->execute([$meetingId]);
        $participants = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // Page information.
        $title = 'Meeting Details';
        $activePage = 'meetings';
        $csrfToken = Csrf::generateToken();

        require_once __DIR__ . '/../Views/supervisor/meeting-details.php';
    }

    /**
     * Edit meeting information belonging to the logged-in supervisor.
     */
    public function editMeeting(): void
    {
        $supervisorId = (int) $_SESSION['user_id'];
        $meetingId = (int) ($_GET['id'] ?? $_POST['meeting_id'] ?? 0);

        if ($meetingId <= 0) {
            Session::setFlash('error', 'Invalid meeting.');
            header('Location: ' . BASE_URL . '/supervisor/meetings');
            exit;
        }

        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);

        // Always verify ownership. A supervisor cannot edit another supervisor's meeting.
        $stmt = $db->prepare("
            SELECT
                sm.*,
                rp.name AS research_period
            FROM supervision_meetings sm
            INNER JOIN research_periods rp ON rp.period_id = sm.period_id
            WHERE sm.meeting_id = ?
              AND sm.supervisor_id = ?
            LIMIT 1
        ");
        $stmt->execute([$meetingId, $supervisorId]);
        $meeting = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$meeting) {
            Session::setFlash('error', 'Meeting not found.');
            header('Location: ' . BASE_URL . '/supervisor/meetings');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
                Session::setFlash('error', 'Invalid session. Please try again.');
                header('Location: ' . BASE_URL . '/supervisor/meetings/edit?id=' . $meetingId);
                exit;
            }

            if ($meeting['status'] !== 'SCHEDULED') {
                Session::setFlash('error', 'Only scheduled meetings can be edited.');
                header('Location: ' . BASE_URL . '/supervisor/meetings/view?id=' . $meetingId);
                exit;
            }

            $title = trim($_POST['title'] ?? '');
            $scheduledAtInput = trim($_POST['scheduled_at'] ?? '');
            $presentationDueAtInput = trim($_POST['presentation_due_at'] ?? '');
            $durationMinutes = (int) ($_POST['duration_minutes'] ?? 60);
            $venue = trim($_POST['venue'] ?? '');
            $meetingLink = trim($_POST['meeting_link'] ?? '');
            $agenda = trim($_POST['agenda'] ?? '');

            $scheduledTimestamp = strtotime($scheduledAtInput);
            $presentationDueTimestamp = strtotime($presentationDueAtInput);

            $errors = [];

            if ($title === '' || strlen($title) > 200) {
                $errors[] = 'Meeting title is required and must not exceed 200 characters.';
            }

            if (!$scheduledTimestamp || $scheduledTimestamp <= time()) {
                $errors[] = 'Choose a valid future meeting date and time.';
            }

            if (!$presentationDueTimestamp) {
                $errors[] = 'Choose a valid presentation submission deadline.';
            } elseif ($scheduledTimestamp && $presentationDueTimestamp > $scheduledTimestamp) {
                $errors[] = 'The presentation deadline cannot be later than the meeting date and time.';
            }

            if ($durationMinutes < 15 || $durationMinutes > 480) {
                $errors[] = 'Meeting duration must be between 15 and 480 minutes.';
            }

            if (strlen($venue) > 255 || strlen($meetingLink) > 500) {
                $errors[] = 'Venue or meeting link exceeds the allowed length.';
            }

            if (
                $meetingLink !== '' &&
                (!filter_var($meetingLink, FILTER_VALIDATE_URL) ||
                    !in_array(strtolower((string) parse_url($meetingLink, PHP_URL_SCHEME)), ['http', 'https'], true))
            ) {
                $errors[] = 'Enter a valid meeting URL beginning with http:// or https://.';
            }

            if ($errors) {
                Session::setFlash('error', implode(' ', $errors));
            } else {
                try {
                    $stmt = $db->prepare("
                        UPDATE supervision_meetings
                        SET
                            title = ?,
                            scheduled_at = ?,
                            presentation_due_at = ?,
                            duration_minutes = ?,
                            venue = ?,
                            meeting_link = ?,
                            agenda = ?
                        WHERE meeting_id = ?
                          AND supervisor_id = ?
                          AND status = 'SCHEDULED'
                    ");

                    $stmt->execute([
                        $title,
                        date('Y-m-d H:i:s', $scheduledTimestamp),
                        date('Y-m-d H:i:s', $presentationDueTimestamp),
                        $durationMinutes,
                        $venue !== '' ? $venue : null,
                        $meetingLink !== '' ? $meetingLink : null,
                        $agenda !== '' ? $agenda : null,
                        $meetingId,
                        $supervisorId
                    ]);

                    Session::setFlash('success', 'Meeting information updated successfully.');
                    header('Location: ' . BASE_URL . '/supervisor/meetings/view?id=' . $meetingId);
                    exit;
                } catch (\Throwable $e) {
                    Session::setFlash('error', 'Unable to update the meeting. Please try again.');
                }
            }

            // Keep the submitted values in the form when validation fails.
            $meeting['title'] = $title;
            $meeting['scheduled_at'] = $scheduledAtInput;
            $meeting['presentation_due_at'] = $presentationDueAtInput;
            $meeting['duration_minutes'] = $durationMinutes;
            $meeting['venue'] = $venue;
            $meeting['meeting_link'] = $meetingLink;
            $meeting['agenda'] = $agenda;
        }

        $title = 'Edit Meeting';
        $activePage = 'meetings';
        $csrfToken = Csrf::generateToken();

        require_once __DIR__ . '/../Views/supervisor/edit-meeting.php';
    }


    /**
     * Securely download a meeting presentation.
     */
    public function downloadMeetingPresentation(): void
    {
        $supervisorId = (int) $_SESSION['user_id'];
        $presentationId = (int) ($_GET['id'] ?? 0);

        if ($presentationId <= 0) {
            http_response_code(404);
            exit('Presentation not found.');
        }

        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);

        // Ensure the presentation belongs to a meeting created by this supervisor.
        $stmt = $db->prepare("
        SELECT
            mpr.file_path,
            mpr.original_filename,
            mpr.mime_type
        FROM meeting_presentations mpr
        INNER JOIN meeting_participants mp
            ON mp.participant_id = mpr.participant_id
        INNER JOIN supervision_meetings sm
            ON sm.meeting_id = mp.meeting_id
        WHERE mpr.presentation_id = ?
          AND sm.supervisor_id = ?
        LIMIT 1
    ");
        $stmt->execute([$presentationId, $supervisorId]);
        $file = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$file || empty($file['file_path'])) {
            http_response_code(404);
            exit('Presentation not found.');
        }

        // Files must be stored under the private meeting-presentation directory.
        $projectRoot = dirname(__DIR__, 2);

        $storageRoot = realpath(
            $projectRoot . DIRECTORY_SEPARATOR . 'storage'
            . DIRECTORY_SEPARATOR . 'meeting-presentations'
        );

        $filePath = realpath(
            $projectRoot . DIRECTORY_SEPARATOR . $file['file_path']
        );

        if (
            !$storageRoot ||
            !$filePath ||
            strpos($filePath, $storageRoot . DIRECTORY_SEPARATOR) !== 0 ||
            !is_file($filePath)
        ) {
            http_response_code(404);
            exit('File not found.');
        }

        $downloadName = basename(
            $file['original_filename'] ?: 'presentation'
        );

        header('Content-Type: application/octet-stream');
        header(
            'Content-Disposition: attachment; filename="' .
            str_replace('"', '', $downloadName) . '"'
        );
        header('Content-Length: ' . filesize($filePath));
        header('X-Content-Type-Options: nosniff');

        readfile($filePath);
        exit;
    }


    public function updateMeetingAttendance(): void
    {
        $supervisorId = (int) $_SESSION['user_id'];

        $meetingId = (int) ($_POST['meeting_id'] ?? 0);
        $participantId = (int) ($_POST['participant_id'] ?? 0);
        $attendanceStatus = $_POST['attendance_status'] ?? '';

        $redirect = BASE_URL . '/supervisor/meetings/view?id=' . $meetingId;

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        if (!Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
            Session::setFlash('error', 'Invalid session. Please try again.');
            header('Location: ' . $redirect);
            exit;
        }

        $allowedStatuses = [
            'NOT_MARKED',
            'PRESENT',
            'ABSENT',
            'EXCUSED'
        ];

        if (
            $meetingId <= 0 ||
            $participantId <= 0 ||
            !in_array($attendanceStatus, $allowedStatuses, true)
        ) {
            Session::setFlash('error', 'Invalid attendance information.');
            header('Location: ' . BASE_URL . '/supervisor/meetings');
            exit;
        }

        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);

        // Verify that this participant belongs to this supervisor's meeting.
        $stmt = $db->prepare("
        SELECT mp.participant_id
        FROM meeting_participants mp
        INNER JOIN supervision_meetings sm
            ON sm.meeting_id = mp.meeting_id
        WHERE mp.participant_id = ?
          AND mp.meeting_id = ?
          AND sm.supervisor_id = ?
        LIMIT 1
    ");

        $stmt->execute([
            $participantId,
            $meetingId,
            $supervisorId
        ]);

        if (!$stmt->fetch()) {
            Session::setFlash('error', 'Meeting participant not found.');
            header('Location: ' . BASE_URL . '/supervisor/meetings');
            exit;
        }

        try {
            $stmt = $db->prepare("
            UPDATE meeting_participants
            SET attendance_status = ?
            WHERE participant_id = ?
              AND meeting_id = ?
        ");

            $stmt->execute([
                $attendanceStatus,
                $participantId,
                $meetingId
            ]);

            Session::setFlash('success', 'Student attendance updated successfully.');

        } catch (\Throwable $e) {
            error_log('Meeting attendance update error: ' . $e->getMessage());

            Session::setFlash('error', 'Unable to update attendance.');
        }

        header('Location: ' . $redirect);
        exit;
    }


    public function saveMeetingFeedback(): void
    {
        $supervisorId = (int) $_SESSION['user_id'];

        $meetingId = (int) ($_POST['meeting_id'] ?? 0);
        $participantId = (int) ($_POST['participant_id'] ?? 0);

        $redirect = BASE_URL . '/supervisor/meetings/view?id=' . $meetingId;

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        if (!Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
            Session::setFlash('error', 'Invalid session. Please try again.');
            header('Location: ' . $redirect);
            exit;
        }

        if ($meetingId <= 0 || $participantId <= 0) {
            Session::setFlash('error', 'Invalid meeting or participant.');
            header('Location: ' . BASE_URL . '/supervisor/meetings');
            exit;
        }

        $strengths = trim($_POST['strengths'] ?? '');
        $improvementAreas = trim($_POST['improvement_areas'] ?? '');
        $requiredImprovements = trim($_POST['required_improvements'] ?? '');
        $generalComments = trim($_POST['general_comments'] ?? '');

        $fields = [
            $strengths,
            $improvementAreas,
            $requiredImprovements,
            $generalComments
        ];

        foreach ($fields as $field) {
            if (strlen($field) > 10000) {
                Session::setFlash('error', 'Feedback must not exceed 10,000 characters per field.');
                header('Location: ' . $redirect);
                exit;
            }
        }

        if (implode('', $fields) === '') {
            Session::setFlash('error', 'Please enter at least one feedback item.');
            header('Location: ' . $redirect);
            exit;
        }

        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);

        // Verify meeting ownership and participant membership.
        $stmt = $db->prepare("
        SELECT mp.participant_id
        FROM meeting_participants mp
        INNER JOIN supervision_meetings sm
            ON sm.meeting_id = mp.meeting_id
        WHERE mp.participant_id = ?
          AND mp.meeting_id = ?
          AND sm.supervisor_id = ?
        LIMIT 1
    ");

        $stmt->execute([
            $participantId,
            $meetingId,
            $supervisorId
        ]);

        if (!$stmt->fetch()) {
            Session::setFlash('error', 'Meeting participant not found.');
            header('Location: ' . BASE_URL . '/supervisor/meetings');
            exit;
        }

        try {
            $db->beginTransaction();

            // Check whether feedback already exists for this participant.
            $stmt = $db->prepare("
            SELECT feedback_id
            FROM meeting_feedback
            WHERE participant_id = ?
            LIMIT 1
            FOR UPDATE
        ");

            $stmt->execute([$participantId]);
            $existingFeedback = $stmt->fetch(\PDO::FETCH_ASSOC);

            if ($existingFeedback) {

                $stmt = $db->prepare("
                UPDATE meeting_feedback
                SET
                    strengths = ?,
                    improvement_areas = ?,
                    required_improvements = ?,
                    general_comments = ?,
                    feedback_date = NOW()
                WHERE feedback_id = ?
                  AND participant_id = ?
            ");

                $stmt->execute([
                    $strengths,
                    $improvementAreas,
                    $requiredImprovements,
                    $generalComments,
                    (int) $existingFeedback['feedback_id'],
                    $participantId
                ]);

            } else {

                $stmt = $db->prepare("
                INSERT INTO meeting_feedback
                (
                    participant_id,
                    strengths,
                    improvement_areas,
                    required_improvements,
                    general_comments,
                    feedback_date
                )
                VALUES (?, ?, ?, ?, ?, NOW())
            ");

                $stmt->execute([
                    $participantId,
                    $strengths,
                    $improvementAreas,
                    $requiredImprovements,
                    $generalComments
                ]);
            }

            $db->commit();

            Session::setFlash('success', 'Student feedback saved successfully.');

        } catch (\Throwable $e) {

            if ($db->inTransaction()) {
                $db->rollBack();
            }

            error_log('Meeting feedback save error: ' . $e->getMessage());

            Session::setFlash('error', 'Unable to save student feedback.');
        }

        header('Location: ' . $redirect);
        exit;
    }

}
