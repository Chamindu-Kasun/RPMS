<?php
namespace App\Controllers;

use App\Core\Session;
use App\Core\Csrf;
use App\Core\Auth;
use App\Models\User;

// Authentication Controller - Handles login and logout actions.
class AuthController 
{
    /**
     * Show the login form.
     */
    public function showLogin() 
    {
        // If already logged in, go to dashboard immediately (before loading HTML)
        if (Auth::check()) {
            $this->redirectBasedOnRole();
        }

        // Get any flash messages from a previous failed attempt
        $error = Session::getFlash('error');
        $csrf = Csrf::generateToken();
        $oldEmail = Session::getFlash('old_email') ?? '';

        // Load the view file
        require_once __DIR__ . '/../Views/auth/login.php';
    }

    /**
     * Handle the login form submission.
     */
    public function login() 
    {
        // 1. Ensure it's a POST request
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        // 2. Verify CSRF token
        if (!Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
            Session::setFlash('error', 'Invalid session. Please try again.');
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        // 3. Validate input
        if (empty($email) || empty($password)) {
            Session::setFlash('error', 'Invalid email or password.');
            Session::setFlash('old_email', $email);
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        // 4. Check Database
        $userModel = new User();
        $user = $userModel->findByEmail($email);

        // 5. Verify Password
        if (!$user || !password_verify($password, $user['password_hash'])) {
            Session::setFlash('error', 'Invalid email or password.');
            Session::setFlash('old_email', $email);
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        // 6. Check if active
        if ((int)$user['is_active'] !== 1) {
            Session::setFlash('error', 'Your account is inactive. Contact the coordinator.');
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        // 7. Success! Log them in.
        Auth::login($user);
        
        // 8. Redirect based on role
        $this->redirectBasedOnRole();
    }

    /**
     * Handle logout.
     */
    public function logout() 
    {
        Auth::logout();
        Session::setFlash('error', 'You have been logged out.');
        header('Location: ' . BASE_URL . '/login');
        exit;
    }

    /**
     * Helper to redirect based on the user's role.
     */
    private function redirectBasedOnRole() 
    {
        $role = $_SESSION['role'] ?? '';
        
        if ($role === 'STUDENT') {
            header('Location: ' . BASE_URL . '/student/dashboard');
        } elseif ($role === 'SUPERVISOR') {
            header('Location: ' . BASE_URL . '/supervisor/dashboard');
        } elseif ($role === 'COORDINATOR') {
            header('Location: ' . BASE_URL . '/coordinator/dashboard');
        } else {
            header('Location: ' . BASE_URL . '/login');
        }
        exit;
    }
}