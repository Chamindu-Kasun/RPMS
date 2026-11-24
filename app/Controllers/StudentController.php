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
        if (!Auth::check() || $_SESSION['role'] !== 'STUDENT') {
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

    // Check if the project has a supervisor assigned.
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
        $userId = (int) $_SESSION['user_id'];

        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);

        $stmt = $db->prepare("
            SELECT *
            FROM deadlines
            WHERE status = 'PUBLISHED'
            ORDER BY due_at ASC
        ");

        $stmt->execute();

        $deadlines = $stmt->fetchAll();

        require_once __DIR__ . '/../Views/student/deadlines.php';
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
    | LITERATURE REVIEW - DRAFT PAGE
    |--------------------------------------------------------------------------
    */

    public function literatureReview()
{
    $userId = (int) $_SESSION['user_id'];

    // Get active project.
    $projectModel = new Project();
    $project = $projectModel->getActiveByStudent($userId);

    if (!$project) {
        Session::setFlash(
            'error',
            'Please create your research project first.'
        );

        header('Location: ' . BASE_URL . '/student/project');
        exit;
    }

    $this->requireSupervisorAssignment();

    // Get Literature Review data.
    $submissionModel = new Submission();

    $projectId = (int) $project['project_id'];
    $periodId = (int) $project['period_id'];

    $data = $submissionModel->getLiteratureReviewData(
        $projectId,
        $userId,
        $periodId
    );

    // Variables required by the view.
    $deadline = $data['deadline'] ?? null;
    $submission = $data['submission'] ?? null;
    $draftVersion = $data['draftVersion'] ?? null;
    $latestVersion = $data['latestVersion'] ?? null;
    $latestSubmittedVersion = $data['latestSubmittedVersion'] ?? null;
    $versions = $data['versions'] ?? [];
    $feedback = $data['feedback'] ?? [];
    $academicYear = $data['academicYear'] ?? null;

    $csrfToken = Csrf::generateToken();

    require_once __DIR__ . '/../Views/student/reports/literature-review-draft.php';
}

    /*
    |--------------------------------------------------------------------------
    | LITERATURE REVIEW - SAVE DRAFT / SUBMIT FOR REVIEW
    |--------------------------------------------------------------------------
    */

    public function literatureReviewSubmit()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/student/reports/literature-review');
            exit;
        }

        $userId = (int) $_SESSION['user_id'];

        // CSRF diagnostic
        $submittedToken = $_POST['csrf_token'] ?? '';

        // Verify CSRF
        if (!Csrf::verifyToken($submittedToken)) {

            error_log('LITERATURE REVIEW CSRF VERIFICATION FAILED');

            Session::setFlash(
                'error',
                'Your session has expired. Please try again.'
            );

            header('Location: ' . BASE_URL . '/student/reports/literature-review');
            exit;
        }

        // Get active project.
        $projectModel = new Project();
        $project = $projectModel->getActiveByStudent($userId);

        if (!$project) {
            Session::setFlash('error', 'Research project not found.');

            header('Location: ' . BASE_URL . '/student/project');
            exit;
        }

        $this->requireSupervisorAssignment();

        $submissionModel = new Submission();

        // Get existing submission information.
        $data = $submissionModel->getLiteratureReviewData(
            (int) $project['project_id'],
            $userId,
            (int) $project['period_id']
        );

        $deadline = $data['deadline'] ?? null;
        $submission = $data['submission'] ?? null;
        $draftVersion = $data['draftVersion'] ?? null;

        if (!$deadline) {
            Session::setFlash(
                'error',
                'Literature Review deadline has not been configured.'
            );

            header('Location: ' . BASE_URL . '/student/reports/literature-review');
            exit;
        }

        // Check submission status.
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
                'This Literature Review submission cannot be modified.'
            );

            header('Location: ' . BASE_URL . '/student/reports/literature-review');
            exit;
        }

        // Get form values.
        $action = $_POST['action'] ?? 'draft';

        $title = trim($_POST['title'] ?? '');
        $summary = trim($_POST['summary'] ?? '');
        $changeNotes = trim($_POST['change_notes'] ?? '');

        if (!in_array($action, ['draft', 'submit'], true)) {
            Session::setFlash('error', 'Invalid submission action.');

            header('Location: ' . BASE_URL . '/student/reports/literature-review');
            exit;
        }

        // Validate title.
        if ($title === '' || mb_strlen($title) > 200) {
            Session::setFlash(
                'error',
                'Document title is required and must not exceed 200 characters.'
            );

            header('Location: ' . BASE_URL . '/student/reports/literature-review');
            exit;
        }

        // Validate summary.
        if ($summary === '') {
            Session::setFlash(
                'error',
                'Please provide a summary or abstract.'
            );

            header('Location: ' . BASE_URL . '/student/reports/literature-review');
            exit;
        }

        // Validate change notes.
        if (mb_strlen($changeNotes) > 1000) {
            Session::setFlash(
                'error',
                'Notes must not exceed 1000 characters.'
            );

            header('Location: ' . BASE_URL . '/student/reports/literature-review');
            exit;
        }

        // Official submission requires a published deadline.
        if (
            $action === 'submit' &&
            $deadline['status'] !== 'PUBLISHED'
        ) {
            Session::setFlash(
                'error',
                'The Literature Review submission deadline has not been published yet.'
            );

            header('Location: ' . BASE_URL . '/student/reports/literature-review');
            exit;
        }

        $uploadedFile = null;

        try {

            // Upload is optional when saving a draft.
            $uploadedFile = $this->uploadLiteratureReviewFile();

            if ($action === 'draft') {

                $saved = $submissionModel->saveLiteratureReviewDraft(
                    (int) $project['project_id'],
                    (int) $deadline['deadline_id'],
                    $title,
                    $summary,
                    $changeNotes,
                    $uploadedFile
                );

                if (!$saved) {
                    throw new \RuntimeException(
                        'Unable to save the Literature Review draft.'
                    );
                }

                Session::setFlash(
                    'success',
                    'Literature Review draft saved successfully.'
                );
            } else {

                // Official submission requires an uploaded or previously saved file.
                if (
                    !$uploadedFile &&
                    empty($draftVersion['file_path'])
                ) {
                    throw new \RuntimeException(
                        'Please upload your Literature Review document before submitting it for review.'
                    );
                }

                $effectiveDueAt = $deadline['effective_due_at']
                    ?? $deadline['due_at'];

                $submitted = $submissionModel->submitLiteratureReview(
                    (int) $project['project_id'],
                    (int) $deadline['deadline_id'],
                    $title,
                    $summary,
                    $changeNotes,
                    $uploadedFile,
                    $effectiveDueAt
                );

                if (!$submitted) {
                    throw new \RuntimeException(
                        'Unable to submit the Literature Review for review.'
                    );
                }

                Session::setFlash(
                    'success',
                    'Literature Review submitted successfully for supervisor review.'
                );
            }
        } catch (\Throwable $e) {

            // Remove newly uploaded file if the database operation failed.
            if (
                $uploadedFile &&
                !empty($uploadedFile['file_path'])
            ) {
                $filePath = dirname(__DIR__, 2)
                    . '/' . $uploadedFile['file_path'];

                if (is_file($filePath)) {
                    @unlink($filePath);
                }
            }

            error_log(
                'Literature Review submission error: ' . $e->getMessage()
            );

            Session::setFlash('error', $e->getMessage());
        }

        header('Location: ' . BASE_URL . '/student/reports/literature-review');
        exit;
    }

    /*
    |--------------------------------------------------------------------------
    | LITERATURE REVIEW - FILE UPLOAD HELPER
    |--------------------------------------------------------------------------
    */

    private function uploadLiteratureReviewFile(): ?array
    {
        if (!isset($_FILES['document'])) {
            return null;
        }

        $upload = $_FILES['document'];

        if ($upload['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($upload['error'] !== UPLOAD_ERR_OK) {
            throw new \RuntimeException('The document upload failed.');
        }

        if (!is_uploaded_file($upload['tmp_name'])) {
            throw new \RuntimeException('Invalid uploaded document.');
        }

        if ($upload['size'] > 10 * 1024 * 1024) {
            throw new \RuntimeException(
                'Document size must not exceed 10 MB.'
            );
        }

        $extension = strtolower(
            pathinfo($upload['name'], PATHINFO_EXTENSION)
        );

        if (!in_array($extension, ['pdf', 'docx'], true)) {
            throw new \RuntimeException(
                'Only PDF and DOCX documents are allowed.'
            );
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($upload['tmp_name']);

        $allowedMimeTypes = [
            'pdf' => [
                'application/pdf'
            ],
            'docx' => [
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'application/zip'
            ]
        ];

        if (!in_array($mimeType, $allowedMimeTypes[$extension], true)) {
            throw new \RuntimeException(
                'Invalid document file format.'
            );
        }

        // Project root directory.
        $projectRoot = dirname(__DIR__, 2);

        // Store outside public directory.
        $uploadDirectory = $projectRoot . '/storage/submissions';

        if (
            !is_dir($uploadDirectory) &&
            !mkdir($uploadDirectory, 0750, true) &&
            !is_dir($uploadDirectory)
        ) {
            throw new \RuntimeException(
                'Unable to create the document storage directory.'
            );
        }

        $fileName = bin2hex(random_bytes(16)) . '.' . $extension;

        $destination = $uploadDirectory . '/' . $fileName;

        if (!move_uploaded_file($upload['tmp_name'], $destination)) {
            throw new \RuntimeException(
                'Unable to save the uploaded document.'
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
    | LITERATURE REVIEW - FINAL SUBMISSION PAGE
    |--------------------------------------------------------------------------
    */

    public function literatureReviewFinal()
    {
        $userId = (int) $_SESSION['user_id'];

        $projectModel = new Project();
        $project = $projectModel->getActiveByStudent($userId);

        if (!$project) {
            Session::setFlash(
                'error',
                'Please create your research project first.'
            );

            header('Location: ' . BASE_URL . '/student/project');
            exit;
        }

        $this->requireSupervisorAssignment();

        $submissionModel = new Submission();

        $data = $submissionModel->getLiteratureReviewData(
            (int) $project['project_id'],
            $userId,
            (int) $project['period_id']
        );

        $deadline = $data['deadline'] ?? null;
        $submission = $data['submission'] ?? null;
        $draftVersion = $data['draftVersion'] ?? null;
        $versions = $data['versions'] ?? [];
        $feedback = $data['feedback'] ?? [];
        $academicYear = $data['academicYear'] ?? null;

        // Require supervisor approval before final submission.
        if (!$submission || $submission['status'] !== 'APPROVED') {
            Session::setFlash(
                'error',
                'Your Literature Review draft must be approved by your supervisor before final submission.'
            );

            header('Location: ' . BASE_URL . '/student/reports/literature-review');
            exit;
        }

        $csrfToken = Csrf::generateToken();

        require_once __DIR__ . '/../Views/student/reports/literature-review-final.php';
    }

    /*
    |--------------------------------------------------------------------------
    | LITERATURE REVIEW - FINAL SUBMISSION POST
    |--------------------------------------------------------------------------
    |
    | The separate final-submission database operation is not implemented
    | in Submission.php yet. This method prevents an incomplete upload
    | from being mistaken for a successful submission.
    |
    */

    public function literatureReviewFinalSubmit()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/student/dashboard');
            exit;
        }

        if (!Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
            Session::setFlash(
                'error',
                'Your session has expired. Please try again.'
            );

            header('Location: ' . BASE_URL . '/student/reports/literature-review-final');
            exit;
        }

        $this->requireSupervisorAssignment();

        Session::setFlash(
            'error',
            'Final submission has not been connected to the database yet.'
        );

        header('Location: ' . BASE_URL . '/student/reports/literature-review-final');
        exit;
    }
}
