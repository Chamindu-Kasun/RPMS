<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Session;
use App\Core\Csrf;
use App\Models\Project;
use App\Models\User;
use App\Models\Invitation;

class StudentController
{
    public function __construct()
    {
        if (!Auth::check() || $_SESSION['role'] !== 'STUDENT') {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
    }

    public function project() 
    {
        $userId = $_SESSION['user_id'];
        $projectModel = new Project();
        $project = $projectModel->getActiveByStudent($userId);

        // --- HANDLE "CREATE PROJECT" ---
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
            if (!$project) {
                $config = require __DIR__ . '/../../config/config.php';
                $db = \App\Core\Database::connection($config['db']);
                $stmt = $db->query("SELECT period_id FROM research_periods WHERE is_active = 1 LIMIT 1");
                $periodId = $stmt->fetchColumn() ?: 1;

                $projectModel->create($userId, $periodId);
                
                Session::setFlash('success', 'Project created! Please fill in your details below.');
                header('Location: ' . BASE_URL . '/student/project');
                exit;
            }
        }

        // --- HANDLE "UPDATE PROJECT" ---
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $project && isset($_POST['title'])) {
            if (!Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
                Session::setFlash('error', 'Invalid session.');
                header('Location: ' . BASE_URL . '/student/project');
                exit;
            }

            if ($project['supervisor_id'] !== null) {
                Session::setFlash('error', 'You cannot edit the project because a supervisor has been assigned.');
                header('Location: ' . BASE_URL . '/student/project');
                exit;
            }

            $title = trim($_POST['title'] ?? '');
            $researchArea = trim($_POST['research_area'] ?? '');
            $description = trim($_POST['description'] ?? '');

            if (empty($title) || empty($researchArea) || empty($description)) {
                Session::setFlash('error', 'All fields are required.');
                header('Location: ' . BASE_URL . '/student/project');
                exit;
            }

            if ($projectModel->update($project['project_id'], $title, $researchArea, $description)) {
                Session::setFlash('success', 'Project details updated successfully!');
            } else {
                Session::setFlash('error', 'Failed to update project details.');
            }

            header('Location: ' . BASE_URL . '/student/project');
            exit;
        }

        // --- SHOW THE VIEW ---
        require_once __DIR__ . '/../Views/student/project.php';
    }

    /**
     * The Directory - Browse all supervisors
     */
    public function supervisorDirectory()
    {
        $userId = $_SESSION['user_id'];
        $projectModel = new Project();
        $project = $projectModel->getActiveByStudent($userId);

        $userModel = new User();
        $supervisors = $userModel->getAllSupervisors();

        require_once __DIR__ . '/../Views/student/supervisors-directory.php';
    }

    /**
     * The Invite Form - Select a supervisor and send
     */
    public function inviteForm()
    {
        $userId = $_SESSION['user_id'];
        $projectModel = new Project();
        $project = $projectModel->getActiveByStudent($userId);

        // Handle POST (Send Invitation)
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

            if ($project['supervisor_id'] !== null) {
                Session::setFlash('error', 'You already have a supervisor.');
                header('Location: ' . BASE_URL . '/student/project');
                exit;
            }

            $supervisorId = (int)($_POST['supervisor_id'] ?? 0);
            $inviteModel = new Invitation();

            if ($inviteModel->hasPendingInvitation($project['project_id'])) {
                Session::setFlash('error', 'You already have a pending invitation.');
                header('Location: ' . BASE_URL . '/student/dashboard');
                exit;
            }

            if ($inviteModel->create($project['project_id'], $supervisorId)) {
                $projectModel->updateStatus($project['project_id'], 'AWAITING_SUPERVISOR', $userId);
                Session::setFlash('success', 'Invitation sent successfully!');
                header('Location: ' . BASE_URL . '/student/dashboard');
                exit;
            } else {
                Session::setFlash('error', 'Failed to send invitation.');
                header('Location: ' . BASE_URL . '/student/supervisor');
                exit;
            }
        }

        // GET: Show form
        $userModel = new User();
        $supervisors = $userModel->getAllSupervisors();

        require_once __DIR__ . '/../Views/student/supervisor.php';
    }

    public function deadlines()
    {
        $userId = $_SESSION['user_id'];
        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);

        // Fetch all published deadlines
        $stmt = $db->prepare("
            SELECT * FROM deadlines 
            WHERE status = 'PUBLISHED' 
            ORDER BY due_at ASC
        ");
        $stmt->execute();
        $deadlines = $stmt->fetchAll();

        require_once __DIR__ . '/../Views/student/deadlines.php';
    }

    public function reports($type) 
    {
        $file = __DIR__ . '/../Views/student/reports/' . $type . '.php';
        if (file_exists($file)) {
            require_once $file;
        } else {
            header('Location: ' . BASE_URL . '/student/dashboard');
            exit;
        }
    }

    public function defence($type) 
    {
        $file = __DIR__ . '/../Views/student/defences/' . $type . '.php';
        if (file_exists($file)) {
            require_once $file;
        } else {
            header('Location: ' . BASE_URL . '/student/dashboard');
            exit;
        }
    }

    public function meetings()
    {
        require_once __DIR__ . '/../Views/student/meetings.php';
    }
}