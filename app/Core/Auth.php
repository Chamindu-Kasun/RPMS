<?php

namespace App\Core;

// Authentication Handler
class Auth
{
    /**
     * Log the user in by saving their data to the session.
     */
    public static function login(array $user): void
    {
        // Prevent session fixation.
        session_regenerate_id(true);

        $_SESSION['user_id'] = (int) $user['user_id'];

        $_SESSION['role'] = $user['role'];

        $_SESSION['full_name'] = $user['full_name'];

        // Store the active research period when available.
        $_SESSION['period_id'] = !empty($user['active_period_id'])
            ? (int) $user['active_period_id']
            : null;

        // Store period-specific eligibility.
        $_SESSION['is_eligible'] = isset($user['period_is_eligible'])
            ? (int) $user['period_is_eligible']
            : null;
    }

    /**
     * Check whether a user is currently logged in.
     */
    public static function check(): bool
    {
        return isset($_SESSION['user_id']);
    }

    /**
     * Log the user out and destroy the session.
     */
    public static function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }
}
