<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Session;
use App\Core\Csrf;
use App\Models\User;

class SharedController
{
    /**
     * Display the change password form.
     */
    public function showChangePassword()
    {
        // Ensure the user is logged in.
        if (!Auth::check()) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        // Generate CSRF token.
        $csrfToken = Csrf::generateToken();

        // Load the view.
        require_once __DIR__ . '/../Views/shared/change-password.php';
    }

    /**
     * Process the change password form.
     */
    public function changePassword()
    {
        // Only allow logged-in users.
        if (!Auth::check()) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        // Only accept POST requests.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/shared/change-password');
            exit;
        }

        // Verify CSRF token.
        if (!Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
            Session::setFlash('error', 'Invalid session. Please try again.');
            header('Location: ' . BASE_URL . '/shared/change-password');
            exit;
        }

        $userId = (int)($_SESSION['user_id'] ?? 0);

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        // Validate user session.
        if ($userId <= 0) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        // Validate required fields.
        if (
            $currentPassword === '' ||
            $newPassword === '' ||
            $confirmPassword === ''
        ) {
            Session::setFlash('error', 'Please complete all password fields.');
            header('Location: ' . BASE_URL . '/shared/change-password');
            exit;
        }

        // Check minimum password length.
        if (strlen($newPassword) < 8) {
            Session::setFlash('error', 'Your new password must contain at least 8 characters.');
            header('Location: ' . BASE_URL . '/shared/change-password');
            exit;
        }

        // Check password confirmation.
        if ($newPassword !== $confirmPassword) {
            Session::setFlash('error', 'The new password and confirmation do not match.');
            header('Location: ' . BASE_URL . '/shared/change-password');
            exit;
        }

        // Retrieve the user's current password hash.
        $userModel = new User();
        $user = $userModel->findByIdForPasswordChange($userId);

        if (!$user || (int)$user['is_active'] !== 1) {
            Session::setFlash('error', 'Your account could not be verified.');
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        // Verify the current password.
        if (!password_verify($currentPassword, $user['password_hash'])) {
            Session::setFlash('error', 'Your current password is incorrect.');
            header('Location: ' . BASE_URL . '/shared/change-password');
            exit;
        }

        // Prevent reusing the current password.
        if (password_verify($newPassword, $user['password_hash'])) {
            Session::setFlash('error', 'Your new password must be different from your current password.');
            header('Location: ' . BASE_URL . '/shared/change-password');
            exit;
        }

        // Generate a secure password hash.
        $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);

        // Update the password in the database.
        try {
            $updated = $userModel->updatePassword($userId, $newPasswordHash);

            if (!$updated) {
                Session::setFlash('error', 'Unable to update your password. Please try again.');
                header('Location: ' . BASE_URL . '/shared/change-password');
                exit;
            }

        } catch (\PDOException $e) {
            error_log('Password update error: ' . $e->getMessage());

            Session::setFlash('error', 'An error occurred while updating your password.');
            header('Location: ' . BASE_URL . '/shared/change-password');
            exit;
        }

        // Password changed successfully.
        Session::setFlash('success', 'Your password has been changed successfully.');

        header('Location: ' . BASE_URL . '/shared/change-password');
        exit;
    }
}
