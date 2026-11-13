<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Models\Project;
use App\Core\Csrf;
use App\Models\User;
use App\Models\Invitation;
use App\Core\Session;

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
        // 1. Get the logged-in student's ID
        $userId = $_SESSION['user_id'];

        // 2. Fetch their project from the database
        $projectModel = new Project();
        $project = $projectModel->getActiveByStudent($userId);

        // 3. Load the view and pass the $project variable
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
            // ... (all the existing POST logic for invitations) ...
        }

        // GET: Show form
        $userModel = new User();
        $supervisors = $userModel->getAllSupervisors();

        require_once __DIR__ . '/../Views/student/supervisor.php';
    }



    public function deadlines()
    {
        require_once __DIR__ . '/../Views/student/deadlines.php';
    }

    public function proposal()
    {
        require_once __DIR__ . '/../Views/student/proposal.php';
    }

    public function progress()
    {
        require_once __DIR__ . '/../Views/student/progress-reports.php';
    }

    public function finalReport()
    {
        require_once __DIR__ . '/../Views/student/final-report.php';
    }

    public function feedback()
    {
        require_once __DIR__ . '/../Views/student/feedback.php';
    }

        public function meetings()
    {
        require_once __DIR__ . '/../Views/student/meetings.php';
    }
}
