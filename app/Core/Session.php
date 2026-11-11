<?php
namespace App\Core;

// Handles starting the session and passing error messages between pages 
class Session 
{

    // Start the session if it hasn't been started yet.
    public static function start(): void 
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }


    // Store a temporary message (like an error) for the next page load.
    public static function setFlash(string $key, string $message): void 
    {
        $_SESSION['flash'][$key] = $message;
    }

    // Retrieve and delete a flash message.
    public static function getFlash(string $key): ?string 
    {
        if (isset($_SESSION['flash'][$key])) {
            $msg = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]); 
            return $msg;
        }
        return null;
    }
}