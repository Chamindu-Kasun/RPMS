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
        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);

        // 1. Get User
        $userModel = new User();
        $user = $userModel->findById($userId);

        // 2. Get Project
        $projectModel = new Project();
        $project = $projectModel->getActiveByStudent($userId);

        $milestones = [];
        $upcomingDeadlines = [];
        $recentFeedback = [];

        if ($project) {
            // 3. Get Milestones for this project
            $stmt = $db->prepare("
                SELECT m.title, m.due_date, pm.status, m.is_mandatory
                FROM milestones m
                JOIN project_milestones pm ON m.milestone_id = pm.milestone_id
                WHERE pm.project_id = ?
                ORDER BY m.due_date ASC
            ");
            $stmt->execute([$project['project_id']]);
            $milestones = $stmt->fetchAll();

            // 4. Calculate Milestone Progress
            $totalMilestones = count($milestones);
            $completedMilestones = 0;
            foreach ($milestones as $m) {
                if ($m['status'] === 'COMPLETED') $completedMilestones++;
            }
            $progressPercent = $totalMilestones > 0 ? round(($completedMilestones / $totalMilestones) * 100) : 0;

            // 5. Get Recent Feedback
            $stmt = $db->prepare("
                SELECT f.comment, f.decision, f.created_at, u.full_name as supervisor_name
                FROM feedback f
                JOIN users u ON f.reviewer_id = u.user_id
                JOIN submission_versions sv ON f.version_id = sv.version_id
                JOIN submissions s ON sv.submission_id = s.submission_id
                WHERE s.project_id = ?
                ORDER BY f.created_at DESC
                LIMIT 3
            ");
            $stmt->execute([$project['project_id']]);
            $recentFeedback = $stmt->fetchAll();
        }

        // 6. Get Upcoming Deadlines 
        $today = date('Y-m-d H:i:s');
        $stmt = $db->prepare("
            SELECT title, due_at, deadline_type
            FROM deadlines
            WHERE status = 'PUBLISHED' AND due_at > ?
            ORDER BY due_at ASC
            LIMIT 3
        ");
        $stmt->execute([$today]);
        $upcomingDeadlines = $stmt->fetchAll();

        // 7. Load the view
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
        if (!Auth::check() || $_SESSION['role'] !== 'COORDINATOR') {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);

        // 1. Get all projects
        $stmt = $db->query("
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
        $completedProjects = 0;

        foreach ($allProjects as $p) {
            if ($p['supervisor_id'] === null) $studentsWithoutSupervisor++;
            if ($p['status'] === 'COMPLETED') $completedProjects++;
        }

        require_once __DIR__ . '/../Views/coordinator/dashboard.php';
    }
}