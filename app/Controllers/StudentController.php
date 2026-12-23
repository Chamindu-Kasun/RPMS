<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Session;
use App\Core\Csrf;
use App\Models\Project;
use App\Models\Submission;
use App\Models\User;
use App\Models\Invitation;

class StudentController
{
    private $activeProject = null;
    private $projectStatus = null;
    private $hasSupervisor = false;

    public function __construct()
    {
        if (!Auth::check() || ($_SESSION['role'] ?? '') !== 'STUDENT') {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        // Load the student's active project.
        $projectModel = new Project();

        $this->activeProject = $projectModel->getActiveByStudent(
            (int) $_SESSION['user_id']
        );

        $this->projectStatus = $this->activeProject['status'] ?? null;

        $this->hasSupervisor = !empty($this->activeProject['supervisor_id']);

        $_SESSION['student_project_status'] = $this->projectStatus;
        $_SESSION['student_has_supervisor'] = $this->hasSupervisor;
    }

    /*
    |--------------------------------------------------------------------------
    | SHARED HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Check whether the student has an assigned supervisor.
     */
    private function requireSupervisorAssignment(): void
    {
        $project = $this->activeProject;

        if (
            !$project ||
            ($project['status'] ?? null) !== 'SUPERVISOR_ASSIGNED' ||
            empty($project['supervisor_id'])
        ) {
            Session::setFlash(
                'error',
                'This feature is available after your supervisor has accepted the project.'
            );

            header('Location: ' . BASE_URL . '/student/dashboard');
            exit;
        }
    }

    /**
     * Find a submission activity using its configured slug.
     */
    private function getSubmissionConfig(string $slug): ?array
    {
        $settings = require __DIR__ . '/../../config/submissions.php';

        foreach (['drafts', 'finals'] as $category) {
            if (isset($settings[$category][$slug])) {
                return [
                    'category' => $category,
                    'item' => $settings[$category][$slug]
                ];
            }
        }

        return null;
    }

    /*
    |--------------------------------------------------------------------------
    | PROJECT
    |--------------------------------------------------------------------------
    */

    public function project()
    {
        $userId = (int) $_SESSION['user_id'];

        $projectModel = new Project();
        $project = $projectModel->getActiveByStudent($userId);

        // CREATE PROJECT
        if (
            $_SERVER['REQUEST_METHOD'] === 'POST' &&
            ($_POST['action'] ?? '') === 'create'
        ) {
            if (!$project) {
                $config = require __DIR__ . '/../../config/config.php';
                $db = \App\Core\Database::connection($config['db']);

                $stmt = $db->query("
                    SELECT period_id
                    FROM research_periods
                    WHERE is_active = 1
                    LIMIT 1
                ");

                $periodId = $stmt->fetchColumn() ?: 1;

                $projectModel->create($userId, $periodId);

                Session::setFlash(
                    'success',
                    'Project created! Please fill in your details below.'
                );

                header('Location: ' . BASE_URL . '/student/project');
                exit;
            }
        }

        // UPDATE PROJECT
        if (
            $_SERVER['REQUEST_METHOD'] === 'POST' &&
            $project &&
            isset($_POST['title'])
        ) {
            if (!Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
                Session::setFlash('error', 'Invalid session.');

                header('Location: ' . BASE_URL . '/student/project');
                exit;
            }

            if ($project['supervisor_id'] !== null) {
                Session::setFlash(
                    'error',
                    'You cannot edit the project because a supervisor has been assigned.'
                );

                header('Location: ' . BASE_URL . '/student/project');
                exit;
            }

            $title = trim($_POST['title'] ?? '');
            $researchArea = trim($_POST['research_area'] ?? '');
            $description = trim($_POST['description'] ?? '');

            if (
                $title === '' ||
                $researchArea === '' ||
                $description === ''
            ) {
                Session::setFlash('error', 'All fields are required.');

                header('Location: ' . BASE_URL . '/student/project');
                exit;
            }

            if (
                $projectModel->update(
                    $project['project_id'],
                    $title,
                    $researchArea,
                    $description
                )
            ) {
                Session::setFlash(
                    'success',
                    'Project details updated successfully!'
                );
            } else {
                Session::setFlash(
                    'error',
                    'Failed to update project details.'
                );
            }

            header('Location: ' . BASE_URL . '/student/project');
            exit;
        }

        // Retrieve the latest supervisor invitation for this project.
        $latestInvitation = null;

        if ($project) {

            $config = require __DIR__ . '/../../config/config.php';
            $db = \App\Core\Database::connection($config['db']);

            $stmt = $db->prepare("
        SELECT
            si.invitation_id,
            si.status AS invitation_status,
            si.message,
            si.response_comment,
            si.sent_at,
            si.responded_at,
            u.full_name AS supervisor_name
        FROM supervisor_invitations si
        INNER JOIN users u
            ON u.user_id = si.supervisor_id
        WHERE si.project_id = ?
        ORDER BY si.sent_at DESC, si.invitation_id DESC
        LIMIT 1
    ");

            $stmt->execute([(int) $project['project_id']]);

            $latestInvitation = $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
        }

        require_once __DIR__ . '/../Views/student/project.php';
    }

    /*
    |--------------------------------------------------------------------------
    | SUPERVISOR DIRECTORY
    |--------------------------------------------------------------------------
    */

    public function supervisorDirectory()
    {
        $userId = (int) $_SESSION['user_id'];

        $projectModel = new Project();
        $project = $projectModel->getActiveByStudent($userId);

        $userModel = new User();
        $supervisors = $userModel->getAllSupervisors();

        require_once __DIR__ . '/../Views/student/supervisors-directory.php';
    }

    /*
    |--------------------------------------------------------------------------
    | SUPERVISOR INVITATION
    |--------------------------------------------------------------------------
    */

    public function inviteForm(): void
    {
        $userId = (int) $_SESSION['user_id'];

        $projectModel = new Project();
        $project = $projectModel->getActiveByStudent($userId);

        // Handle invitation submission.
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
                Session::setFlash('error', 'Invalid session.');
                header('Location: ' . BASE_URL . '/student/supervisor');
                exit;
            }

            if (!$project) {
                Session::setFlash('error', 'You must create a project first.');
                header('Location: ' . BASE_URL . '/student/project');
                exit;
            }

            if (!empty($project['supervisor_id'])) {
                Session::setFlash('error', 'You already have a supervisor.');
                header('Location: ' . BASE_URL . '/student/project');
                exit;
            }

            $supervisorId = (int) ($_POST['supervisor_id'] ?? 0);
            $message = trim($_POST['message'] ?? '');

            // Validate supervisor.
            if ($supervisorId <= 0) {
                Session::setFlash('error', 'Please select a supervisor.');
                header('Location: ' . BASE_URL . '/student/supervisor');
                exit;
            }

            // Validate message length.
            if (mb_strlen($message) > 1000) {
                Session::setFlash(
                    'error',
                    'The message cannot exceed 1000 characters.'
                );
                header('Location: ' . BASE_URL . '/student/supervisor');
                exit;
            }

            $inviteModel = new Invitation();

            if ($inviteModel->hasPendingInvitation($project['project_id'])) {
                Session::setFlash(
                    'error',
                    'You already have a pending invitation.'
                );
                header('Location: ' . BASE_URL . '/student/dashboard');
                exit;
            }

            // Save invitation together with the student's message.
            if (
                $inviteModel->create(
                    (int) $project['project_id'],
                    $supervisorId,
                    $message !== '' ? $message : null
                )
            ) {

                $projectModel->updateStatus(
                    $project['project_id'],
                    'AWAITING_SUPERVISOR',
                    $userId
                );

                Session::setFlash(
                    'success',
                    'Invitation sent successfully!'
                );

                header('Location: ' . BASE_URL . '/student/dashboard');
                exit;

            } else {

                Session::setFlash(
                    'error',
                    'Failed to send invitation.'
                );

                header('Location: ' . BASE_URL . '/student/supervisor');
                exit;
            }
        }

        // Display invitation form.
        $userModel = new User();
        $supervisors = $userModel->getAllSupervisors();

        require_once __DIR__ . '/../Views/student/supervisor.php';
    }

    /*
    |--------------------------------------------------------------------------
    | DEADLINES
    |--------------------------------------------------------------------------
    */

    public function deadlines()
    {
        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);

        // Use the student's project period.
        $periodId = $this->activeProject['period_id'] ?? null;

        if (!$periodId) {
            $deadlines = [];
        } else {
            $stmt = $db->prepare("
    SELECT
        milestone_id,
        standard_milestone_id,
        period_id,
        title,
        description,
        start_date,
        due_date,
        deadline_type,
        is_mandatory,
        evaluator,
        status
    FROM milestones
    WHERE period_id = ?
      AND status = 'PUBLISHED'
    ORDER BY due_date ASC
");


            $stmt->execute([(int) $periodId]);
            $deadlines = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }

        require_once __DIR__ . '/../Views/student/deadlines.php';
    }

    /*
|--------------------------------------------------------------------------
| GIDEINES
|--------------------------------------------------------------------------
*/

    public function guidelines()
    {
        // $config = require __DIR__ . '/../../config/config.php';
        // $db = \App\Core\Database::connection($config['db']);

        // // Use the student's project period.
        // $periodId = $this->activeProject['period_id'] ?? null;

        // if (!$periodId) {
        //     $guidelines = [];
        //     $activePeriod = null;
        // } else {
        //     // Fetch the active research period.
        //     $stmtPeriod = $db->prepare("
        //         SELECT *
        //         FROM research_periods
        //         WHERE period_id = ?
        //         LIMIT 1
        //     ");
        //     $stmtPeriod->execute([(int) $periodId]);
        //     $activePeriod = $stmtPeriod->fetch(\PDO::FETCH_ASSOC);

        //     // Fetch published guidelines for the active period.
        //     $stmtGuidelines = $db->prepare("
        //         SELECT *
        //         FROM guidelines
        //         WHERE period_id = ?
        //           AND status = 'PUBLISHED'
        //         ORDER BY created_at DESC
        //     ");
        //     $stmtGuidelines->execute([(int) $periodId]);
        //     $guidelines = $stmtGuidelines->fetchAll(\PDO::FETCH_ASSOC);
        // }

        require_once __DIR__ . '/../Views/student/guidelines.php';
    }

    /*
    |--------------------------------------------------------------------------
    | GENERAL REPORTS
    |--------------------------------------------------------------------------
    */

    public function reports($type)
    {
        $this->requireSupervisorAssignment();

        $allowedTypes = [
            'proposal-draft',
            'literature-review-draft',
            'progress-report-1-draft',
            'methodology',
            'data-collection',
            'progress-report-2-draft',
            'final-report-draft',
            'proposal',
            'progress-report-1',
            'progress-report-2',
            'final-report'
        ];

        if (!in_array($type, $allowedTypes, true)) {
            header('Location: ' . BASE_URL . '/student/dashboard');
            exit;
        }

        $file = __DIR__ . '/../Views/student/reports/' . $type . '.php';

        if (file_exists($file)) {
            require_once $file;
        } else {
            header('Location: ' . BASE_URL . '/student/dashboard');
            exit;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | DEFENCES
    |--------------------------------------------------------------------------
    */

    public function defence($type)
    {
        $this->requireSupervisorAssignment();

        $allowedTypes = ['proposal', 'interim', 'final'];

        if (!in_array($type, $allowedTypes, true)) {
            header('Location: ' . BASE_URL . '/student/dashboard');
            exit;
        }

        $file = __DIR__ . '/../Views/student/defences/' . $type . '.php';

        if (file_exists($file)) {
            require_once $file;
        } else {
            header('Location: ' . BASE_URL . '/student/dashboard');
            exit;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | MEETINGS
    |--------------------------------------------------------------------------
    */

    public function meetings(): void
    {
        $this->requireSupervisorAssignment();

        $project = $this->activeProject;
        $projectId = (int) $project['project_id'];

        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);

        /*
         * Retrieve only meetings in which this student's project
         * is registered as a participant.
         */
        $stmt = $db->prepare("
            SELECT
                sm.meeting_id,
                sm.title,
                sm.scheduled_at,
                sm.presentation_due_at,
                sm.duration_minutes,
                sm.venue,
                sm.meeting_link,
                sm.agenda,
                sm.status,
                u.full_name AS supervisor_name,

                mp.participant_id,
                mp.attendance_status,

                latest.presentation_id,
                latest.version_no,
                latest.original_filename,
                latest.submitted_at,
                latest.is_late,

                mf.feedback_id,
                mf.feedback_date

            FROM meeting_participants mp

            INNER JOIN supervision_meetings sm
                ON sm.meeting_id = mp.meeting_id

            INNER JOIN users u
                ON u.user_id = sm.supervisor_id

            LEFT JOIN (
                SELECT
                    mp2.participant_id,
                    mpr.presentation_id,
                    mpr.version_no,
                    mpr.original_filename,
                    mpr.submitted_at,
                    mpr.is_late
                FROM meeting_participants mp2
                INNER JOIN meeting_presentations mpr
                    ON mpr.participant_id = mp2.participant_id
                INNER JOIN (
                    SELECT
                        participant_id,
                        MAX(version_no) AS latest_version
                    FROM meeting_presentations
                    GROUP BY participant_id
                ) latest_version
                    ON latest_version.participant_id = mpr.participant_id
                   AND latest_version.latest_version = mpr.version_no
            ) latest
                ON latest.participant_id = mp.participant_id

            LEFT JOIN meeting_feedback mf
                ON mf.participant_id = mp.participant_id

            WHERE mp.project_id = ?
            ORDER BY sm.scheduled_at DESC, sm.meeting_id DESC
        ");

        $stmt->execute([$projectId]);
        $meetings = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $upcomingMeetings = [];
        $pastMeetings = [];

        $now = time();

        foreach ($meetings as $meeting) {
            $scheduledTimestamp = strtotime($meeting['scheduled_at']);

            if (
                $meeting['status'] === 'SCHEDULED' &&
                $scheduledTimestamp !== false &&
                $scheduledTimestamp >= $now
            ) {
                $upcomingMeetings[] = $meeting;
            } else {
                $pastMeetings[] = $meeting;
            }
        }

        $title = 'My Meetings';
        $activePage = 'meetings';

        require_once __DIR__ . '/../Views/student/meetings.php';
    }


    /*
    |--------------------------------------------------------------------------
    | OFFICIAL FINAL SUBMISSIONS
    |--------------------------------------------------------------------------
    */

    public function finalSubmissions(string $slug): void
    {
        $config = $this->getSubmissionConfig($slug);

        // Only entries configured under 'finals' are accepted here.
        if (!$config || $config['category'] !== 'finals') {
            http_response_code(404);
            exit('Final submission not found.');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->submissionSubmit($slug, true);
            return;
        }

        $this->submission($slug, true);
    }


    /*
    |--------------------------------------------------------------------------
    | GENERIC SUBMISSION PAGE
    |--------------------------------------------------------------------------
    */

    public function submission(string $slug, bool $isFinalRoute = false): void
    {
        $userId = (int) $_SESSION['user_id'];

        $project = $this->activeProject;

        if (!$project) {
            Session::setFlash(
                'error',
                'Please create your research project first.'
            );

            header('Location: ' . BASE_URL . '/student/project');
            exit;
        }

        $this->requireSupervisorAssignment();

        // Get the submission configuration.
        $config = $this->getSubmissionConfig($slug);

        if (
            !$config ||
            ($isFinalRoute && $config['category'] !== 'finals') ||
            (!$isFinalRoute && $config['category'] !== 'drafts')
        ) {
            http_response_code(404);
            exit('Submission page not found.');
        }

        $category = $config['category'];
        $item = $config['item'];

        $submissionModel = new Submission();

        // Retrieve submission information.
        $data = $submissionModel->getSubmissionData(
            (int) $project['project_id'],
            $userId,
            (int) $project['period_id'],
            $item['deadline_title'],
            $item['type'] ?? 'DOCUMENT'
        );

        // Variables used by the common view.
        $title = $item['title'];
        $submissionConfig = $item;
        $evaluator = $item['evaluator'] ?? 'SUPERVISOR';

        $deadline = $data['deadline'] ?? null;
        $submission = $data['submission'] ?? null;
        $draftVersion = $data['draftVersion'] ?? null;
        $latestVersion = $data['latestVersion'] ?? null;
        $latestSubmittedVersion = $data['latestSubmittedVersion'] ?? null;
        $versions = $data['versions'] ?? [];
        $feedback = $data['feedback'] ?? [];
        $academicYear = $data['academicYear'] ?? null;

        $csrfToken = Csrf::generateToken();



        if ($isFinalRoute) {
            require __DIR__ . '/../Views/student/reports/final/submission.php';
        } else {
            require __DIR__ . '/../Views/student/reports/submission-draft.php';
        }
    }

    /*
    |--------------------------------------------------------------------------
    | GENERIC SUBMISSION - SAVE DRAFT / SUBMIT FOR REVIEW
    |--------------------------------------------------------------------------
    */

    public function submissionSubmit(string $slug, bool $isFinalRoute = false): void
    {
        $redirectUrl = $isFinalRoute
            ? BASE_URL . '/student/reports/final/' . rawurlencode($slug)
            : BASE_URL . '/student/reports/' . rawurlencode($slug);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . $redirectUrl);
            exit;
        }

        // Verify CSRF token.
        if (!Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
            Session::setFlash(
                'error',
                'Your session has expired. Please try again.'
            );

            header('Location: ' . $redirectUrl);
            exit;
        }

        // Validate submission configuration.
        $config = $this->getSubmissionConfig($slug);

        if (
            !$config ||
            ($isFinalRoute && $config['category'] !== 'finals') ||
            (!$isFinalRoute && $config['category'] !== 'drafts')
        ) {
            http_response_code(404);
            exit('Submission page not found.');
        }

        $item = $config['item'];

        $userId = (int) $_SESSION['user_id'];
        $project = $this->activeProject;

        if (!$project) {
            Session::setFlash(
                'error',
                'Research project not found. Please create your project first.'
            );

            header('Location: ' . BASE_URL . '/student/project');
            exit;
        }

        $this->requireSupervisorAssignment();

        $submissionModel = new Submission();

        // Retrieve existing submission information.
        $data = $submissionModel->getSubmissionData(
            (int) $project['project_id'],
            $userId,
            (int) $project['period_id'],
            $item['deadline_title'],
            $item['type'] ?? 'DOCUMENT'
        );

        $deadline = $data['deadline'] ?? null;
        $submission = $data['submission'] ?? null;
        $draftVersion = $data['draftVersion'] ?? null;

        if (!$deadline) {
            Session::setFlash(
                'error',
                $item['title'] . ' deadline has not been configured.'
            );

            header('Location: ' . $redirectUrl);
            exit;
        }

        // Only drafts and submissions requiring revisions can be modified.
        if (
            $submission &&
            !in_array(
                $submission['status'],
                ['DRAFT', 'REVISION_REQUESTED'],
                true
            )
        ) {
            Session::setFlash(
                'error',
                'This submission cannot be modified because it has already been submitted or approved.'
            );

            header('Location: ' . $redirectUrl);
            exit;
        }

        // Read form values.
        $action = $_POST['action'] ?? 'draft';

        $documentTitle = trim($_POST['title'] ?? '');
        $summary = trim($_POST['summary'] ?? '');
        $changeNotes = trim($_POST['change_notes'] ?? '');

        if (!in_array($action, ['draft', 'submit'], true)) {
            Session::setFlash('error', 'Invalid submission action.');

            header('Location: ' . $redirectUrl);
            exit;
        }

        // Validate document title.
        if (
            $documentTitle === '' ||
            mb_strlen($documentTitle) > 200
        ) {
            Session::setFlash(
                'error',
                'Document title is required and must not exceed 200 characters.'
            );

            header('Location: ' . $redirectUrl);
            exit;
        }

        // Validate summary.
        if ($summary === '') {
            Session::setFlash(
                'error',
                'Please provide a summary or abstract.'
            );

            header('Location: ' . $redirectUrl);
            exit;
        }

        // Validate change notes.
        if (mb_strlen($changeNotes) > 1000) {
            Session::setFlash(
                'error',
                'Notes must not exceed 1000 characters.'
            );

            header('Location: ' . $redirectUrl);
            exit;
        }

        // Official submission requires a published deadline.
        if (
            $action === 'submit' &&
            ($deadline['status'] ?? '') !== 'PUBLISHED'
        ) {
            Session::setFlash(
                'error',
                'The submission deadline has not been published yet.'
            );

            header('Location: ' . $redirectUrl);
            exit;
        }

        $uploadedFile = null;

        try {
            // File upload is optional when saving a draft.
            $uploadedFile = $this->uploadSubmissionFile($item);

            if ($action === 'draft') {

                $saved = $submissionModel->saveDraft(
                    (int) $project['project_id'],
                    (int) $deadline['deadline_id'],
                    $documentTitle,
                    $summary,
                    $changeNotes,
                    $uploadedFile,
                    $item['type'] ?? 'DOCUMENT'
                );

                if (!$saved) {
                    throw new \RuntimeException(
                        'Unable to save the submission draft.'
                    );
                }

                Session::setFlash(
                    'success',
                    $item['title'] . ' draft saved successfully.'
                );
            } else {

                // Require a new or previously saved document.
                if (
                    !$uploadedFile &&
                    empty($draftVersion['file_path'])
                ) {
                    throw new \RuntimeException(
                        'Please upload your document before submitting it for review.'
                    );
                }

                $effectiveDueAt = $deadline['effective_due_at']
                    ?? $deadline['due_at'];

                $submitted = $submissionModel->submitDocument(
                    (int) $project['project_id'],
                    (int) $deadline['deadline_id'],
                    $documentTitle,
                    $summary,
                    $changeNotes,
                    $uploadedFile,
                    $effectiveDueAt,
                    $item['type'] ?? 'DOCUMENT'
                );

                if (!$submitted) {
                    throw new \RuntimeException(
                        'Unable to submit the document for review.'
                    );
                }

                $evaluator = $item['evaluator'] ?? 'SUPERVISOR';

                $reviewMessage = $evaluator === 'PANEL'
                    ? 'panel evaluation'
                    : 'supervisor review';

                Session::setFlash(
                    'success',
                    $item['title'] . ' submitted successfully for ' . $reviewMessage . '.'
                );
            }
        } catch (\Throwable $e) {

            // Remove newly uploaded file if the database operation fails.
            if (
                $uploadedFile &&
                !empty($uploadedFile['file_path'])
            ) {
                $filePath = dirname(__DIR__, 2)
                    . DIRECTORY_SEPARATOR
                    . str_replace(
                        ['/', '\\'],
                        DIRECTORY_SEPARATOR,
                        $uploadedFile['file_path']
                    );

                if (is_file($filePath)) {
                    @unlink($filePath);
                }
            }

            error_log(
                'Submission workflow error (' . $slug . '): ' . $e->getMessage()
            );

            Session::setFlash('error', $e->getMessage());
        }

        header('Location: ' . $redirectUrl);
        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | GENERIC SUBMISSION - FILE UPLOAD HELPER
    |--------------------------------------------------------------------------
    */

    private function uploadSubmissionFile(array $submissionConfig): ?array
    {
        if (!isset($_FILES['document'])) {
            return null;
        }

        $upload = $_FILES['document'];

        if ($upload['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($upload['error'] !== UPLOAD_ERR_OK) {
            throw new \RuntimeException('The file upload failed.');
        }

        if (
            empty($upload['tmp_name']) ||
            !is_uploaded_file($upload['tmp_name'])
        ) {
            throw new \RuntimeException('Invalid uploaded file.');
        }

        // Maximum file size: 10 MB
        $maxFileSize = 10 * 1024 * 1024;

        if ($upload['size'] <= 0 || $upload['size'] > $maxFileSize) {
            throw new \RuntimeException(
                'File size must be greater than 0 and must not exceed 10 MB.'
            );
        }

        // Get permitted extensions from submissions.php
        $allowedExtensions = $submissionConfig['allowed_extensions'] ?? [];

        if (empty($allowedExtensions)) {
            throw new \RuntimeException(
                'No file formats have been configured for this submission.'
            );
        }

        $extension = strtolower(
            pathinfo($upload['name'], PATHINFO_EXTENSION)
        );

        $allowedExtensions = array_map(
            'strtolower',
            $allowedExtensions
        );

        if (!in_array($extension, $allowedExtensions, true)) {
            throw new \RuntimeException(
                'Invalid file format. Allowed formats: ' .
                implode(', ', $allowedExtensions)
            );
        }

        // Validate MIME type
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($upload['tmp_name']);

        $allowedMimeTypes = [

            'pdf' => [
                'application/pdf'
            ],

            'doc' => [
                'application/msword'
            ],

            'docx' => [
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'application/zip'
            ],

            'ppt' => [
                'application/vnd.ms-powerpoint'
            ],

            'pptx' => [
                'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                'application/zip'
            ],

        ];

        $validMimeTypes = $allowedMimeTypes[$extension] ?? [];

        if (!in_array($mimeType, $validMimeTypes, true)) {
            throw new \RuntimeException(
                'The uploaded file does not appear to be a valid ' .
                strtoupper($extension) . ' file.'
            );
        }

        // Project root directory
        $projectRoot = dirname(__DIR__, 2);

        // Store files outside the public directory
        $uploadDirectory = $projectRoot
            . DIRECTORY_SEPARATOR
            . 'storage'
            . DIRECTORY_SEPARATOR
            . 'submissions';

        if (
            !is_dir($uploadDirectory) &&
            !mkdir($uploadDirectory, 0750, true) &&
            !is_dir($uploadDirectory)
        ) {
            throw new \RuntimeException(
                'Unable to create the submission storage directory.'
            );
        }

        // Generate a random filename
        $fileName = bin2hex(random_bytes(16)) . '.' . $extension;

        $destination = $uploadDirectory
            . DIRECTORY_SEPARATOR
            . $fileName;

        if (!move_uploaded_file($upload['tmp_name'], $destination)) {
            throw new \RuntimeException(
                'Unable to save the uploaded file.'
            );
        }

        return [
            'file_path' => 'storage/submissions/' . $fileName,
            'original_filename' => basename($upload['name']),
            'file_size' => (int) $upload['size']
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | SECURE SUBMISSION DOWNLOAD
    |--------------------------------------------------------------------------
    */

    public function downloadSubmission()
    {
        // Ensure the user is logged in as a student.
        if (
            !isset($_SESSION['user_id']) ||
            ($_SESSION['role'] ?? '') !== 'STUDENT'
        ) {
            http_response_code(403);
            exit('Access denied.');
        }

        $studentId = (int) $_SESSION['user_id'];
        $versionId = (int) ($_GET['version_id'] ?? 0);

        if ($versionId <= 0) {
            http_response_code(400);
            exit('Invalid version ID.');
        }

        // Database connection.
        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);

        // Verify that the version belongs to the logged-in student
        // and that the version has actually been submitted.
        $stmt = $db->prepare("
            SELECT
                sv.file_path,
                sv.original_filename
            FROM submission_versions sv
            INNER JOIN submissions s
                ON s.submission_id = sv.submission_id
            INNER JOIN projects p
                ON p.project_id = s.project_id
            WHERE sv.version_id = ?
              AND p.student_id = ?
              AND p.is_deleted = 0
              AND sv.submitted_at IS NOT NULL
            LIMIT 1
        ");

        $stmt->execute([$versionId, $studentId]);

        $file = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$file || empty($file['file_path'])) {
            http_response_code(404);
            exit('File not found.');
        }

        // Resolve the storage directory.
        $projectRoot = dirname(__DIR__, 2);

        $storageRoot = realpath(
            $projectRoot .
            DIRECTORY_SEPARATOR .
            'storage' .
            DIRECTORY_SEPARATOR .
            'submissions'
        );

        $filePath = realpath(
            $projectRoot .
            DIRECTORY_SEPARATOR .
            $file['file_path']
        );

        // Prevent access outside storage/submissions.
        if (
            !$storageRoot ||
            !$filePath ||
            strpos(
                $filePath,
                $storageRoot . DIRECTORY_SEPARATOR
            ) !== 0 ||
            !is_file($filePath) ||
            !is_readable($filePath)
        ) {
            http_response_code(404);
            exit('File not found.');
        }

        // Prepare a safe download filename.
        $downloadName = basename(
            $file['original_filename'] ?: 'submission'
        );

        $downloadName = str_replace(
            ["\r", "\n", '"'],
            '',
            $downloadName
        );

        // Send download headers.
        header('Content-Type: application/octet-stream');

        header(
            'Content-Disposition: attachment; filename="' .
            $downloadName .
            '"'
        );

        header('Content-Length: ' . filesize($filePath));
        header('X-Content-Type-Options: nosniff');

        readfile($filePath);
        exit;
    }



    /*
    |--------------------------------------------------------------------------
    | STUDENT DASHBOARD
    |--------------------------------------------------------------------------
    */

    public function dashboard(): void
    {
        $userId = (int) $_SESSION['user_id'];

        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);

        // 1. Get student information
        $userModel = new User();
        $user = $userModel->findById($userId);

        // 2. Get active project, including supervisor name
        $projectModel = new Project();
        $project = $projectModel->getActiveByStudent($userId);

        // 3. Initialize dashboard data
        $milestones = [];
        $totalMilestones = 0;
        $completedMilestones = 0;
        $progressPercent = 0;
        $upcomingDeadlines = [];
        $recentFeedback = [];

        if ($project) {

            // 4. Get project milestones
            $stmt = $db->prepare("
    SELECT
        m.title,
        m.due_date,
        pm.status,
        m.is_mandatory
    FROM milestones m
    INNER JOIN project_milestones pm
        ON m.milestone_id = pm.milestone_id
    WHERE pm.project_id = ?
      AND m.status = 'PUBLISHED'
    ORDER BY m.due_date ASC
");

            $stmt->execute([(int) $project['project_id']]);
            $milestones = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            // 5. Calculate milestone progress
            $totalMilestones = count($milestones);

            foreach ($milestones as $milestone) {
                if ($milestone['status'] === 'COMPLETED') {
                    $completedMilestones++;
                }
            }

            $progressPercent = $totalMilestones > 0
                ? (int) round(
                    ($completedMilestones / $totalMilestones) * 100
                )
                : 0;

            // 6. Get recent supervisor feedback
            $stmt = $db->prepare("
            SELECT
                f.comment,
                f.decision,
                f.created_at,
                u.full_name AS supervisor_name
            FROM feedback f
            JOIN users u
                ON f.reviewer_id = u.user_id
            JOIN submission_versions sv
                ON f.version_id = sv.version_id
            JOIN submissions s
                ON sv.submission_id = s.submission_id
            WHERE s.project_id = ?
            ORDER BY f.created_at DESC
            LIMIT 3
        ");

            $stmt->execute([(int) $project['project_id']]);
            $recentFeedback = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }


        // 7. Get upcoming published milestones and deadlines
        $periodId = $project['period_id'] ?? null;
        $today = date('Y-m-d H:i:s');

        if ($periodId) {
            $stmt = $db->prepare("
        SELECT
            milestone_id,
            title,
            start_date,
            due_date AS due_at,
            deadline_type,
            is_mandatory
        FROM milestones
        WHERE period_id = ?
          AND status = 'PUBLISHED'
          AND due_date > ?
        ORDER BY due_date ASC
        LIMIT 3
    ");

            $stmt->execute([(int) $periodId, $today]);
            $upcomingDeadlines = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }


        // 8. Load student dashboard
        require_once __DIR__ . '/../Views/student/dashboard.php';
    }

    /**
     * Show details, presentation versions and supervisor feedback.
     */
    public function meetingDetails(): void
    {
        $this->requireSupervisorAssignment();
        $meetingId = (int) ($_GET['id'] ?? 0);
        $projectId = (int) $this->activeProject['project_id'];

        if ($meetingId <= 0) {
            http_response_code(404);
            exit('Meeting not found.');
        }

        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);

        $stmt = $db->prepare("
SELECT
    sm.*,
    mp.participant_id,
    mp.attendance_status,
    mp.participation_response,
    mp.participation_reason,
    u.full_name AS supervisor_name
            FROM meeting_participants mp
            INNER JOIN supervision_meetings sm ON sm.meeting_id = mp.meeting_id
            INNER JOIN users u ON u.user_id = sm.supervisor_id
            WHERE sm.meeting_id = ? AND mp.project_id = ?
            LIMIT 1
        ");
        $stmt->execute([$meetingId, $projectId]);
        $meeting = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$meeting) {
            http_response_code(404);
            exit('Meeting not found.');
        }

        $participantId = (int) $meeting['participant_id'];

        $stmt = $db->prepare("
    SELECT presentation_id, original_filename, file_size,
           is_late, submitted_at
    FROM meeting_presentations
    WHERE participant_id = ?
    ORDER BY submitted_at DESC
    LIMIT 1
");
        $stmt->execute([$participantId]);

        $presentation = $stmt->fetch(\PDO::FETCH_ASSOC);

        $presentations = $presentation ? [$presentation] : [];

        $stmt = $db->prepare("
            SELECT *
            FROM meeting_feedback
            WHERE participant_id = ?
            LIMIT 1
        ");
        $stmt->execute([$participantId]);
        $feedback = $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;

        // Action items are not part of the RPMS meeting workflow.
        $actionItems = [];

        $title = 'Meeting Details';
        $activePage = 'meetings';
        $csrfToken = Csrf::generateToken();
        require __DIR__ . '/../Views/student/meeting-details.php';
    }

    /**
     * Save the student's meeting participation confirmation.
     */
    public function updateMeetingParticipation(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        $meetingId = (int) ($_POST['meeting_id'] ?? 0);
        $redirect = BASE_URL . '/student/meetings/view?id=' . $meetingId;

        $this->requireSupervisorAssignment();

        // Verify CSRF token.
        if (!Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
            Session::setFlash(
                'error',
                'Your session has expired. Please try again.'
            );

            header('Location: ' . $redirect);
            exit;
        }

        if ($meetingId <= 0) {
            Session::setFlash('error', 'Invalid meeting.');
            header('Location: ' . BASE_URL . '/student/meetings');
            exit;
        }

        $response = $_POST['participation_response'] ?? '';
        $reason = trim($_POST['participation_reason'] ?? '');

        // Validate participation response.
        if (
            !in_array($response, [
                'WILL_PARTICIPATE',
                'WILL_NOT_PARTICIPATE'
            ], true)
        ) {
            Session::setFlash(
                'error',
                'Please select a valid participation response.'
            );

            header('Location: ' . $redirect);
            exit;
        }

        // A reason is mandatory when the student cannot participate.
        if ($response === 'WILL_NOT_PARTICIPATE' && $reason === '') {
            Session::setFlash(
                'error',
                'Please provide a reason for not participating.'
            );

            header('Location: ' . $redirect);
            exit;
        }

        if (mb_strlen($reason) > 2000) {
            Session::setFlash(
                'error',
                'The reason cannot exceed 2000 characters.'
            );

            header('Location: ' . $redirect);
            exit;
        }

        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);

        try {
            $db->beginTransaction();

            // Verify meeting belongs to the student's active project.
            // Lock the participant record while validating and updating.
            $stmt = $db->prepare("
            SELECT
                mp.participant_id,
                sm.status,
                sm.scheduled_at
            FROM meeting_participants mp
            INNER JOIN supervision_meetings sm
                ON sm.meeting_id = mp.meeting_id
            WHERE sm.meeting_id = ?
              AND mp.project_id = ?
            LIMIT 1
            FOR UPDATE
        ");

            $stmt->execute([
                $meetingId,
                (int) $this->activeProject['project_id']
            ]);

            $participant = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$participant) {
                throw new \RuntimeException(
                    'Meeting not found or you do not have access to it.'
                );
            }

            // Do not allow confirmation for cancelled meetings.
            if ($participant['status'] === 'CANCELLED') {
                throw new \RuntimeException(
                    'Participation confirmation is unavailable for cancelled meetings.'
                );
            }

            // Do not allow confirmation after the meeting has started.
            $scheduledTimestamp = strtotime($participant['scheduled_at']);

            if (
                $scheduledTimestamp === false ||
                $scheduledTimestamp <= time()
            ) {
                throw new \RuntimeException(
                    'Participation confirmation is unavailable for past meetings.'
                );
            }

            $participantId = (int) $participant['participant_id'];

            // A presentation is mandatory for WILL_PARTICIPATE.
            if ($response === 'WILL_PARTICIPATE') {

                $stmt = $db->prepare("
                SELECT COUNT(*)
                FROM meeting_presentations
                WHERE participant_id = ?
            ");

                $stmt->execute([$participantId]);

                $hasPresentation = (int) $stmt->fetchColumn() > 0;

                if (!$hasPresentation) {
                    throw new \RuntimeException(
                        'Please upload your presentation before confirming that you will participate.'
                    );
                }

                $reason = null;

            } else {
                $reason = trim($reason);
            }

            // Save participation confirmation.
            $stmt = $db->prepare("
            UPDATE meeting_participants
            SET
                participation_response = ?,
                participation_reason = ?
            WHERE participant_id = ?
              AND project_id = ?
        ");

            $stmt->execute([
                $response,
                $reason,
                $participantId,
                (int) $this->activeProject['project_id']
            ]);

            $db->commit();

            Session::setFlash(
                'success',
                'Your meeting participation confirmation has been saved successfully.'
            );

        } catch (\Throwable $e) {

            if ($db->inTransaction()) {
                $db->rollBack();
            }

            error_log(
                'Meeting participation update error: ' . $e->getMessage()
            );

            Session::setFlash(
                'error',
                $e instanceof \RuntimeException
                ? $e->getMessage()
                : 'Unable to save your participation confirmation. Please try again.'
            );
        }

        header('Location: ' . $redirect);
        exit;
    }

    /**
     * Upload a versioned presentation for a meeting.
     */
    public function uploadMeetingPresentation(): void
    {
        $this->requireSupervisorAssignment();
        $meetingId = (int) ($_POST['meeting_id'] ?? 0);
        $redirect = BASE_URL . '/student/meetings/view?id=' . $meetingId;

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/student/meetings');
            exit;
        }

        if (!Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
            Session::setFlash('error', 'Your session has expired. Please try again.');
            header('Location: ' . $redirect);
            exit;
        }

        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);
        $stmt = $db->prepare("
            SELECT mp.participant_id, sm.presentation_due_at, sm.status
            FROM meeting_participants mp
            INNER JOIN supervision_meetings sm ON sm.meeting_id = mp.meeting_id
            WHERE sm.meeting_id = ? AND mp.project_id = ?
            LIMIT 1
        ");
        $stmt->execute([$meetingId, (int) $this->activeProject['project_id']]);
        $participant = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$participant || $participant['status'] === 'CANCELLED') {
            Session::setFlash('error', 'This meeting is unavailable for presentation uploads.');
            header('Location: ' . BASE_URL . '/student/meetings');
            exit;
        }

        $upload = $_FILES['presentation'] ?? null;
        $allowed = [
            'pdf' => ['application/pdf'],
            'pptx' => ['application/vnd.openxmlformats-officedocument.presentationml.presentation', 'application/zip'],
            'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip']
        ];

        if (
            !$upload ||
            ($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK ||
            empty($upload['tmp_name']) ||
            !is_uploaded_file($upload['tmp_name']) ||
            (int) $upload['size'] <= 0 ||
            (int) $upload['size'] > 10 * 1024 * 1024
        ) {
            Session::setFlash('error', 'Choose a valid PDF, PPTX or DOCX file up to 10 MB.');
            header('Location: ' . $redirect);
            exit;
        }

        $extension = strtolower(pathinfo($upload['name'], PATHINFO_EXTENSION));
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($upload['tmp_name']);

        if (!isset($allowed[$extension]) || !in_array($mimeType, $allowed[$extension], true)) {
            Session::setFlash('error', 'The file must be a valid PDF, PPTX or DOCX document.');
            header('Location: ' . $redirect);
            exit;
        }

        $projectRoot = dirname(__DIR__, 2);
        $directory = $projectRoot . DIRECTORY_SEPARATOR . 'storage'
            . DIRECTORY_SEPARATOR . 'meeting-presentations';

        if (!is_dir($directory) && !mkdir($directory, 0750, true) && !is_dir($directory)) {
            Session::setFlash('error', 'Unable to prepare secure file storage.');
            header('Location: ' . $redirect);
            exit;
        }

        $storedFilename = bin2hex(random_bytes(16)) . '.' . $extension;
        $destination = $directory . DIRECTORY_SEPARATOR . $storedFilename;

        if (!move_uploaded_file($upload['tmp_name'], $destination)) {
            Session::setFlash('error', 'Unable to save the uploaded file.');
            header('Location: ' . $redirect);
            exit;
        }

        try {
            $db->beginTransaction();
            $stmt = $db->prepare("
                SELECT COALESCE(MAX(version_no), 0) + 1
                FROM meeting_presentations
                WHERE participant_id = ?
                FOR UPDATE
            ");
            $stmt->execute([(int) $participant['participant_id']]);
            $version = (int) $stmt->fetchColumn();

            $isLate = strtotime($participant['presentation_due_at']) < time() ? 1 : 0;
            $stmt = $db->prepare("
                INSERT INTO meeting_presentations
                    (participant_id, version_no, original_filename, stored_filename,
                     file_path, mime_type, file_size, is_late)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                (int) $participant['participant_id'],
                $version,
                basename($upload['name']),
                $storedFilename,
                'storage/meeting-presentations/' . $storedFilename,
                $mimeType,
                (int) $upload['size'],
                $isLate
            ]);
            $db->commit();
            Session::setFlash('success', 'Presentation uploaded successfully (version ' . $version . ').');
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            if (is_file($destination)) {
                @unlink($destination);
            }
            error_log('Student meeting presentation upload: ' . $e->getMessage());
            Session::setFlash('error', 'The presentation could not be saved. Please try again.');
        }

        header('Location: ' . $redirect);
        exit;
    }

    /**
     * Download only a presentation belonging to the current student's project.
     */
    public function downloadMeetingPresentation(): void
    {
        $this->requireSupervisorAssignment();
        $presentationId = (int) ($_GET['id'] ?? 0);

        if ($presentationId <= 0) {
            http_response_code(404);
            exit('Presentation not found.');
        }

        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);
        $stmt = $db->prepare("
            SELECT mpr.file_path, mpr.original_filename
            FROM meeting_presentations mpr
            INNER JOIN meeting_participants mp ON mp.participant_id = mpr.participant_id
            WHERE mpr.presentation_id = ? AND mp.project_id = ?
            LIMIT 1
        ");
        $stmt->execute([$presentationId, (int) $this->activeProject['project_id']]);
        $file = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$file || empty($file['file_path'])) {
            http_response_code(404);
            exit('Presentation not found.');
        }

        $root = dirname(__DIR__, 2);
        $storage = realpath($root . DIRECTORY_SEPARATOR . 'storage'
            . DIRECTORY_SEPARATOR . 'meeting-presentations');
        $path = realpath($root . DIRECTORY_SEPARATOR . $file['file_path']);

        if (
            !$storage || !$path ||
            strpos($path, $storage . DIRECTORY_SEPARATOR) !== 0 ||
            !is_file($path) || !is_readable($path)
        ) {
            http_response_code(404);
            exit('File not found.');
        }

        $name = str_replace(["\r", "\n", '"'], '', basename($file['original_filename']));
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $name . '"');
        header('Content-Length: ' . filesize($path));
        header('X-Content-Type-Options: nosniff');
        readfile($path);
        exit;
    }



    /**
     * Delete the student's current meeting presentation.
     */
    public function deleteMeetingPresentation(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        $this->requireSupervisorAssignment();

        $meetingId = (int) ($_POST['meeting_id'] ?? 0);
        $redirect = BASE_URL . '/student/meetings/view?id=' . $meetingId;

        if ($meetingId <= 0) {
            Session::setFlash('error', 'Invalid meeting.');
            header('Location: ' . BASE_URL . '/student/meetings');
            exit;
        }

        if (!Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
            Session::setFlash('error', 'Your session has expired. Please try again.');
            header('Location: ' . $redirect);
            exit;
        }

        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);

        $projectRoot = dirname(__DIR__, 2);
        $filePath = null;

        try {
            $db->beginTransaction();

            // Verify that the presentation belongs to this student's project.
            $stmt = $db->prepare("
            SELECT
                mp.participant_id,
                mpr.presentation_id,
                mpr.file_path
            FROM meeting_participants mp
            INNER JOIN meeting_presentations mpr
                ON mpr.participant_id = mp.participant_id
            WHERE mp.meeting_id = ?
              AND mp.project_id = ?
            LIMIT 1
            FOR UPDATE
        ");

            $stmt->execute([
                $meetingId,
                (int) $this->activeProject['project_id']
            ]);

            $presentation = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$presentation) {
                throw new \RuntimeException(
                    'Presentation not found.'
                );
            }

            // Resolve and validate the physical file path.
            $storageRoot = realpath(
                $projectRoot . DIRECTORY_SEPARATOR .
                'storage' . DIRECTORY_SEPARATOR .
                'meeting-presentations'
            );

            $filePath = realpath(
                $projectRoot . DIRECTORY_SEPARATOR .
                $presentation['file_path']
            );

            if (
                !$storageRoot ||
                !$filePath ||
                strpos(
                    $filePath,
                    $storageRoot . DIRECTORY_SEPARATOR
                ) !== 0 ||
                !is_file($filePath)
            ) {
                throw new \RuntimeException(
                    'The presentation file could not be located safely.'
                );
            }

            // Delete the presentation record.
            $stmt = $db->prepare("
            DELETE FROM meeting_presentations
            WHERE presentation_id = ?
        ");

            $stmt->execute([
                (int) $presentation['presentation_id']
            ]);

            // Reset participation confirmation if presentation was required.
            $stmt = $db->prepare("
            UPDATE meeting_participants
            SET
                participation_response = NULL,
                participation_reason = NULL
            WHERE participant_id = ?
              AND participation_response = 'WILL_PARTICIPATE'
        ");

            $stmt->execute([
                (int) $presentation['participant_id']
            ]);

            $db->commit();

            // Delete the physical file after the database transaction.
            if (is_file($filePath) && !@unlink($filePath)) {
                error_log(
                    'Unable to delete meeting presentation file: ' . $filePath
                );
            }

            Session::setFlash(
                'success',
                'Presentation removed successfully. You can upload a replacement.'
            );

        } catch (\Throwable $e) {

            if ($db->inTransaction()) {
                $db->rollBack();
            }

            error_log(
                'Meeting presentation deletion error: ' . $e->getMessage()
            );

            Session::setFlash(
                'error',
                $e instanceof \RuntimeException
                ? $e->getMessage()
                : 'Unable to remove the presentation. Please try again.'
            );
        }

        header('Location: ' . $redirect);
        exit;
    }


}
