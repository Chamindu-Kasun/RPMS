<?php

namespace App\Controllers;

use App\Core\Session;
use App\Core\Csrf;
use App\Core\Auth;
use App\Models\User;

class AuthController
{
    /**
     * Show the login form.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            $this->redirectBasedOnRole();
        }

        $error = Session::getFlash('error');
        $csrf = Csrf::generateToken();
        $oldEmail = Session::getFlash('old_email') ?? '';

        require_once __DIR__ . '/../Views/auth/login.php';
    }

    /**
     * Handle login form submission.
     */
    public function login()
    {
        // 1. Ensure POST request.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        // 2. Verify CSRF token.
        if (!Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
            Session::setFlash('error', 'Invalid session. Please try again.');

            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        // 3. Validate input.
        if (empty($email) || empty($password)) {
            Session::setFlash('error', 'Invalid email or password.');
            Session::setFlash('old_email', $email);

            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        // 4. Retrieve user and active-period assignment.
        $userModel = new User();
        $user = $userModel->findByEmail($email);

        // 5. Verify password.
        if (!$user || !password_verify($password, $user['password_hash'])) {
            Session::setFlash('error', 'Invalid email or password.');
            Session::setFlash('old_email', $email);

            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        // 6. Check global account status.
        if ((int) $user['is_active'] !== 1) {
            Session::setFlash(
                'error',
                'Your account is inactive. Contact the coordinator.'
            );

            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        $role = $user['role'];

        // 7. Coordinator login is independent of research periods.
        if ($role === 'COORDINATOR') {

            Auth::login($user);

            $this->redirectBasedOnRole();
        }

        // 8. Students and supervisors require an active research period.
        if (empty($user['active_period_id'])) {
            Session::setFlash(
                'error',
                'There is currently no active research period. Please contact the coordinator.'
            );

            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        // 9. Check active-period assignment.
        if (empty($user['assigned_user_id'])) {
            Session::setFlash(
                'error',
                'You are not assigned to the current research period. Please contact the coordinator.'
            );

            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        // 10. Check student eligibility.
        if ($role === 'STUDENT' && (int) $user['period_is_eligible'] !== 1) {
            Session::setFlash(
                'error',
                'You are not eligible to access the Research Project Management System for this research period. Please contact the coordinator.'
            );

            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        // 11. Reject unsupported roles.
        if (!in_array($role, ['STUDENT', 'SUPERVISOR'], true)) {
            Session::setFlash('error', 'Invalid user role.');

            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        // 12. Successful login.
        Auth::login($user);

        // 13. Redirect based on role.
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
     * Redirect users according to their role.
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
