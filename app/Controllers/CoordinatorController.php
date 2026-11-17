<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Session;
use App\Core\Csrf;

class CoordinatorController
{
    private $db;

    public function __construct()
    {
        if (!Auth::check() || $_SESSION['role'] !== 'COORDINATOR') {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        // Setup DB connection once for all methods
        $config = require __DIR__ . '/../../config/config.php';
        $this->db = \App\Core\Database::connection($config['db']);
    }

    public function dashboard()
    {
        // 1. Get all projects
        $stmt = $this->db->query("
            SELECT p.*, s.full_name as student_name, sup.full_name as supervisor_name 
            FROM projects p 
            JOIN users s ON p.student_id = s.user_id 
            LEFT JOIN users sup ON p.supervisor_id = sup.user_id 
            WHERE p.is_deleted = 0
            ORDER BY p.created_at DESC
        ");
        $allProjects = $stmt->fetchAll();

        // 2. Calculate counters
        $totalProjects = count($allProjects);
        $studentsWithoutSupervisor = 0;
        $pendingInvitations = 0;
        $pendingReviews = 0;
        $completedProjects = 0;

        foreach ($allProjects as $p) {
            if ($p['supervisor_id'] === null && $p['status'] !== 'AWAITING_SUPERVISOR') $studentsWithoutSupervisor++;
            if ($p['status'] === 'AWAITING_SUPERVISOR') $pendingInvitations++;
            if ($p['status'] === 'PROPOSAL_SUBMITTED') $pendingReviews++;
            if ($p['status'] === 'COMPLETED') $completedProjects++;
        }

        require_once __DIR__ . '/../Views/coordinator/dashboard.php';
    }

    public function projects()
    {
        // 1. Build the base query
        $sql = "
            SELECT p.*, s.full_name as student_name, sup.full_name as supervisor_name 
            FROM projects p 
            JOIN users s ON p.student_id = s.user_id 
            LEFT JOIN users sup ON p.supervisor_id = sup.user_id 
            WHERE p.is_deleted = 0
        ";
        $params = [];

        // 2. Apply Filters
        if (!empty($_GET['status'])) {
            $sql .= " AND p.status = ?";
            $params[] = $_GET['status'];
        }

        if (!empty($_GET['q'])) {
            $sql .= " AND (p.title LIKE ? OR s.full_name LIKE ? OR s.registration_no LIKE ?)";
            $searchTerm = '%' . $_GET['q'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        if (isset($_GET['supervisor_id']) && $_GET['supervisor_id'] === 'none') {
            $sql .= " AND p.supervisor_id IS NULL";
        } elseif (!empty($_GET['supervisor_id'])) {
            $sql .= " AND p.supervisor_id = ?";
            $params[] = $_GET['supervisor_id'];
        }

        // 3. Order
        $sql .= " ORDER BY p.created_at DESC";

        // 4. Execute
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $projects = $stmt->fetchAll();

        // 5. Fetch supervisors for the filter dropdown
        $stmtSup = $this->db->query("SELECT user_id, full_name FROM users WHERE role = 'SUPERVISOR' AND is_active = 1 ORDER BY full_name");
        $supervisors = $stmtSup->fetchAll();

        require_once __DIR__ . '/../Views/coordinator/projects.php';
    }

    public function projectDetail()
    {
        $projectId = (int)($_GET['id'] ?? 0);

        if (!$projectId) {
            header('Location: ' . BASE_URL . '/coordinator/projects');
            exit;
        }

        // 1. Fetch project details
        $stmt = $this->db->prepare("
            SELECT p.*, 
                   s.full_name as student_name, s.registration_no as student_reg,
                   sup.full_name as supervisor_name
            FROM projects p
            JOIN users s ON p.student_id = s.user_id
            LEFT JOIN users sup ON p.supervisor_id = sup.user_id
            WHERE p.project_id = ? AND p.is_deleted = 0
        ");
        $stmt->execute([$projectId]);
        $project = $stmt->fetch();

        if (!$project) {
            header('Location: ' . BASE_URL . '/coordinator/projects');
            exit;
        }

        // 2. Fetch milestones for this project
        $stmt = $this->db->prepare("
            SELECT m.title, m.due_date, m.is_mandatory, m.evaluator, pm.status 
            FROM project_milestones pm
            JOIN milestones m ON pm.milestone_id = m.milestone_id
            WHERE pm.project_id = ?
            ORDER BY m.due_date ASC
        ");
        $stmt->execute([$projectId]);
        $milestones = $stmt->fetchAll();

        // 3. Fetch invitation history
        $stmt = $this->db->prepare("
            SELECT i.*, u.full_name as supervisor_name 
            FROM supervisor_invitations i
            JOIN users u ON i.supervisor_id = u.user_id
            WHERE i.project_id = ?
            ORDER BY i.sent_at DESC
        ");
        $stmt->execute([$projectId]);
        $invitations = $stmt->fetchAll();

        // 4. Load the view
        require_once __DIR__ . '/../Views/coordinator/project-detail.php';
    }

    public function users()
    {
        // --- HANDLE FORM SUBMISSIONS ---
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!\App\Core\Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
                \App\Core\Session::setFlash('error', 'Invalid session.');
                header('Location: ' . BASE_URL . '/coordinator/users');
                exit;
            }

            $action = $_POST['action'] ?? 'create';
            $userId = (int)($_POST['user_id'] ?? 0);

            // ============================================
            // DEACTIVATE (Soft Delete)
            // ============================================
            if ($action === 'deactivate' && $userId > 0) {
                // Prevent deactivating yourself
                if ($userId === $_SESSION['user_id']) {
                    \App\Core\Session::setFlash('error', 'You cannot deactivate your own account.');
                    header('Location: ' . BASE_URL . '/coordinator/users');
                    exit;
                }

                $stmt = $this->db->prepare("UPDATE users SET is_active = 0 WHERE user_id = ?");
                $stmt->execute([$userId]);
                \App\Core\Session::setFlash('success', 'User deactivated. They can no longer log in.');
                header('Location: ' . BASE_URL . '/coordinator/users');
                exit;
            }

            // ============================================
            // REACTIVATE
            // ============================================
            if ($action === 'reactivate' && $userId > 0) {
                $stmt = $this->db->prepare("UPDATE users SET is_active = 1 WHERE user_id = ?");
                $stmt->execute([$userId]);
                \App\Core\Session::setFlash('success', 'User reactivated.');
                header('Location: ' . BASE_URL . '/coordinator/users');
                exit;
            }

            // ============================================
            // EDIT (Update an existing user)
            // ============================================
            if ($action === 'edit' && $userId > 0) {
                $fullName = trim($_POST['full_name'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $role = $_POST['role'] ?? '';
                $regNo = trim($_POST['registration_no'] ?? '');
                $department = $_POST['department'] ?? '';
                $password = $_POST['temporary_password'] ?? '';
                $isEligible = isset($_POST['is_eligible']) ? 1 : 0;
                $isActive = isset($_POST['is_active']) ? 1 : 0;

                // Build the update query (only change password if provided)
                $sql = "UPDATE users SET full_name = ?, email = ?, role = ?, registration_no = ?, department = ?, is_eligible = ?, is_active = ?";
                $params = [$fullName, $email, $role, $regNo, $department, $isEligible, $isActive];

                if (!empty($password)) {
                    $sql .= ", password_hash = ?";
                    $params[] = password_hash($password, PASSWORD_BCRYPT);
                }

                $sql .= " WHERE user_id = ?";
                $params[] = $userId;

                try {
                    $stmt = $this->db->prepare($sql);
                    $stmt->execute($params);
                    \App\Core\Session::setFlash('success', 'User updated successfully.');
                } catch (\PDOException $e) {
                    \App\Core\Session::setFlash('error', 'Update failed. Email or Registration No might be duplicated.');
                }
                header('Location: ' . BASE_URL . '/coordinator/users');
                exit;
            }

            // ============================================
            // CREATE (New user)
            // ============================================
            $fullName = trim($_POST['full_name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $role = $_POST['role'] ?? '';
            $regNo = trim($_POST['registration_no'] ?? '');
            $department = $_POST['department'] ?? '';
            $password = $_POST['temporary_password'] ?? '';
            $isEligible = isset($_POST['is_eligible']) ? 1 : 0;
            $isActive = isset($_POST['is_active']) ? 1 : 0;

            if (empty($fullName) || empty($email) || empty($role) || empty($regNo) || empty($department) || empty($password)) {
                \App\Core\Session::setFlash('error', 'All required fields must be filled.');
                header('Location: ' . BASE_URL . '/coordinator/users');
                exit;
            }

            $passwordHash = password_hash($password, PASSWORD_BCRYPT);

            try {
                $stmt = $this->db->prepare("
                    INSERT INTO users (full_name, email, password_hash, role, registration_no, department, is_eligible, is_active) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$fullName, $email, $passwordHash, $role, $regNo, $department, $isEligible, $isActive]);
                \App\Core\Session::setFlash('success', 'User account created successfully!');
            } catch (\PDOException $e) {
                \App\Core\Session::setFlash('error', 'Failed to create user. Email or Registration No already exists.');
            }
            header('Location: ' . BASE_URL . '/coordinator/users');
            exit;
        }

        // --- SHOW THE PAGE ---
        $stmt = $this->db->query("SELECT * FROM users ORDER BY role, full_name");
        $users = $stmt->fetchAll();

        require_once __DIR__ . '/../Views/coordinator/users.php';
    }

    public function researchPeriod()
    {
        // --- HANDLE FORM SUBMISSIONS ---
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!\App\Core\Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
                \App\Core\Session::setFlash('error', 'Invalid session.');
                header('Location: ' . BASE_URL . '/coordinator/research-period');
                exit;
            }

            $action = $_POST['action'] ?? 'create';
            $periodId = (int)($_POST['period_id'] ?? 0);
            $name = trim($_POST['name'] ?? '');
            $startDate = $_POST['start_date'] ?? '';
            $endDate = $_POST['end_date'] ?? '';
            $isActive = isset($_POST['is_active']) ? 1 : 0;

            if (empty($name) || empty($startDate) || empty($endDate)) {
                \App\Core\Session::setFlash('error', 'All fields are required.');
                header('Location: ' . BASE_URL . '/coordinator/research-period');
                exit;
            }

            if (strtotime($endDate) <= strtotime($startDate)) {
                \App\Core\Session::setFlash('error', 'End date must be after the start date.');
                header('Location: ' . BASE_URL . '/coordinator/research-period');
                exit;
            }

            // If activating this period, deactivate all others first
            // (The DB has a UNIQUE key on active_key, so we must do this in a transaction)
            $this->db->beginTransaction();
            try {
                if ($isActive) {
                    $this->db->exec("UPDATE research_periods SET is_active = 0");
                }

                if ($action === 'edit' && $periodId > 0) {
                    $stmt = $this->db->prepare("
                        UPDATE research_periods 
                        SET name = ?, start_date = ?, end_date = ?, is_active = ? 
                        WHERE period_id = ?
                    ");
                    $stmt->execute([$name, $startDate, $endDate, $isActive, $periodId]);
                    \App\Core\Session::setFlash('success', 'Research period updated.');
                } else {
                    $stmt = $this->db->prepare("
                        INSERT INTO research_periods (name, start_date, end_date, is_active) 
                        VALUES (?, ?, ?, ?)
                    ");
                    $stmt->execute([$name, $startDate, $endDate, $isActive]);
                    \App\Core\Session::setFlash('success', 'Research period created.');
                }

                $this->db->commit();
            } catch (\PDOException $e) {
                $this->db->rollBack();
                \App\Core\Session::setFlash('error', 'Failed to save research period. Name might be duplicated.');
            }

            header('Location: ' . BASE_URL . '/coordinator/research-period');
            exit;
        }

        // --- FETCH DATA FOR THE VIEW ---
        $stmt = $this->db->query("SELECT * FROM research_periods ORDER BY start_date DESC");
        $periods = $stmt->fetchAll();

        // Find the active period
        $activePeriod = null;
        foreach ($periods as $p) {
            if ($p['is_active']) {
                $activePeriod = $p;
                break;
            }
        }

        // Count related items for the active period
        $stats = [
            'deadlines' => 0,
            'milestones' => 0,
            'students' => 0,
            'projects' => 0,
        ];

        if ($activePeriod) {
            $periodId = $activePeriod['period_id'];

            $stmt = $this->db->prepare("SELECT COUNT(*) FROM deadlines WHERE period_id = ?");
            $stmt->execute([$periodId]);
            $stats['deadlines'] = $stmt->fetchColumn();

            $stmt = $this->db->prepare("SELECT COUNT(*) FROM milestones WHERE period_id = ?");
            $stmt->execute([$periodId]);
            $stats['milestones'] = $stmt->fetchColumn();

            $stmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE role = 'STUDENT' AND is_eligible = 1");
            $stmt->execute();
            $stats['students'] = $stmt->fetchColumn();

            $stmt = $this->db->prepare("SELECT COUNT(*) FROM projects WHERE period_id = ? AND is_deleted = 0");
            $stmt->execute([$periodId]);
            $stats['projects'] = $stmt->fetchColumn();
        }

        require_once __DIR__ . '/../Views/coordinator/research-period.php';
    }

    public function deadlines()
    {
        // --- HANDLE FORM SUBMISSIONS ---
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!\App\Core\Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
                \App\Core\Session::setFlash('error', 'Invalid session.');
                header('Location: ' . BASE_URL . '/coordinator/deadlines');
                exit;
            }

            $action = $_POST['action'] ?? 'create';

            // ============================================
            // TOGGLE PUBLISH STATUS
            // ============================================
            if ($action === 'toggle_status') {
                $deadlineId = (int)($_POST['deadline_id'] ?? 0);
                $newStatus = $_POST['status'] ?? 'DRAFT';

                $stmt = $this->db->prepare("UPDATE deadlines SET status = ? WHERE deadline_id = ?");
                $stmt->execute([$newStatus, $deadlineId]);

                \App\Core\Session::setFlash('success', 'Deadline status updated.');
                header('Location: ' . BASE_URL . '/coordinator/deadlines');
                exit;
            }

            // ============================================
            // CREATE OR EDIT
            // ============================================
            $deadlineId = (int)($_POST['deadline_id'] ?? 0);
            $stage = $_POST['stage'] ?? '';
            $title = trim($_POST['title'] ?? '');
            $dueDate = $_POST['due_date'] ?? '';
            $dueTime = $_POST['due_time'] ?? '23:59';
            $description = trim($_POST['description'] ?? '');
            $deadlineType = $_POST['deadline_type'] ?? 'SOFT';
            $status = $_POST['status'] ?? 'DRAFT';

            // Combine date and time
            $dueAt = $dueDate . ' ' . $dueTime . ':00';

            $activePeriodStmt = $this->db->query("SELECT period_id FROM research_periods WHERE is_active = 1 LIMIT 1");
            $periodId = $activePeriodStmt->fetchColumn();

            if (empty($title) || empty($dueDate) || empty($stage) || !$periodId) {
                \App\Core\Session::setFlash('error', 'Title, stage, and due date are required, and a research period must be active.');
                header('Location: ' . BASE_URL . '/coordinator/deadlines');
                exit;
            }

            if ($action === 'edit' && $deadlineId > 0) {
                $stmt = $this->db->prepare("
                    UPDATE deadlines 
                    SET stage = ?, title = ?, due_at = ?, description = ?, deadline_type = ?, status = ?
                    WHERE deadline_id = ?
                ");
                $stmt->execute([$stage, $title, $dueAt, $description, $deadlineType, $status, $deadlineId]);
                \App\Core\Session::setFlash('success', 'Deadline updated.');
            } else {
                $stmt = $this->db->prepare("
                    INSERT INTO deadlines (period_id, stage, title, due_at, description, deadline_type, status, created_by) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$periodId, $stage, $title, $dueAt, $description, $deadlineType, $status, $_SESSION['user_id']]);
                \App\Core\Session::setFlash('success', 'Deadline created.');
            }

            header('Location: ' . BASE_URL . '/coordinator/deadlines');
            exit;
        }

        // --- FETCH DATA ---
        $activePeriodStmt = $this->db->query("SELECT * FROM research_periods WHERE is_active = 1 LIMIT 1");
        $activePeriod = $activePeriodStmt->fetch();

        $stmt = $this->db->prepare("
            SELECT * FROM deadlines 
            WHERE period_id = ? 
            ORDER BY due_at ASC
        ");
        $stmt->execute([$activePeriod['period_id'] ?? 0]);
        $deadlines = $stmt->fetchAll();

        require_once __DIR__ . '/../Views/coordinator/deadlines.php';
    }

    public function guidelines()
    {
        // --- HANDLE FORM SUBMISSIONS ---
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!\App\Core\Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
                \App\Core\Session::setFlash('error', 'Invalid session.');
                header('Location: ' . BASE_URL . '/coordinator/guidelines');
                exit;
            }

            $action = $_POST['action'] ?? 'create';

            // ============================================
            // TOGGLE PUBLISH STATUS
            // ============================================
            if ($action === 'toggle_status') {
                $guidelineId = (int)($_POST['guideline_id'] ?? 0);
                $newStatus = $_POST['status'] ?? 'DRAFT';

                $stmt = $this->db->prepare("UPDATE guidelines SET status = ?, published_at = ? WHERE guideline_id = ?");
                $publishedAt = ($newStatus === 'PUBLISHED') ? date('Y-m-d H:i:s') : null;
                $stmt->execute([$newStatus, $publishedAt, $guidelineId]);

                \App\Core\Session::setFlash('success', 'Guideline status updated.');
                header('Location: ' . BASE_URL . '/coordinator/guidelines');
                exit;
            }

            // ============================================
            // CREATE OR EDIT
            // ============================================
            $guidelineId = (int)($_POST['guideline_id'] ?? 0);
            $title = trim($_POST['title'] ?? '');
            $content = trim($_POST['content'] ?? '');
            $status = $_POST['status'] ?? 'DRAFT';

            $activePeriodStmt = $this->db->query("SELECT period_id FROM research_periods WHERE is_active = 1 LIMIT 1");
            $periodId = $activePeriodStmt->fetchColumn();

            if (empty($title) || empty($content) || !$periodId) {
                \App\Core\Session::setFlash('error', 'Title and content are required, and a research period must be active.');
                header('Location: ' . BASE_URL . '/coordinator/guidelines');
                exit;
            }

            // Handle File Upload
            $attachmentPath = null;
            $attachmentName = null;

            if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../../storage/uploads/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

                $originalName = $_FILES['attachment']['name'];
                $size = $_FILES['attachment']['size'];
                $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

                if ($size > 10 * 1024 * 1024) {
                    \App\Core\Session::setFlash('error', 'File too large (max 10 MB).');
                    header('Location: ' . BASE_URL . '/coordinator/guidelines');
                    exit;
                }

                if (!in_array($ext, ['pdf', 'docx'])) {
                    \App\Core\Session::setFlash('error', 'Only PDF and DOCX files are allowed.');
                    header('Location: ' . BASE_URL . '/coordinator/guidelines');
                    exit;
                }

                $attachmentPath = bin2hex(random_bytes(16)) . '.' . $ext;
                $attachmentName = $originalName;
                move_uploaded_file($_FILES['attachment']['tmp_name'], $uploadDir . $attachmentPath);
            }

            // Check if coordinator wants to remove the attachment
            if (isset($_POST['remove_attachment']) && $guidelineId > 0) {
                $stmt = $this->db->prepare("SELECT attachment_path FROM guidelines WHERE guideline_id = ?");
                $stmt->execute([$guidelineId]);
                $oldPath = $stmt->fetchColumn();
                if ($oldPath && file_exists(__DIR__ . '/../../storage/uploads/' . $oldPath)) {
                    unlink(__DIR__ . '/../../storage/uploads/' . $oldPath);
                }
                $attachmentPath = null;
                $attachmentName = null;
            }

            if ($action === 'edit' && $guidelineId > 0) {
                if ($attachmentPath) {
                    $stmt = $this->db->prepare("
                        UPDATE guidelines 
                        SET title = ?, content = ?, status = ?, attachment_path = ?, attachment_name = ?
                        WHERE guideline_id = ?
                    ");
                    $stmt->execute([$title, $content, $status, $attachmentPath, $attachmentName, $guidelineId]);
                } else {
                    $stmt = $this->db->prepare("
                        UPDATE guidelines 
                        SET title = ?, content = ?, status = ?, attachment_path = COALESCE(?, attachment_path), attachment_name = COALESCE(?, attachment_name)
                        WHERE guideline_id = ?
                    ");
                    $stmt->execute([$title, $content, $status, $attachmentPath, $attachmentName, $guidelineId]);
                }
                \App\Core\Session::setFlash('success', 'Guideline updated.');
            } else {
                $publishedAt = ($status === 'PUBLISHED') ? date('Y-m-d H:i:s') : null;
                $stmt = $this->db->prepare("
                    INSERT INTO guidelines (period_id, title, content, attachment_path, attachment_name, status, created_by, published_at) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$periodId, $title, $content, $attachmentPath, $attachmentName, $status, $_SESSION['user_id'], $publishedAt]);
                \App\Core\Session::setFlash('success', 'Guideline created.');
            }

            header('Location: ' . BASE_URL . '/coordinator/guidelines');
            exit;
        }

        // --- FETCH DATA ---
        $activePeriodStmt = $this->db->query("SELECT * FROM research_periods WHERE is_active = 1 LIMIT 1");
        $activePeriod = $activePeriodStmt->fetch();

        $stmt = $this->db->prepare("
            SELECT * FROM guidelines 
            WHERE period_id = ? 
            ORDER BY created_at DESC
        ");
        $stmt->execute([$activePeriod['period_id'] ?? 0]);
        $guidelines = $stmt->fetchAll();

        require_once __DIR__ . '/../Views/coordinator/guidelines.php';
    }

        public function milestones()
    {
        // --- HANDLE FORM SUBMISSIONS ---
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!\App\Core\Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
                \App\Core\Session::setFlash('error', 'Invalid session.');
                header('Location: ' . BASE_URL . '/coordinator/milestones');
                exit;
            }

            $action = $_POST['action'] ?? 'create';
            $milestoneId = (int)($_POST['milestone_id'] ?? 0);
            $title = trim($_POST['title'] ?? '');
            $dueDate = $_POST['due_date'] ?? '';
            $description = trim($_POST['description'] ?? '');
            $evaluator = $_POST['evaluator'] ?? 'SUPERVISOR';
            $isMandatory = isset($_POST['is_mandatory']) ? 1 : 0;

            // Get active period
            $activePeriodStmt = $this->db->query("SELECT period_id FROM research_periods WHERE is_active = 1 LIMIT 1");
            $periodId = $activePeriodStmt->fetchColumn();

            if (!$periodId) {
                \App\Core\Session::setFlash('error', 'There is no active research period. Set one first.');
                header('Location: ' . BASE_URL . '/coordinator/research-period');
                exit;
            }

            if (empty($title) || empty($dueDate)) {
                \App\Core\Session::setFlash('error', 'Milestone and due date are required.');
                header('Location: ' . BASE_URL . '/coordinator/milestones');
                exit;
            }

            // ============================================
            // DUPLICATE CHECK (runs for both create and edit)
            // ============================================
            $checkSql = "SELECT COUNT(*) FROM milestones WHERE period_id = ? AND title = ?";
            $checkParams = [$periodId, $title];
            
            if ($action === 'edit' && $milestoneId > 0) {
                // Exclude the current row when editing
                $checkSql .= " AND milestone_id != ?";
                $checkParams[] = $milestoneId;
            }
            
            $checkStmt = $this->db->prepare($checkSql);
            $checkStmt->execute($checkParams);
            
            if ($checkStmt->fetchColumn() > 0) {
                \App\Core\Session::setFlash('error', 'The milestone "' . htmlspecialchars($title) . '" is already defined for this period. Choose a different one.');
                header('Location: ' . BASE_URL . '/coordinator/milestones');
                exit;
            }

            // ============================================
            // EDIT OR CREATE
            // ============================================
            if ($action === 'edit' && $milestoneId > 0) {
                $stmt = $this->db->prepare("
                    UPDATE milestones 
                    SET title = ?, due_date = ?, description = ?, evaluator = ?, is_mandatory = ? 
                    WHERE milestone_id = ?
                ");
                $stmt->execute([$title, $dueDate, $description, $evaluator, $isMandatory, $milestoneId]);
                \App\Core\Session::setFlash('success', 'Milestone updated.');
            } else {
                $stmt = $this->db->prepare("
                    INSERT INTO milestones (period_id, title, due_date, description, evaluator, is_mandatory, created_by) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$periodId, $title, $dueDate, $description, $evaluator, $isMandatory, $_SESSION['user_id']]);
                $newMilestoneId = $this->db->lastInsertId();

                // Auto-assign this new milestone to every existing project in this period
                $this->db->prepare("
                    INSERT INTO project_milestones (project_id, milestone_id, status) 
                    SELECT project_id, ?, 'PENDING' 
                    FROM projects 
                    WHERE period_id = ? AND is_deleted = 0
                ")->execute([$newMilestoneId, $periodId]);

                \App\Core\Session::setFlash('success', 'Milestone created and assigned to all current projects.');
            }

            header('Location: ' . BASE_URL . '/coordinator/milestones');
            exit;
        }

        // --- FETCH DATA FOR THE VIEW ---
        $activePeriodStmt = $this->db->query("SELECT * FROM research_periods WHERE is_active = 1 LIMIT 1");
        $activePeriod = $activePeriodStmt->fetch();
        $periodId = $activePeriod['period_id'] ?? 0;

        $stmt = $this->db->prepare("
            SELECT m.*, 
                   (SELECT COUNT(*) FROM project_milestones pm WHERE pm.milestone_id = m.milestone_id AND pm.status = 'COMPLETED') as completed_count,
                   (SELECT COUNT(*) FROM project_milestones pm JOIN projects p ON pm.project_id = p.project_id WHERE pm.milestone_id = m.milestone_id AND p.period_id = ? AND p.is_deleted = 0) as total_projects
            FROM milestones m 
            WHERE m.period_id = ? 
            ORDER BY m.due_date ASC
        ");
        $stmt->execute([$periodId, $periodId]);
        $milestones = $stmt->fetchAll();
        $existingTitles = array_column($milestones, 'title');
        $allMilestonesAdded = empty($availableMilestones);

        require_once __DIR__ . '/../Views/coordinator/milestones.php';
    }

    public function extensions()
    {
        // We haven't created the extensions table logic yet, so this is a placeholder
        $extensions = [];
        require_once __DIR__ . '/../Views/coordinator/extensions.php';
    }
}
