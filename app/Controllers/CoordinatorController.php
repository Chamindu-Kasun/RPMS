<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Session;
use App\Core\Csrf;

class CoordinatorController 
{
    public function __construct() 
    {
        if (!Auth::check() || $_SESSION['role'] !== 'COORDINATOR') {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
    }

    public function projects() 
    {
        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);
        $stmt = $db->query("
            SELECT p.*, s.full_name as student_name, sup.full_name as supervisor_name 
            FROM projects p 
            JOIN users s ON p.student_id = s.user_id 
            LEFT JOIN users sup ON p.supervisor_id = sup.user_id 
            WHERE p.is_deleted = 0
            ORDER BY p.created_at DESC
        ");
        $projects = $stmt->fetchAll();
        require_once __DIR__ . '/../Views/coordinator/projects.php';
    }

    public function users() 
    {
        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);
        $stmt = $db->query("SELECT * FROM users ORDER BY role, full_name");
        $users = $stmt->fetchAll();
        require_once __DIR__ . '/../Views/coordinator/users.php';
    }

    public function researchPeriod() 
    {
        require_once __DIR__ . '/../Views/coordinator/research-period.php';
    }

    public function deadlines() 
    {
        require_once __DIR__ . '/../Views/coordinator/deadlines.php';
    }

    public function guidelines() 
    {
        require_once __DIR__ . '/../Views/coordinator/guidelines.php';
    }

    public function milestones() 
    {
        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);
        $stmt = $db->query("SELECT * FROM milestones ORDER BY due_date");
        $milestones = $stmt->fetchAll();
        require_once __DIR__ . '/../Views/coordinator/milestones.php';
    }

    public function extensions() 
    {
        require_once __DIR__ . '/../Views/coordinator/extensions.php';
    }
}