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
        // We will build this later
        echo "Supervisor Dashboard coming soon!";
    }

    public function coordinator() 
    {
        // We will build this later
        echo "Coordinator Dashboard coming soon!";
    }
}