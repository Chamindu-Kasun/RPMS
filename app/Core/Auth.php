<?php
namespace App\Core;

// Authentication Handler - Handles logging the user in, checking if they are logged in, and logging them out.
class Auth 
{
    // Log the user in by saving their data to the session.
    public static function login(array $user): void 
    {
        // Security: Regenerate session ID to prevent session fixation (NFR-05)
        session_regenerate_id(true); 
        
        $_SESSION['user_id']   = (int) $user['user_id'];
        $_SESSION['role']      = $user['role'];
        $_SESSION['full_name'] = $user['full_name'];
    }

    // Check if a user is currently logged in.
    public static function check(): bool 
    {
        return isset($_SESSION['user_id']);
    }

    // Log the user out and destroy the session.
    public static function logout(): void 
    {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
    }
}