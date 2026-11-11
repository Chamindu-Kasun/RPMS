<?php
namespace App\Models;

use PDO;
use App\Core\Database;

// User Model - Handles user data retrieval and authentication.
class User 
{
    private PDO $db;

    public function __construct() 
    {
        // Load database config
        $config = require __DIR__ . '/../../config/config.php';
        
        // Connect to the database using the Database class
        $this->db = Database::connection($config['db']); 
    }

    /**
     * Find a user by email.
     */
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare("
            SELECT user_id, full_name, email, password_hash, role, is_active 
            FROM users 
            WHERE email = ? 
            LIMIT 1
        ");
        $stmt->execute([$email]);
        $result = $stmt->fetch();
        
        return $result ?: null;
    }
}