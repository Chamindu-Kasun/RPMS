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

    public function inviteForm()
    {
        $userId = (int) $_SESSION['user_id'];

        $projectModel = new Project();
        $project = $projectModel->getActiveByStudent($userId);

        // HANDLE INVITATION POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
                Session::setFlash('error', 'Invalid session.');

                header('Location: ' . BASE_URL . '/student/supervisor');
                exit;
            }

            if (!$project) {
                Session::setFlash(
                    'error',
                    'You must create a project first.'
                );

                header('Location: ' . BASE_URL . '/student/project');
                exit;
            }

            if ($project['supervisor_id'] !== null) {
                Session::setFlash(
                    'error',
                    'You already have a supervisor.'
                );

                header('Location: ' . BASE_URL . '/student/project');
                exit;
            }

            $supervisorId = (int) ($_POST['supervisor_id'] ?? 0);

            $inviteModel = new Invitation();

            if ($inviteModel->hasPendingInvitation($project['project_id'])) {
                Session::setFlash(
                    'error',
                    'You already have a pending invitation.'
                );

                header('Location: ' . BASE_URL . '/student/dashboard');
                exit;
            }

            if ($inviteModel->create($project['project_id'], $supervisorId)) {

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

        // SHOW INVITATION FORM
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

    public function meetings()
    {
        $this->requireSupervisorAssignment();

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
}
