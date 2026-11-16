<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Session;
use App\Core\Csrf;

class SupervisorController 
{
    public function __construct() 
    {
        if (!Auth::check() || $_SESSION['role'] !== 'SUPERVISOR') {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
    }

        public function index() 
    {
        $userId = $_SESSION['user_id'];
        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);

        // Fetch pending and past invitations
        $stmt = $db->prepare("
            SELECT i.*, p.title, p.research_area, u.full_name as student_name 
            FROM supervisor_invitations i
            JOIN projects p ON i.project_id = p.project_id
            JOIN users u ON p.student_id = u.user_id
            WHERE i.supervisor_id = ?
            ORDER BY i.sent_at DESC
        ");
        $stmt->execute([$userId]);
        $invitations = $stmt->fetchAll();

        require_once __DIR__ . '/../Views/supervisor/invitations.php';
    }

    public function handleInvitation() 
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/supervisor/dashboard');
            exit;
        }

        if (!Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
            Session::setFlash('error', 'Invalid session.');
            header('Location: ' . BASE_URL . '/supervisor/dashboard');
            exit;
        }

        $invitationId = (int)$_POST['invitation_id'];
        $action = $_POST['action'];
        $supervisorId = $_SESSION['user_id'];

        $config = require __DIR__ . '/../../config/config.php';
        $db = \App\Core\Database::connection($config['db']);

        $stmt = $db->prepare("SELECT * FROM supervisor_invitations WHERE invitation_id = ? AND supervisor_id = ? AND status = 'PENDING'");
        $stmt->execute([$invitationId, $supervisorId]);
        $invite = $stmt->fetch();

        if (!$invite) {
            Session::setFlash('error', 'Invitation not found or already processed.');
            header('Location: ' . BASE_URL . '/supervisor/dashboard');
            exit;
        }

        if ($action === 'accept') {
            $db->beginTransaction();
            try {
                $stmt = $db->prepare("UPDATE supervisor_invitations SET status = 'ACCEPTED', responded_at = NOW() WHERE invitation_id = ?");
                $stmt->execute([$invitationId]);

                $stmt = $db->prepare("UPDATE projects SET supervisor_id = ?, status = 'SUPERVISOR_ASSIGNED' WHERE project_id = ?");
                $stmt->execute([$supervisorId, $invite['project_id']]);

                $db->commit();
                Session::setFlash('success', 'Invitation accepted successfully!');
            } catch (\Exception $e) {
                $db->rollBack();
                Session::setFlash('error', 'Failed to accept invitation.');
            }
        } elseif ($action === 'reject') {
            $stmt = $db->prepare("UPDATE supervisor_invitations SET status = 'REJECTED', responded_at = NOW() WHERE invitation_id = ?");
            $stmt->execute([$invitationId]);

            $stmt = $db->prepare("UPDATE projects SET status = 'DRAFT' WHERE project_id = ?");
            $stmt->execute([$invite['project_id']]);

            Session::setFlash('success', 'Invitation rejected.');
        }

        header('Location: ' . BASE_URL . '/supervisor/dashboard');
        exit;
    }
}