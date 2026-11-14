<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Models\User;
use App\Models\Project;

class DashboardController 
{
    public function student() 
    {
        if (!Auth::check() || $_SESSION['role'] !== 'STUDENT') {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        $userId = $_SESSION['user_id'];
        
        $userModel = new User();
        $user = $userModel->findById($userId);

        $projectModel = new Project();
        $project = $projectModel->getActiveByStudent($userId);

        require_once __DIR__ . '/../Views/student/dashboard.php';
    }

    public function supervisor() 
    {
        if (!Auth::check() || $_SESSION['role'] !== 'SUPERVISOR') {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        $userId = $_SESSION['user_id'];

        // 1. Get pending invitations
        // (We will use a direct query for now, we can move it to a model later)
        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);
        
        $stmt = $db->prepare("SELECT COUNT(*) FROM supervisor_invitations WHERE supervisor_id = ? AND status = 'PENDING'");
        $stmt->execute([$userId]);
        $pendingInvitations = $stmt->fetchColumn();

        // 2. Get supervised students count
        $stmt = $db->prepare("SELECT COUNT(*) FROM projects WHERE supervisor_id = ? AND is_deleted = 0");
        $stmt->execute([$userId]);
        $studentsSupervised = $stmt->fetchColumn();

        // 3. Get projects assigned to this supervisor for the list
        $stmt = $db->prepare("
            SELECT p.*, u.full_name as student_name 
            FROM projects p 
            JOIN users u ON p.student_id = u.user_id 
            WHERE p.supervisor_id = ? AND p.is_deleted = 0
        ");
        $stmt->execute([$userId]);
        $myStudents = $stmt->fetchAll();

        // 4. Load the view
        require_once __DIR__ . '/../Views/supervisor/dashboard.php';
    }

    public function coordinator() 
    {
        // We will build this later
        echo "Coordinator Dashboard coming soon!";
    }
}