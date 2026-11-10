<?php
namespace App\Core;

// CSRF Token Handler - Prevent Cross-Site Request Forgery
class Csrf 
{
    // Generate a secure token and store it in the session.
    public static function generateToken(): string 
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    // Check if the submitted token matches the stored token.
    public static function verifyToken(?string $token): bool 
    {
        if (empty($token) || empty($_SESSION['csrf_token'])) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }
}